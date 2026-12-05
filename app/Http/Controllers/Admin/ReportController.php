<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PackageDeparture;
use App\Models\PackageOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $orders = $this->orders($filters);

        if ($request->query('export') === 'csv') {
            return $this->csv($orders);
        }

        $approved = $orders->where('status', 'approved');

        $byPackage = $orders->groupBy('package_id')->map(function (Collection $rows) {
            $package = $rows->first()->package;
            $ok = $rows->where('status', 'approved');

            return [
                'name' => $package->name,
                'type' => $this->typeOf($package->name),
                'orders' => $rows->count(),
                'travelers' => $rows->sum('traveler_count'),
                'approved' => $ok->count(),
                'pending' => $rows->count() - $ok->count(),
                'revenue' => (float) $ok->sum('total_price'),
            ];
        })->sortByDesc('revenue')->values();

        $byType = collect(['umroh', 'haji'])->mapWithKeys(fn (string $type) => [$type => [
            'orders' => $byPackage->where('type', $type)->sum('orders'),
            'travelers' => $byPackage->where('type', $type)->sum('travelers'),
            'revenue' => $byPackage->where('type', $type)->sum('revenue'),
        ]]);

        $months = $this->months($filters, $orders);

        $departures = PackageDeparture::query()
            ->with('package')
            ->withSum('orders as travelers', 'traveler_count')
            ->orderBy('departure_date')
            ->get()
            ->filter(fn ($d) => $filters['type'] === 'all' || $this->typeOf($d->package->name) === $filters['type'])
            ->map(function ($d) {
                $filled = (int) $d->travelers;
                $capacity = $filled + $d->quota;

                return [
                    'package' => $d->package->name,
                    'type' => $this->typeOf($d->package->name),
                    'date' => $d->departure_date,
                    'capacity' => $capacity,
                    'filled' => $filled,
                    'left' => $d->quota,
                    'percent' => $capacity > 0 ? (int) round($filled / $capacity * 100) : 0,
                    'past' => $d->departure_date->lt(today('Asia/Jakarta')),
                ];
            })->values();

        return view('admin.reports.index', [
            'filters' => $filters,
            'summary' => [
                'orders' => $orders->count(),
                'travelers' => $orders->sum('traveler_count'),
                'approved' => $approved->count(),
                'pending' => $orders->count() - $approved->count(),
                'revenue' => (float) $approved->sum('total_price'),
                'potential' => (float) $orders->where('status', '!=', 'approved')->sum('total_price'),
                'people' => $orders->pluck('user_id')->unique()->count(),
            ],
            'byPackage' => $byPackage,
            'byType' => $byType,
            'months' => $months,
            'departures' => $departures,
        ]);
    }

    private function filters(Request $request): array
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'type' => ['nullable', 'in:all,umroh,haji'],
            'status' => ['nullable', 'in:all,approved,pending'],
        ]);

        return [
            'from' => $validated['from'] ?? null,
            'to' => $validated['to'] ?? null,
            'type' => $validated['type'] ?? 'all',
            'status' => $validated['status'] ?? 'all',
        ];
    }

    private function orders(array $filters): Collection
    {
        return PackageOrder::query()
            ->with(['package', 'user', 'departure'])
            ->when($filters['from'], fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($filters['to'], fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->when($filters['status'] !== 'all', fn ($q) => $q->where('status', $filters['status']))
            ->latest()
            ->get()
            ->filter(fn ($o) => $filters['type'] === 'all' || $this->typeOf($o->package->name) === $filters['type'])
            ->values();
    }

    private function months(array $filters, Collection $orders): Collection
    {
        $end = $filters['to'] ? Carbon::parse($filters['to']) : today('Asia/Jakarta');
        $start = $filters['from']
            ? Carbon::parse($filters['from'])
            : ($orders->isNotEmpty() ? $orders->min('created_at') : $end->copy()->subMonths(5));
        $start = Carbon::parse($start)->startOfMonth();

        // Batasi grafik ke 12 bulan terakhir agar tetap terbaca.
        if ($start->diffInMonths($end->copy()->startOfMonth()) > 11) {
            $start = $end->copy()->startOfMonth()->subMonths(11);
        }

        $grouped = $orders->groupBy(fn ($o) => $o->created_at->format('Y-m'));
        $rows = collect();

        for ($cursor = $start->copy(); $cursor->lte($end); $cursor->addMonth()) {
            $rows->push([
                'label' => $cursor->copy()->locale('id')->translatedFormat('M Y'),
                'orders' => $grouped->get($cursor->format('Y-m'), collect())->count(),
                'revenue' => (float) $grouped->get($cursor->format('Y-m'), collect())->where('status', 'approved')->sum('total_price'),
            ]);
        }

        return $rows;
    }

    private function csv(Collection $orders): StreamedResponse
    {
        $name = 'rekap-pendaftaran-'.now('Asia/Jakarta')->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($orders): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Tanggal daftar', 'Jamaah', 'Email', 'Jenis', 'Paket', 'Keberangkatan', 'Jumlah jamaah', 'Total (Rp)', 'Status']);

            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->created_at->format('Y-m-d H:i'),
                    $order->user->name,
                    $order->user->email,
                    ucfirst($this->typeOf($order->package->name)),
                    $order->package->name,
                    $order->departure->departure_date->format('Y-m-d'),
                    $order->traveler_count,
                    (int) $order->total_price,
                    $order->status === 'approved' ? 'Disetujui' : 'Menunggu',
                ]);
            }

            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function typeOf(string $packageName): string
    {
        return Str::startsWith(Str::lower(trim($packageName)), 'haji') ? 'haji' : 'umroh';
    }
}
