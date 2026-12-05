<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\PackageDeparture;
use App\Models\PackageOrder;
use App\Models\Requirement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->role === 'admin';

        $packages = Package::query()
            ->with(['departures' => fn ($query) => $query->whereDate('departure_date', '>=', today())->orderBy('departure_date')])
            ->orderBy('name')
            ->get();

        $nextDeparture = PackageDeparture::query()
            ->whereDate('departure_date', '>=', today())
            ->orderBy('departure_date')
            ->value('departure_date');

        // Jadwal milik jamaah sendiri (pendaftaran disetujui terbaru yang belum lewat).
        $myOrder = $isAdmin ? null : PackageOrder::query()
            ->with(['package', 'departure'])
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->whereHas('departure', fn ($query) => $query->whereDate('departure_date', '>=', today()))
            ->latest()
            ->first();

        return view('dashboard.index', [
            'packages' => $packages,
            'requirements' => Requirement::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'jamaahCount' => User::query()->where('role', 'jamaah')->count(),
            'totalQuota' => PackageDeparture::query()->whereDate('departure_date', '>=', today())->sum('quota'),
            'nextDeparture' => $nextDeparture,
            'pendingOrders' => $isAdmin ? PackageOrder::query()->where('status', 'pending')->count() : 0,
            'myOrder' => $myOrder,
            'daysToDeparture' => $nextDeparture ? (int) today()->diffInDays($nextDeparture, false) : null,
        ]);
    }
}
