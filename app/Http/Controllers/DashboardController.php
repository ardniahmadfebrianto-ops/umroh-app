<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\PackageDeparture;
use App\Models\Requirement;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $packages = Package::query()
            ->with(['departures' => fn ($query) => $query->whereDate('departure_date', '>=', today())->orderBy('departure_date')])
            ->orderBy('name')
            ->get();

        return view('dashboard.index', [
            'packages' => $packages,
            'requirements' => Requirement::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'jamaahCount' => User::query()->where('role', 'jamaah')->count(),
            'totalQuota' => PackageDeparture::query()->whereDate('departure_date', '>=', today())->sum('quota'),
            'nextDeparture' => PackageDeparture::query()
                ->whereDate('departure_date', '>=', today())
                ->orderBy('departure_date')
                ->value('departure_date'),
        ]);
    }
}
