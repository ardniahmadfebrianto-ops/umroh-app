<?php

namespace App\Services;

use App\Models\NotificationCampaign;
use App\Models\NotificationResponse;
use App\Models\PackageDeparture;
use App\Models\PackageOrder;
use App\Models\PushSubscription;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Support\Collection;

/**
 * Mengirim satu notifikasi ke satu jamaah lewat browser (Web Push) dan WhatsApp,
 * dengan isi pesan yang terisi otomatis dari data pesanan jamaah.
 */
class NotificationDelivery
{
    public function __construct(private WebPushService $webPush, private WhatsAppService $whatsApp, private InAppNotifier $inApp) {}

    /** Jamaah yang bisa dijangkau: punya langganan push atau nomor WhatsApp valid. */
    public function reachableUserIds(Collection $candidateIds): Collection
    {
        $pushIds = PushSubscription::query()->whereIn('user_id', $candidateIds)->pluck('user_id');
        $phoneIds = User::query()
            ->whereIn('id', $candidateIds)
            ->whereNotNull('phone')
            ->get(['id', 'phone'])
            ->filter(fn (User $user) => WhatsAppService::normalize($user->phone) !== null)
            ->pluck('id');

        return $pushIds->merge($phoneIds)->unique()->values();
    }

    public function render(string $text, User $user, ?PackageDeparture $departure = null): string
    {
        $departure ??= $this->departureFor($user);

        return strtr($text, [
            '{nama}' => $user->name,
            '{paket}' => $departure?->package?->name ?? '-',
            '{tanggal_berangkat}' => $departure?->departure_date?->format('d-m-Y') ?? '-',
            '{tanggal_manasik}' => $departure?->manasik_date?->format('d-m-Y') ?? 'belum ditentukan',
        ]);
    }

    public function deliver(User $user, NotificationCampaign $campaign, NotificationResponse $response, ?PackageDeparture $departure = null): void
    {
        $departure ??= $this->departureFor($user);
        $title = $this->render($campaign->title, $user, $departure);
        $body = $this->render($campaign->body, $user, $departure);

        $this->webPush->sendToUser($user, [
            'title' => $title,
            'body' => $body,
            'url' => url($campaign->url ?: '/dashboard'),
            'campaign_id' => $campaign->id,
            'response_token' => $response->response_token,
        ]);

        $inboxUrl = route('notifications.confirm-token', $response->response_token);
        $alreadyUnread = UserNotification::query()->where('user_id', $user->id)->where('url', $inboxUrl)->whereNull('read_at')->exists();
        if (! $alreadyUnread) {
            $this->inApp->notify($user, $title, $body, $inboxUrl, 'announcement');
        }

        if (filled($user->phone) && $this->whatsApp->enabled()) {
            $text = "*{$title}*\n\n{$body}\n\nKonfirmasi kehadiran Anda di sini:\n".route('notifications.confirm-token', $response->response_token);
            $sent = $this->whatsApp->send($user->phone, $text);
            $response->forceFill([
                'whatsapp_status' => $sent ? 'sent' : 'failed',
                'whatsapp_sent_at' => $sent ? now() : null,
            ])->save();
        }
    }

    private function departureFor(User $user): ?PackageDeparture
    {
        return PackageOrder::query()
            ->with('departure.package')
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->latest()
            ->first()
            ?->departure;
    }
}
