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

    public function store(Request $request, Package $package, \App\Services\InAppNotifier $inApp): RedirectResponse
    {
        abort_if($request->user()->role === 'admin', 403, 'Akun pengelola tidak dapat mendaftar paket.');

        $rules = [
            'departure_id' => ['required', 'integer', 'exists:package_departures,id'],
            'traveler_count' => ['required', 'integer', 'min:1', 'max:20'],
            'phone' => ['required', 'string', 'max:20', function (string $attribute, mixed $value, \Closure $fail): void {
                if (\App\Services\WhatsAppService::normalize($value) === null) {
                    $fail('Nomor WhatsApp tidak valid. Contoh: 08123456789.');
                }
            }],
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

        $request->user()->update(['phone' => \App\Services\WhatsAppService::normalize($validated['phone'])]);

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

        $inApp->notifyAdmins('Pendaftaran baru', $request->user()->name.' mendaftar paket '.$package->name.'.', route('admin.orders.index'), 'order');

        return to_route('dashboard')->with('status', 'Pendaftaran paket berhasil dikirim. Tim kami akan menghubungi Anda.');
    }
}
