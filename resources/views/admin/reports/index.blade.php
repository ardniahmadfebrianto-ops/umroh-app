<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <span>LAPORAN</span>
            <h1>Rekap Laporan</h1>
            <p>Ringkasan pendaftaran, pendapatan, dan keterisian kuota paket Umroh dan Haji.</p>
        </div>
    </x-slot>

    @php
        $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.');
        $short = function ($n) {
            if ($n >= 1000000000) return 'Rp '.rtrim(rtrim(number_format($n / 1000000000, 2, ',', '.'), '0'), ',').' M';
            if ($n >= 1000000) return 'Rp '.rtrim(rtrim(number_format($n / 1000000, 1, ',', '.'), '0'), ',').' jt';
            return 'Rp '.number_format($n, 0, ',', '.');
        };
        $maxOrders = max(1, $months->max('orders'));
        $maxRevenue = max(1, $months->max('revenue'));
        $hasFilter = $filters['from'] || $filters['to'] || $filters['type'] !== 'all' || $filters['status'] !== 'all';
    @endphp

    <div class="report-page">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="report-filter" data-no-loading>
            <label>Dari tanggal daftar
                <input type="date" name="from" value="{{ $filters['from'] }}" class="package-form-input">
            </label>
            <label>Sampai
                <input type="date" name="to" value="{{ $filters['to'] }}" class="package-form-input">
            </label>
            <label>Jenis
                <select name="type" class="package-form-input">
                    <option value="all" @selected($filters['type'] === 'all')>Umroh &amp; Haji</option>
                    <option value="umroh" @selected($filters['type'] === 'umroh')>Umroh</option>
                    <option value="haji" @selected($filters['type'] === 'haji')>Haji</option>
                </select>
            </label>
            <label>Status
                <select name="status" class="package-form-input">
                    <option value="all" @selected($filters['status'] === 'all')>Semua</option>
                    <option value="approved" @selected($filters['status'] === 'approved')>Disetujui</option>
                    <option value="pending" @selected($filters['status'] === 'pending')>Menunggu</option>
                </select>
            </label>
            <div class="report-filter-actions">
                <button class="package-submit" type="submit">Terapkan</button>
                @if ($hasFilter)
                    <a href="{{ route('admin.reports.index') }}" class="report-link">Reset</a>
                @endif
                <a href="{{ route('admin.reports.index', array_merge(array_filter($filters, fn ($v) => $v && $v !== 'all'), ['export' => 'csv'])) }}" class="report-export" data-no-loading download>Unduh CSV</a>
            </div>
            @error('to')<small class="package-form-error">Tanggal akhir harus sama atau setelah tanggal awal.</small>@enderror
        </form>

        <section class="report-stats" aria-label="Ringkasan">
            <div class="report-stat is-main">
                <span>Pendapatan (disetujui)</span>
                <strong>{{ $short($summary['revenue']) }}</strong>
                <small>{{ $rp($summary['revenue']) }}</small>
            </div>
            <div class="report-stat">
                <span>Total pendaftaran</span>
                <strong>{{ number_format($summary['orders']) }}</strong>
                <small>{{ $summary['people'] }} akun · {{ number_format($summary['travelers']) }} jamaah</small>
            </div>
            <div class="report-stat">
                <span>Disetujui</span>
                <strong>{{ number_format($summary['approved']) }}</strong>
                <small>{{ $summary['orders'] ? round($summary['approved'] / $summary['orders'] * 100) : 0 }}% dari pendaftaran</small>
            </div>
            <div class="report-stat {{ $summary['pending'] ? 'is-warn' : '' }}">
                <span>Menunggu persetujuan</span>
                <strong>{{ number_format($summary['pending']) }}</strong>
                <small>Potensi {{ $short($summary['potential']) }}</small>
            </div>
        </section>

        <section class="report-split">
            @foreach (['umroh' => 'Umroh', 'haji' => 'Haji'] as $key => $label)
                <div class="report-type is-{{ $key }}">
                    <span>{{ $label }}</span>
                    <strong>{{ $short($byType[$key]['revenue']) }}</strong>
                    <small>{{ $byType[$key]['orders'] }} pendaftaran · {{ $byType[$key]['travelers'] }} jamaah</small>
                </div>
            @endforeach
        </section>

        <section class="admin-panel">
            <div class="admin-panel-heading">
                <div>
                    <h2>Tren pendaftaran per bulan</h2>
                    <p>Batang menunjukkan jumlah pendaftaran, angka di bawahnya pendapatan disetujui.</p>
                </div>
            </div>
            <div class="report-chart" role="img" aria-label="Grafik pendaftaran per bulan">
                @foreach ($months as $month)
                    <div class="report-bar">
                        <span class="report-bar-value">{{ $month['orders'] }}</span>
                        <div class="report-bar-track"><i style="height: {{ max(3, round($month['orders'] / $maxOrders * 100)) }}%"></i></div>
                        <b>{{ $month['label'] }}</b>
                        <small>{{ $month['revenue'] ? $short($month['revenue']) : '–' }}</small>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="admin-panel">
            <div class="admin-panel-heading">
                <div>
                    <h2>Per paket</h2>
                    <p>Diurutkan dari pendapatan terbesar.</p>
                </div>
            </div>
            <div class="package-table-wrap">
                <table class="package-table report-table">
                    <thead>
                        <tr><th>Paket</th><th>Jenis</th><th class="is-num">Pendaftaran</th><th class="is-num">Jamaah</th><th class="is-num">Disetujui</th><th class="is-num">Menunggu</th><th class="is-num">Pendapatan</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($byPackage as $row)
                            <tr>
                                <td><strong>{{ $row['name'] }}</strong></td>
                                <td><span class="report-chip is-{{ $row['type'] }}">{{ ucfirst($row['type']) }}</span></td>
                                <td class="is-num">{{ $row['orders'] }}</td>
                                <td class="is-num">{{ $row['travelers'] }}</td>
                                <td class="is-num">{{ $row['approved'] }}</td>
                                <td class="is-num">{{ $row['pending'] }}</td>
                                <td class="is-num"><strong>{{ $rp($row['revenue']) }}</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="report-empty">Tidak ada data untuk filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="admin-panel">
            <div class="admin-panel-heading">
                <div>
                    <h2>Keterisian kuota per keberangkatan</h2>
                    <p>Kapasitas = jamaah terdaftar + sisa kuota.</p>
                </div>
            </div>
            <div class="package-table-wrap">
                <table class="package-table report-table">
                    <thead>
                        <tr><th>Paket</th><th>Berangkat</th><th class="is-num">Terisi</th><th class="is-num">Sisa</th><th>Keterisian</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($departures as $row)
                            <tr class="{{ $row['past'] ? 'is-past' : '' }}">
                                <td><strong>{{ $row['package'] }}</strong></td>
                                <td>{{ $row['date']->locale('id')->translatedFormat('d M Y') }} @if ($row['past'])<small class="report-muted">selesai</small>@endif</td>
                                <td class="is-num">{{ $row['filled'] }}/{{ $row['capacity'] }}</td>
                                <td class="is-num">{{ $row['left'] }}</td>
                                <td>
                                    <div class="report-meter {{ $row['percent'] >= 90 ? 'is-full' : '' }}"><i style="width: {{ $row['percent'] }}%"></i></div>
                                    <small class="report-muted">{{ $row['percent'] }}%</small>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="report-empty">Belum ada keberangkatan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
