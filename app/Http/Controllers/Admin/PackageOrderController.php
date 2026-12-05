<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PackageOrder;
use App\Models\Requirement;
use App\Services\InAppNotifier;
use App\Services\WebPushService;
use App\Services\WhatsAppService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PackageOrderController extends Controller
{
    public function index(): View
    {
        return view('admin.orders.index', [
            'orders' => PackageOrder::query()->with(['user', 'package', 'departure'])->latest()->paginate(20),
            'requirements' => Requirement::query()->get()->keyBy('id'),
        ]);
    }

    public function approve(PackageOrder $order, WebPushService $webPush, InAppNotifier $inApp, WhatsAppService $whatsApp): RedirectResponse
    {
        if ($order->status !== 'pending') {
            return to_route('admin.orders.index')->with('status', 'Pendaftaran ini sudah diproses.');
        }

        $order->update(['status' => 'approved']);

        $webPush->sendToUser($order->user, [
            'title' => 'Pendaftaran disetujui',
            'body' => 'Pendaftaran paket '.$order->package->name.' telah disetujui.',
            'url' => route('orders.index'),
        ]);

        $inApp->notify($order->user, 'Pendaftaran disetujui', 'Pendaftaran paket '.$order->package->name.' telah disetujui.', route('orders.index'), 'order');
        $whatsApp->send($order->user->phone, "*Pendaftaran disetujui*

Halo {$order->user->name}, pendaftaran paket {$order->package->name} telah disetujui.");

        return to_route('admin.orders.index')->with('status', 'Pendaftaran jamaah berhasil disetujui.');
    }

    public function previewRequirement(PackageOrder $order, int $requirement): BinaryFileResponse
    {
        abort_unless($order->requirement_answers && isset($order->requirement_answers[$requirement]), 404);
        abort_unless(Requirement::query()->whereKey($requirement)->where('type', 'file')->exists(), 404);

        $path = $order->requirement_answers[$requirement];
        abort_unless(is_string($path) && str_starts_with($path, 'order-requirements/') && Storage::disk('local')->exists($path), 404);

        return response()->file(Storage::disk('local')->path($path), [
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
