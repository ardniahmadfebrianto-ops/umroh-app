<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PushSubscription;
use App\Models\NotificationCampaign;
use App\Models\NotificationResponse;
use App\Models\NotificationReminderSetting;
use App\Models\PackageDeparture;
use App\Models\Package;
use App\Models\PackageOrder;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use App\Models\User;
use App\Services\NotificationDelivery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $reminderSettings = NotificationReminderSetting::query()->findOrFail(1);
        $today = CarbonImmutable::today('Asia/Jakarta');
        $reminderPackages = Package::query()->whereHas('departures')->orderBy('name')->get();
        $selectedReminderPackageIds = $reminderSettings->package_ids ?? $reminderPackages->modelKeys();
        $reminderPreviews = PackageDeparture::query()
            ->with('package')
            ->whereIn('package_id', $selectedReminderPackageIds)
            ->where(function ($query) use ($today): void {
                $query->whereDate('departure_date', '>=', $today->toDateString())
                    ->orWhereDate('manasik_date', '>=', $today->toDateString());
            })
            ->orderBy('departure_date')
            ->limit(6)
            ->get()
            ->map(function (PackageDeparture $departure) use ($reminderSettings, $today): array {
                $rangeLabel = function ($eventDate, int $startDay, int $endDay) use ($today): string {
                    if (! $eventDate) {
                        return 'Belum diatur';
                    }

                    $eventDate = CarbonImmutable::parse($eventDate->toDateString(), 'Asia/Jakarta')->startOfDay();
                    $firstDate = $eventDate->subDays($startDay);
                    $lastDate = $eventDate->subDays($endDay);

                    if ($lastDate->lt($today)) {
                        return 'Sudah lewat';
                    }

                    if ($firstDate->lt($today)) {
                        $firstDate = $today;
                    }

                    return $firstDate->isSameDay($lastDate)
                        ? $firstDate->locale('id')->translatedFormat('d M Y')
                        : $firstDate->locale('id')->translatedFormat('d M Y').' s.d. '.$lastDate->locale('id')->translatedFormat('d M Y');
                };

                return [
                    'package' => $departure->package->name,
                    'departure_date' => $departure->departure_date->locale('id')->translatedFormat('d M Y'),
                    'daily_dates' => $rangeLabel($departure->departure_date, $reminderSettings->daily_start_day, $reminderSettings->daily_end_day),
                    'frequent_dates' => $rangeLabel($departure->departure_date, $reminderSettings->frequent_start_day, $reminderSettings->frequent_end_day),
                    'manasik_date' => $departure->manasik_date?->locale('id')->translatedFormat('d M Y'),
                    'manasik_daily_dates' => $rangeLabel($departure->manasik_date, $reminderSettings->daily_start_day, $reminderSettings->daily_end_day),
                    'manasik_frequent_dates' => $rangeLabel($departure->manasik_date, $reminderSettings->frequent_start_day, $reminderSettings->frequent_end_day),
                ];
            });

        return view('admin.notifications.index', [
            'subscriberCount' => PushSubscription::query()->distinct('user_id')->count('user_id'),
            'deviceCount' => PushSubscription::query()->count(),
            'targetDepartures' => PackageDeparture::query()
                ->with('package')
                ->where(function ($query): void {
                    $query->whereDate('departure_date', '>=', today('Asia/Jakarta')->toDateString())
                        ->orWhereDate('manasik_date', '>=', today('Asia/Jakarta')->toDateString());
                })
                ->orderBy('departure_date')
                ->get(),
            'jamaahList' => $this->jamaahList(),
            'reusableCampaigns' => NotificationCampaign::query()
                ->with('departure.package')
                ->where('is_automatic', false)
                ->latest()
                ->limit(50)
                ->get(),
            'campaignGroups' => NotificationCampaign::query()->with('departure.package')->withCount([
                'responses',
                'responses as attending_count' => fn ($query) => $query->where('response', 'attending'),
                'responses as not_attending_count' => fn ($query) => $query->where('response', 'not_attending'),
            ])->latest()->get()
                ->groupBy(fn (NotificationCampaign $campaign) => $campaign->departure?->package_id ?? 'all')
                ->map(function ($campaigns): array {
                    $departure = $campaigns->first()->departure;

                    return [
                        'name' => $departure?->package?->name ?? 'Semua jamaah',
                        'campaigns' => $campaigns,
                        'attending_count' => $campaigns->sum('attending_count'),
                        'not_attending_count' => $campaigns->sum('not_attending_count'),
                        'unanswered_count' => $campaigns->sum(fn ($campaign) => $campaign->responses_count - $campaign->attending_count - $campaign->not_attending_count),
                    ];
                })
                ->sortBy('name')
                ->values(),
            'attendanceTotals' => [
                'attending' => \App\Models\NotificationResponse::query()->where('response', 'attending')->count(),
                'not_attending' => \App\Models\NotificationResponse::query()->where('response', 'not_attending')->count(),
                'unanswered' => \App\Models\NotificationResponse::query()->whereNull('response')->count(),
            ],
            'reminderSettings' => $reminderSettings,
            'reminderPackages' => $reminderPackages,
            'selectedReminderPackageIds' => $selectedReminderPackageIds,
            'reminderPreviews' => $reminderPreviews,
        ]);
    }

    public function updateReminderSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'daily_start_day' => ['required', 'integer', 'between:1,60'],
            'daily_end_day' => ['required', 'integer', 'between:1,60', 'lte:daily_start_day'],
            'daily_time' => ['required', 'date_format:H:i'],
            'frequent_start_day' => ['required', 'integer', 'between:1,60'],
            'frequent_end_day' => ['required', 'integer', 'between:1,60', 'lte:frequent_start_day'],
            'frequent_times' => ['required', 'string', 'max:29'],
            'package_ids' => ['nullable', 'array'],
            'package_ids.*' => ['integer', 'distinct', 'exists:packages,id'],
            'test_mode_enabled' => ['nullable', 'boolean'],
            'test_interval_minutes' => ['nullable', 'required_if:test_mode_enabled,1', 'integer', 'in:2,3,5,10'],
        ]);

        if ($data['daily_end_day'] <= $data['frequent_start_day']) {
            return back()->withErrors([
                'frequent_start_day' => 'Rentang pengingat sering harus dimulai setelah rentang pengingat harian berakhir.',
            ])->withInput();
        }

        $times = array_values(array_unique(array_filter(array_map('trim', explode(',', $data['frequent_times'])))));
        if (count($times) < 1 || count($times) > 4) {
            return back()->withErrors(['frequent_times' => 'Masukkan 1 sampai 4 waktu, pisahkan dengan koma.'])->withInput();
        }
        foreach ($times as $time) {
            if (! preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time)) {
                return back()->withErrors(['frequent_times' => 'Format waktu harus HH:MM, contoh 09:00,17:00.'])->withInput();
            }
        }

        $settings = NotificationReminderSetting::query()->findOrFail(1);
        $testModeEnabled = $request->boolean('test_mode_enabled');

        $settings->update([
            'daily_start_day' => $data['daily_start_day'],
            'daily_end_day' => $data['daily_end_day'],
            'daily_time' => $data['daily_time'],
            'frequent_start_day' => $data['frequent_start_day'],
            'frequent_end_day' => $data['frequent_end_day'],
            'frequent_times' => $times,
            'package_ids' => array_map('intval', $data['package_ids'] ?? []),
            'test_mode_enabled' => $testModeEnabled,
            'test_interval_minutes' => $testModeEnabled ? $data['test_interval_minutes'] : $settings->test_interval_minutes,
            'test_user_id' => $testModeEnabled ? $request->user()->id : null,
            'test_started_at' => $testModeEnabled ? now() : null,
            'test_last_sent_at' => null,
        ]);

        $message = 'Ketentuan pengingat otomatis berhasil diperbarui.';
        if ($testModeEnabled) {
            $message .= ' Mode uji aktif: notifikasi setiap '.$data['test_interval_minutes'].' menit hanya dikirim ke akun admin Anda dan berhenti otomatis setelah 30 menit.';
        }

        return to_route('admin.notifications.index')->with('status', $message);
    }

    public function send(Request $request, NotificationDelivery $delivery): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'body' => ['required', 'string', 'max:240'],
            'url' => ['nullable', 'string', 'max:500'],
            'audience' => ['required', 'in:all,departure,selected'],
            'only_approved' => ['nullable', 'boolean'],
            'user_ids' => ['nullable', 'required_if:audience,selected', 'array', 'min:1', 'max:1000'],
            'user_ids.*' => ['integer', 'exists:users,id'],
            'event_type' => ['required_if:audience,departure', 'in:departure,manasik'],
            'package_departure_id' => ['nullable', 'required_if:audience,departure', 'integer', 'exists:package_departures,id'],
        ]);

        $target = filled($data['url'] ?? null) ? $data['url'] : '/dashboard';
        if (! str_starts_with($target, '/') || str_starts_with($target, '//')) {
            return back()->withErrors(['url' => 'Tautan harus berupa path lokal, misalnya /dashboard.'])->withInput();
        }

        $departure = null;
        if ($data['audience'] === 'departure') {
            $departure = PackageDeparture::query()
                ->with('package')
                ->whereKey($data['package_departure_id'])
                ->whereDate($data['event_type'] === 'manasik' ? 'manasik_date' : 'departure_date', '>=', today('Asia/Jakarta')->toDateString())
                ->first();

            if (! $departure) {
                return back()->withErrors(['package_departure_id' => 'Pilih jadwal acara yang belum lewat dan tanggalnya sudah diatur.'])->withInput();
            }

            $approvedUserIds = PackageOrder::query()
                ->where('package_departure_id', $departure->id)
                ->where('status', 'approved')
                ->distinct()
                ->pluck('user_id');

            $userIds = $delivery->reachableUserIds($approvedUserIds);
        } elseif ($data['audience'] === 'selected') {
            $chosen = User::query()->where('role', 'jamaah')->whereIn('id', $data['user_ids'])->pluck('id');
            $userIds = $delivery->reachableUserIds($chosen);
            $skipped = $chosen->count() - $userIds->count();
        } else {
            $candidates = User::query()->where('role', 'jamaah')->pluck('id');

            if ($request->boolean('only_approved')) {
                $candidates = $candidates->intersect(PackageOrder::query()->where('status', 'approved')->distinct()->pluck('user_id'));
            }

            $userIds = $delivery->reachableUserIds($candidates);
        }

        if ($userIds->isEmpty()) {
            $message = match (true) {
                $departure !== null => 'Belum ada pendaftar disetujui pada jadwal ini yang bisa dijangkau (belum aktif push dan belum punya nomor WhatsApp).',
                $data['audience'] === 'selected' => 'Jamaah yang dipilih belum bisa dijangkau (belum aktif push dan belum punya nomor WhatsApp).',
                $request->boolean('only_approved') => 'Belum ada jamaah dengan pendaftaran disetujui yang bisa dijangkau (belum aktif push dan belum punya nomor WhatsApp).',
                default => 'Belum ada jamaah yang bisa dijangkau (belum aktif push dan belum punya nomor WhatsApp).',
            };

            return back()->with('status', $message);
        }

        $campaign = NotificationCampaign::query()->create([
            'created_by' => $request->user()->id,
            'package_departure_id' => $departure?->id,
            'event_type' => $departure ? $data['event_type'] : 'departure',
            'is_automatic' => false,
            'title' => $data['title'],
            'body' => $data['body'],
            'url' => $target,
        ]);

        foreach ($userIds as $userId) {
            $campaign->responses()->create([
                'user_id' => $userId,
                'response_token' => Str::random(64),
            ]);
        }

        $responses = $campaign->responses()->get()->keyBy('user_id');
        User::query()->whereIn('id', $userIds)->each(function (User $user) use ($delivery, $campaign, $responses, $departure): void {
            $delivery->deliver($user, $campaign, $responses[$user->id], $departure);
        });

        $message = match (true) {
            $departure !== null => 'Notifikasi dikirim ke '.$userIds->count().' pendaftar disetujui untuk '.$departure->package->name.' ('.$departure->departure_date->format('d/m/Y').').',
            $data['audience'] === 'selected' => 'Notifikasi dikirim ke '.$userIds->count().' jamaah terpilih'.(($skipped ?? 0) > 0 ? ' ('.$skipped.' lainnya belum bisa dijangkau)' : '').'.',
            $request->boolean('only_approved') => 'Notifikasi dikirim ke '.$userIds->count().' jamaah yang pendaftarannya sudah disetujui.',
            default => 'Notifikasi dikirim ke '.$userIds->count().' jamaah.',
        };

        return back()->with('status', $message.' Terkirim lewat browser dan WhatsApp sesuai data masing-masing jamaah.');
    }

    private function jamaahList(): array
    {
        $pushIds = PushSubscription::query()->distinct()->pluck('user_id')->flip();
        $departures = PackageOrder::query()
            ->with('departure.package')
            ->where('status', 'approved')
            ->latest()
            ->get()
            ->unique('user_id')
            ->keyBy('user_id')
            ->map(fn (PackageOrder $order) => $order->departure);

        return User::query()
            ->where('role', 'jamaah')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'phone'])
            ->map(function (User $user) use ($pushIds, $departures): array {
                $wa = \App\Services\WhatsAppService::normalize($user->phone) !== null;
                $push = $pushIds->has($user->id);
                $departure = $departures->get($user->id);

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'wa' => $wa,
                    'push' => $push,
                    'reachable' => $wa || $push,
                    'paket' => $departure?->package?->name ?? '-',
                    'berangkat' => $departure?->departure_date?->format('d-m-Y') ?? '-',
                    'manasik' => $departure?->manasik_date?->format('d-m-Y') ?? 'belum ditentukan',
                ];
            })
            ->all();
    }

    public function testPush(Request $request, \App\Services\WebPushService $webPush): \Illuminate\Http\JsonResponse
    {
        return response()->json($webPush->probe(
            $request->user(),
            'Tes notifikasi Safar Umroh',
            'Jika Anda melihat ini, notifikasi browser berfungsi.',
        ));
    }

    public function show(NotificationCampaign $notification): View
    {
        $notification->load(['responses' => fn ($query) => $query->with('user')->orderByRaw("CASE response WHEN 'attending' THEN 1 WHEN 'not_attending' THEN 2 ELSE 3 END")->orderBy('responded_at')]);

        $notification->load('departure.package');

        return view('admin.notifications.show', ['campaign' => $notification]);
    }

    public function responses(string $status): View
    {
        abort_unless(in_array($status, ['attending', 'not_attending', 'unanswered'], true), 404);

        $query = NotificationResponse::query()->with(['user', 'campaign'])->latest('updated_at');
        if ($status === 'unanswered') {
            $query->whereNull('response');
        } else {
            $query->where('response', $status);
        }

        $count = (clone $query)->count();

        return view('admin.notifications.responses', [
            'status' => $status,
            'responses' => $query->paginate(20),
            'count' => $count,
        ]);
    }
}
