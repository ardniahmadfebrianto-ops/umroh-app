<?php

namespace App\Console\Commands;

use App\Models\PushSubscription;
use App\Models\User;
use Illuminate\Console\Command;
use Minishlink\WebPush\WebPush;
use Throwable;

class TestWebPush extends Command
{
    protected $signature = 'notifications:test-push
        {email? : Email akun penerima (bawaan: admin pertama)}
        {--title=Tes notifikasi Safar Umroh : Judul notifikasi}
        {--body=Jika Anda melihat ini, notifikasi browser berfungsi. : Isi notifikasi}';

    protected $description = 'Kirim satu notifikasi browser (Web Push) percobaan ke perangkat akun, untuk pengujian lokal.';

    public function handle(): int
    {
        $config = config('services.webpush');

        if (blank($config['public_key']) || blank($config['private_key'])) {
            $this->error('VAPID key belum diisi. Jalankan: php artisan webpush:keys');

            return self::FAILURE;
        }

        $email = $this->argument('email');
        $user = $email
            ? User::query()->where('email', $email)->first()
            : User::query()->where('role', 'admin')->orderBy('id')->first();

        if (! $user) {
            $this->error('Akun tidak ditemukan.');

            return self::FAILURE;
        }

        $subscriptions = PushSubscription::query()->where('user_id', $user->id)->get();

        if ($subscriptions->isEmpty()) {
            $this->warn("Akun {$user->email} belum punya perangkat terhubung.");
            $this->line('Buka aplikasi di browser, login, lalu klik "Aktifkan notifikasi" di topbar dan pilih Allow.');

            return self::FAILURE;
        }

        $this->info("Mengirim ke {$subscriptions->count()} perangkat milik {$user->email}…");

        try {
            $webPush = new WebPush(['VAPID' => [
                'subject' => $config['subject'],
                'publicKey' => $config['public_key'],
                'privateKey' => $config['private_key'],
            ]]);
            $payload = json_encode([
                'title' => $this->option('title'),
                'body' => $this->option('body'),
                'url' => url('/dashboard'),
            ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        } catch (Throwable $exception) {
            $this->error('Gagal menyiapkan Web Push: '.$exception->getMessage());

            return self::FAILURE;
        }

        $failed = 0;

        foreach ($subscriptions as $subscription) {
            $host = parse_url($subscription->endpoint, PHP_URL_HOST) ?: 'perangkat';

            try {
                $report = $webPush->sendOneNotification($subscription->toWebPushSubscription(), $payload, ['TTL' => 300]);
            } catch (Throwable $exception) {
                $failed++;
                $this->error("  ✗ {$host}: {$exception->getMessage()}");

                continue;
            }

            if ($report->isSuccess()) {
                $this->line("  <info>✓</info> {$host}: diterima layanan push (notifikasi seharusnya muncul dalam beberapa detik).");

                continue;
            }

            $failed++;
            $this->error("  ✗ {$host}: {$report->getReason()}");

            if ($report->isSubscriptionExpired()) {
                $subscription->delete();
                $this->warn('    Langganan sudah kedaluwarsa dan dihapus. Aktifkan notifikasi lagi di browser.');
            }
        }

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }
}
