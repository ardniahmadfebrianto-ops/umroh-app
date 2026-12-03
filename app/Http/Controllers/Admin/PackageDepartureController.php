<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageDeparture;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PackageDepartureController extends Controller
{
    public function index(Package $package): View
    {
        return view('admin.packages.departures.index', [
            'package' => $package,
            'departures' => $package->departures()->orderBy('departure_date')->get(),
        ]);
    }

    public function store(Request $request, Package $package): RedirectResponse
    {
        $validated = $request->validate([
            'manasik_date' => ['nullable', 'date', 'before_or_equal:departure_date'],
            'departure_date' => [
                'required',
                'date',
                'after_or_equal:today',
                Rule::unique('package_departures', 'departure_date')->where('package_id', $package->id),
            ],
            'quota' => ['required', 'integer', 'min:0'],
        ]);

        $package->departures()->create($validated);

        return to_route('admin.packages.departures', $package)->with('status', 'Jadwal keberangkatan berhasil ditambahkan.');
    }

    public function edit(Package $package, PackageDeparture $departure): View
    {
        return view('admin.packages.departures.edit', compact('package', 'departure'));
    }

    public function update(Request $request, Package $package, PackageDeparture $departure): RedirectResponse
    {
        $validated = $request->validate([
            'manasik_date' => ['nullable', 'date', 'before_or_equal:departure_date'],
            'departure_date' => [
                'required',
                'date',
                'after_or_equal:today',
                Rule::unique('package_departures', 'departure_date')
                    ->where('package_id', $package->id)
                    ->ignore($departure->id),
            ],
            'quota' => ['required', 'integer', 'min:0'],
        ]);

        $departure->update($validated);

        return to_route('admin.packages.departures', $package)->with('status', 'Jadwal keberangkatan berhasil diperbarui.');
    }

    public function destroy(Package $package, PackageDeparture $departure): RedirectResponse
    {
        $departure->delete();

        return to_route('admin.packages.departures', $package)->with('status', 'Jadwal keberangkatan berhasil dihapus.');
    }
}
