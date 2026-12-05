<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Requirement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageBrowseController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        if ($request->user()->role === 'admin') {
            return to_route('admin.packages');
        }

        return view('packages.browse', [
            'packages' => Package::query()
                ->with(['departures' => fn ($query) => $query->whereDate('departure_date', '>=', today())->orderBy('departure_date')])
                ->orderBy('name')
                ->get(),
            'requirements' => Requirement::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }
}
