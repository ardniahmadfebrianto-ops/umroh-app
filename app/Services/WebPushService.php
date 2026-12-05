<?php

namespace App\Services;

use App\Models\PushSubscription;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\WebPush;
use Throwable;

class WebPushService
{
    public function sendToUser(User $user, array $message): void
    {
        $config = config('services.webpush');
        if (blank($config['public_key']) || blank($config['private_key'])) {
            Log::warning('Web Push belum dikonfigurasi: VAPID key belum diisi.');
            return;
        }

        $subscriptions = PushSubscription::query()->where('user_id', $user->id)->get();
        if ($subscriptions->isEmpty()) return;

        try {
            $webPush = new WebPush(['VAPID' => [
                'subject' => $config['subject'],
                'publicKey' => $config['public_key'],
                'privateKey' => $config['private_key'],
            ]]);

            $payload = json_encode([
                'title' => $message['title'],
                'body' => $message['body'],
                'url' => $message['url'] ?? route('dashboard'),
                'campaign_id' => $message['campaign_id'] ?? null,
                'response_token' => $message['response_token'] ?? null,
            ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

            foreach ($subscriptions as $subscription) {
                $report = $webPush->sendOneNotification($subscription->toWebPushSubscription(), $payload, ['TTL' => 3600]);
                if ($report->isSubscriptionExpired()) $subscription->delete();
                if (!$report->isSuccess()) {
                    Log::warning('Web Push gagal dikirim.', ['reason' => $report->getReason()]);
                }
            }
        } catch (Throwable $exception) {
            Log::error('Pengiriman Web Push mengalami kesalahan.', ['message' => $exception->getMessage()]);
        }
    }

    /**
     * Kirim satu notifikasi percobaan dan kembalikan hasil yang mudah dibaca.
     *
     * @return array{ok: bool, message: string}
     */
    public function probe(User $user, string $title, string $body): array
    {
        $config = config('services.webpush');
        if (blank($config['public_key']) || blank($config['private_key'])) {
            return ['ok' => false, 'message' => 'VAPID key belum diisi di .env (jalankan php artisan webpush:keys).'];
        }

        $subscriptions = PushSubscription::query()->where('user_id', $user->id)->get();
        if ($subscriptions->isEmpty()) {
            return ['ok' => false, 'message' => 'Akun ini belum punya perangkat terhubung. Klik "Aktifkan notifikasi" di topbar dan pilih Allow.'];
        }

        try {
            $webPush = new WebPush(['VAPID' => [
                'subject' => $config['subject'],
                'publicKey' => $config['public_key'],
                'privateKey' => $config['private_key'],
            ]]);
            $payload = json_encode(['title' => $title, 'body' => $body, 'url' => url('/dashboard')], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            $sent = 0;
            $problems = [];

            foreach ($subscriptions as $subscription) {
                $report = $webPush->sendOneNotification($subscription->toWebPushSubscription(), $payload, ['TTL' => 300]);

                if ($report->isSuccess()) {
                    $sent++;
                } elseif ($report->isSubscriptionExpired()) {
                    $subscription->delete();
                    $problems[] = 'satu perangkat sudah kedaluwarsa dan dihapus (matikan lalu aktifkan notifikasi lagi di topbar)';
                } else {
                    $problems[] = $report->getReason();
                }
            }
        } catch (Throwable $exception) {
            return ['ok' => false, 'message' => 'Gagal mengirim: '.$exception->getMessage()];
        }

        if ($sent > 0) {
            return ['ok' => true, 'message' => "Terkirim ke {$sent} perangkat. Notifikasi muncul dalam beberapa detik.".($problems ? ' Catatan: '.implode('; ', $problems).'.' : '')];
        }

        return ['ok' => false, 'message' => 'Tidak ada yang terkirim: '.implode('; ', $problems).'.'];
    }
}
