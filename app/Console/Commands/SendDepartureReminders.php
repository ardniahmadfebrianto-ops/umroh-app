<?php

namespace App\Console\Commands;

use App\Models\NotificationCampaign;
use App\Models\NotificationReminderSetting;
use App\Models\PackageDeparture;
use App\Models\PackageOrder;
use App\Models\PushSubscription;
use App\Models\User;
use App\Services\NotificationDelivery;
use App\Services\WebPushService;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SendDepartureReminders extends Command
{
    protected $signature = 'notifications:departure-reminders {--event-type=departure}';

    protected $description = 'Kirim pengingat otomatis untuk keberangkatan umroh mendatang';

    public function handle(WebPushService $webPush, NotificationDelivery $delivery): int
    {
        $config = config('services.webpush');
        $pushReady = filled($config['public_key']) && filled($config['private_key']);
        if (! $pushReady && blank(config('services.fonnte.token'))) {
            $this->error('Web Push dan WhatsApp belum dikonfigurasi.');

            return self::FAILURE;
        }

        $settings = NotificationReminderSetting::query()->find(1);
        if (! $settings) {
            $this->error('Pengaturan pengingat otomatis belum tersedia. Jalankan migrasi database.');

            return self::FAILURE;
        }

        $now = CarbonImmutable::now('Asia/Jakarta');
        $this->sendTestReminderIfDue($settings, $now, $webPush);
        $settings->refresh();
        if ($settings->test_mode_enabled) {
            return self::SUCCESS;
        }

        $today = $now->startOfDay();
        $eventType = $this->option('event-type') === 'manasik' ? 'manasik' : 'departure';
        $eventDateColumn = $eventType === 'manasik' ? 'manasik_date' : 'departure_date';
        $currentTime = $now->format('H:i');
        $maxLeadDays = max($settings->daily_start_day, $settings->frequent_start_day);
        $adminId = User::query()->where('role', 'admin')->value('id');

        if (! $adminId) {
            $this->warn('Tidak ada akun admin untuk membuat pengumuman otomatis.');

            return self::SUCCESS;
        }

        $selectedPackageIds = $settings->package_ids;
        if ($selectedPackageIds === []) {
            $this->info('Tidak ada paket yang dipilih untuk pengingat otomatis.');

            return self::SUCCESS;
        }

        $departures = PackageDeparture::query()
            ->with('package')
            ->when($selectedPackageIds !== null, fn ($query) => $query->whereIn('package_id', $selectedPackageIds))
            ->whereDate($eventDateColumn, '>', $today->toDateString())
            ->whereDate($eventDateColumn, '<=', $today->addDays($maxLeadDays)->toDateString())
            ->get();

        foreach ($departures as $departure) {
            $eventDate = CarbonImmutable::parse($departure->{$eventDateColumn}->toDateString(), 'Asia/Jakarta')->startOfDay();
            $daysUntilDeparture = (int) $today->diff($eventDate)->format('%r%a');

            if ($daysUntilDeparture < 1) {
                continue;
            }

            $inFrequentRange = $daysUntilDeparture <= $settings->frequent_start_day
                && $daysUntilDeparture >= $settings->frequent_end_day;
            $inDailyRange = $daysUntilDeparture <= $settings->daily_start_day
                && $daysUntilDeparture >= $settings->daily_end_day;

            if ($inFrequentRange) {
                if (! in_array($currentTime, $settings->frequent_times, true)) {
                    continue;
                }
            } elseif ($inDailyRange) {
                if ($currentTime !== $settings->daily_time) {
                    continue;
                }
            } else {
                continue;
            }

            $approvedUserIds = PackageOrder::query()
                ->where('package_departure_id', $departure->id)
                ->where('status', 'approved')
                ->distinct()
                ->pluck('user_id');

            $subscriberIds = $delivery->reachableUserIds($approvedUserIds);

            if ($subscriberIds->isEmpty()) {
                continue;
            }

            $packageName = Str::limit($departure->package->name, 55, '');
            $dateLabel = $eventDate->format('d-m-Y');
            $campaign = NotificationCampaign::query()->firstOrCreate(
                ['automatic_package_departure_id' => $departure->id, 'event_type' => $eventType],
                [
                    'created_by' => $adminId,
                    'package_departure_id' => $departure->id,
                    'is_automatic' => true,
                    'title' => 'Konfirmasi kehadiran '.$eventType.': '.$packageName,
                    'body' => $eventType === 'manasik'
                        ? 'Manasik paket '.$packageName.' dilaksanakan '.$dateLabel.'. Apakah Anda bisa hadir? Pilih jawaban pada notifikasi ini.'
                        : 'Paket '.$packageName.' berangkat '.$dateLabel.'. Apakah Anda bisa hadir? Pilih jawaban pada notifikasi ini.',
                    'url' => route('orders.index'),
                ],
            );

            foreach ($subscriberIds as $subscriberId) {
                $campaign->responses()->firstOrCreate(
                    ['user_id' => $subscriberId],
                    ['response_token' => Str::random(64)],
                );
            }

            $pendingResponses = $campaign->responses()
                ->whereNull('response')
                ->whereIn('user_id', $subscriberIds)
                ->with('user')
                ->get();

            if ($pendingResponses->isEmpty()) {
                continue;
            }

            $runTime = now();
            $claimed = DB::table('notification_reminder_runs')->insertOrIgnore([
                'package_departure_id' => $departure->id,
                'event_type' => $eventType,
                'campaign_id' => $campaign->id,
                'reminder_date' => $today->toDateString(),
                'slot' => $currentTime,
                'sent_at' => $runTime,
                'created_at' => $runTime,
                'updated_at' => $runTime,
            ]);

            if ($claimed === 0) {
                continue;
            }

            foreach ($pendingResponses as $response) {
                $delivery->deliver($response->user, $campaign, $response, $departure);
            }

            $this->info("Pengingat pukul {$currentTime} terkirim untuk {$packageName}, H-{$daysUntilDeparture}: ".$pendingResponses->count().' jamaah.');
        }

        return self::SUCCESS;
    }

    private function sendTestReminderIfDue(NotificationReminderSetting $settings, CarbonImmutable $now, WebPushService $webPush): void
    {
        if (! $settings->test_mode_enabled) {
            return;
        }

        if (! $settings->test_started_at || $settings->test_started_at->addMinutes(30)->lte($now)) {
            $settings->update([
                'test_mode_enabled' => false,
                'test_user_id' => null,
                'test_started_at' => null,
                'test_last_sent_at' => null,
            ]);
            $this->info('Mode uji pengingat otomatis telah berakhir.');

            return;
        }

        $lastSentAt = $settings->test_last_sent_at;
        if ($lastSentAt && $lastSentAt->addMinutes($settings->test_interval_minutes)->gt($now)) {
            return;
        }

        $user = User::query()->find($settings->test_user_id);
        if (! $user) {
            $settings->update(['test_mode_enabled' => false, 'test_user_id' => null]);
            $this->warn('Mode uji dihentikan karena akun admin penguji tidak ditemukan.');

            return;
        }

        if (! PushSubscription::query()->where('user_id', $user->id)->exists()) {
            $this->warn('Mode uji menunggu: aktifkan Web Push pada akun admin yang mengatur mode uji.');

            return;
        }

        $webPush->sendToUser($user, [
            'title' => 'Uji pengingat otomatis',
            'body' => 'Ini notifikasi uji. Mode ini mengirim setiap '.$settings->test_interval_minutes.' menit dan akan berhenti otomatis setelah 30 menit.',
            'url' => route('dashboard'),
        ]);

        $settings->update(['test_last_sent_at' => $now]);
        $this->info('Notifikasi uji dikirim ke akun admin '.$user->id.'.');
    }
}
