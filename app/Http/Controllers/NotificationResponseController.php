<?php

namespace App\Http\Controllers;

use App\Models\NotificationCampaign;
use App\Models\NotificationResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationResponseController extends Controller
{
    public function confirm(Request $request, NotificationCampaign $notification): View|RedirectResponse
    {
        $response = $notification->responses()->where('user_id', $request->user()->id)->first();
        if (! $response) {
            return to_route('dashboard')->with('status', 'Notifikasi ini ditujukan ke akun lain. Kirim ulang notifikasi setelah memperbarui aplikasi, lalu buka dari akun penerima.');
        }
        $answer = $request->validate(['jawaban' => ['nullable', 'in:attending,not_attending']])['jawaban'] ?? null;

        if (! $answer) {
            return view('notifications.choose', compact('notification', 'response'));
        }

        return view('notifications.confirm', compact('notification', 'response', 'answer'));
    }

    public function store(Request $request, NotificationCampaign $notification): RedirectResponse
    {
        $validated = $request->validate(['jawaban' => ['required', 'in:attending,not_attending']]);
        $response = $notification->responses()->where('user_id', $request->user()->id)->first();
        if (! $response) {
            return to_route('dashboard')->with('status', 'Notifikasi ini ditujukan ke akun lain. Kirim ulang notifikasi setelah memperbarui aplikasi, lalu buka dari akun penerima.');
        }
        $response->update([
            'response' => $validated['jawaban'],
            'responded_at' => now(),
        ]);

        return to_route('orders.index')->with('status', 'Konfirmasi kehadiran Anda berhasil disimpan.');
    }

    public function confirmByToken(Request $request, string $token): View
    {
        $response = NotificationResponse::query()->with('campaign')->where('response_token', $token)->firstOrFail();
        $notification = $response->campaign;
        $answer = $request->validate(['jawaban' => ['nullable', 'in:attending,not_attending']])['jawaban'] ?? null;

        if (! $answer) {
            return view('notifications.choose', compact('notification', 'response', 'token'));
        }

        return view('notifications.confirm', compact('notification', 'response', 'answer', 'token'));
    }

    public function storeByToken(Request $request, string $token): View
    {
        $validated = $request->validate(['jawaban' => ['required', 'in:attending,not_attending']]);
        $response = NotificationResponse::query()->with('campaign')->where('response_token', $token)->firstOrFail();
        $response->update([
            'response' => $validated['jawaban'],
            'responded_at' => now(),
        ]);

        return view('notifications.saved', ['notification' => $response->campaign]);
    }
}
