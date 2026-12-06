<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageRecommendationController extends Controller
{
    public function index(Request $request): View
    {
        $preferences = $request->validate([
            'budget' => ['nullable', 'numeric', 'min:1'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'month' => ['nullable', 'integer', 'between:1,12'],
        ]);

        $packages = Package::query()
            ->with(['departures' => fn ($query) => $query
                ->whereDate('departure_date', '>=', today())
                ->where('quota', '>', 0)
                ->orderBy('departure_date')])
            ->get()
            ->filter(fn (Package $package) => $package->departures->isNotEmpty())
            ->values();

        $scored = collect();
        if ($packages->isNotEmpty()) {
            $minPrice = (float) $packages->min('price');
            $maxDuration = (float) $packages->max('duration_days');
            $criteria = [
                'budget' => 0.50,
                'duration' => 0.30,
                'departure' => 0.20,
            ];

            $scored = $packages->map(function (Package $package) use ($preferences, $minPrice, $maxDuration, $criteria) {
                $price = (float) $package->price;
                $duration = (float) ($package->duration_days ?: 0);
                $nextDeparture = isset($preferences['month'])
                    ? ($package->departures->first(fn ($departure) => $departure->departure_date->month === (int) $preferences['month']) ?? $package->departures->first())
                    : $package->departures->first();

                // Keep the cost criterion in the 0–1 range so no package can exceed 100%.
                $priceScore = isset($preferences['budget']) && $price <= $preferences['budget']
                    ? 1
                    : ($price > 0
                        ? (isset($preferences['budget'])
                            ? min(1, (float) $preferences['budget'] / $price)
                            : min(1, $minPrice / $price))
                        : 0);
                $durationScore = isset($preferences['duration']) && $duration > 0
                    ? max(0, 1 - abs($duration - $preferences['duration']) / max($duration, $preferences['duration']))
                    : ($maxDuration > 0 ? $duration / $maxDuration : 0);
                $departureScore = isset($preferences['month'])
                    ? ($package->departures->contains(fn ($departure) => $departure->departure_date->month === (int) $preferences['month']) ? 1 : 0)
                    : (1 / max(1, $nextDeparture->departure_date->diffInMonths(today()) + 1));

                $package->recommendation_score = round(
                    ($priceScore * $criteria['budget']) +
                    ($durationScore * $criteria['duration']) +
                    ($departureScore * $criteria['departure']),
                    4
                );
                $package->recommendation_departure = $nextDeparture;

                return $package;
            });

            $scored = $scored->sortByDesc('recommendation_score')->values();
        }

        return view('packages.recommendations', [
            'packages' => $scored,
            'preferences' => $preferences,
        ]);
    }
}
