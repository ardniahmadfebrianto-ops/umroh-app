<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationReminderSetting;
use App\Models\PackageDeparture;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManasikController extends Controller
{
    public function index(): View
    {
        $today = today('Asia/Jakarta')->toDateString();

        return view('admin.manasik.index', [
            'settings' => NotificationReminderSetting::query()->findOrFail(1),
            'schedules' => PackageDeparture::query()
                ->with('package')
                ->withCount('orders')
                ->where(function ($query) use ($today): void {
                    $query->whereDate('departure_date', '>=', $today)
                        ->orWhereDate('manasik_date', '>=', $today);
                })
                ->orderBy('departure_date')
                ->get(),
        ]);
    }

    public function update(Request $request, PackageDeparture $departure): RedirectResponse
    {
        $validated = $request->validate([
            'manasik_date' => ['nullable', 'date', 'before_or_equal:'.$departure->departure_date->toDateString()],
        ]);

        $departure->update($validated);

        return to_route('admin.manasik.index')->with('status', 'Jadwal manasik berhasil diperbarui.');
    }
}
