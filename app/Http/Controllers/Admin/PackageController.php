<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        return view('admin.packages.index', [
            'packages' => Package::query()->with(['departures' => fn ($query) => $query->orderBy('departure_date')])->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'departure_date' => ['required', 'date', 'after_or_equal:today'],
            'quota' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string', 'max:10000'],
        ]);

        DB::transaction(function () use ($validated): void {
            $package = Package::query()->create([
                'name' => $validated['name'],
                'duration_days' => $validated['duration_days'],
                'price' => $validated['price'],
                'description' => $validated['description'],
            ]);

            $package->departures()->create([
                'departure_date' => $validated['departure_date'],
                'quota' => $validated['quota'],
            ]);
        });

        return to_route('admin.packages')->with('status', 'Paket umroh berhasil ditambahkan.');
    }

    public function edit(Package $package): View
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'description' => ['required', 'string', 'max:10000'],
        ]);

        $package->update($validated);

        return to_route('admin.packages')->with('status', 'Paket umroh berhasil diperbarui.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $package->delete();

        return to_route('admin.packages')->with('status', 'Paket umroh berhasil dihapus.');
    }
}
