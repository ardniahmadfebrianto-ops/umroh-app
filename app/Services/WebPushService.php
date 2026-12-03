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
}
