<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\PackageOrder;
use App\Models\Requirement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('orders.index', [
            'orders' => PackageOrder::query()
                ->with(['package', 'departure'])
                ->where('user_id', $request->user()->id)
                ->latest()
                ->paginate(15),
        ]);
    }

    public function create(Package $package): View
    {
        $package->load(['departures' => fn ($query) => $query->whereDate('departure_date', '>=', today())->where('quota', '>', 0)->orderBy('departure_date')]);

        abort_if($package->departures->isEmpty(), 404, 'Tidak ada jadwal dengan kuota tersedia.');

        return view('orders.create', [
            'package' => $package,
            'requirements' => Requirement::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request, Package $package): RedirectResponse
    {
        $rules = [
            'departure_id' => ['required', 'integer', 'exists:package_departures,id'],
            'traveler_count' => ['required', 'integer', 'min:1', 'max:20'],
        ];
        $requirements = Requirement::query()->where('is_active', true)->orderBy('sort_order')->get();
        foreach ($requirements as $requirement) {
            $key = 'requirements.'.$requirement->id;
            $typeRules = match ($requirement->type) {
                'email' => ['email', 'max:255'],
                'number' => ['numeric'],
                'date' => ['date'],
                'file' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
                default => ['string', 'max:255'],
            };
            $rules[$key] = array_merge([$requirement->is_required ? 'required' : 'nullable'], $typeRules);
        }
        $validated = $request->validate($rules);
        $departure = $package->departures()
            ->whereKey($validated['departure_id'])
            ->whereDate('departure_date', '>=', today())
            ->where('quota', '>', 0)
            ->firstOrFail();
        $answers = [];
        foreach ($requirements as $requirement) {
            $value = $request->input('requirements.'.$requirement->id);
            if ($requirement->type === 'file' && $request->hasFile('requirements.'.$requirement->id)) {
                $value = $request->file('requirements.'.$requirement->id)->store('order-requirements', 'local');
            }
            $answers[$requirement->id] = $value;
        }

        DB::transaction(function () use ($request, $package, $departure, $validated, $answers): void {
            $lockedDeparture = $package->departures()->whereKey($departure->id)->lockForUpdate()->firstOrFail();
            abort_if($lockedDeparture->quota < $validated['traveler_count'], 422, 'Kuota keberangkatan tidak mencukupi.');
            $lockedDeparture->decrement('quota', $validated['traveler_count']);
            PackageOrder::query()->create([
                'user_id' => $request->user()->id,
                'package_id' => $package->id,
                'package_departure_id' => $lockedDeparture->id,
                'traveler_count' => $validated['traveler_count'],
                'total_price' => $package->price * $validated['traveler_count'],
                'requirement_answers' => $answers,
            ]);
        });

        return to_route('dashboard')->with('status', 'Pendaftaran paket berhasil dikirim. Tim kami akan menghubungi Anda.');
    }
}
