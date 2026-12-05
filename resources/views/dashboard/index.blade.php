<x-app-layout>

    <div class="dashboard-page">
        @php
            $isAdmin = auth()->user()->role === 'admin';
            $hasSeats = fn ($p) => $p->departures->where('quota', '>', 0)->isNotEmpty();
            $firstName = \Illuminate\Support\Str::of(auth()->user()->name)->before(' ');
        @endphp
        <section class="dashboard-welcome">
            <div class="dashboard-welcome-copy">
                <span class="dashboard-welcome-eyebrow">{{ $isAdmin ? 'PENGELOLA SISTEM' : 'SELAMAT DATANG DI SAFAR' }}</span>
                <h2>Assalamu'alaikum, {{ $firstName }}</h2>
                <p>{{ $isAdmin ? 'Kelola paket, jadwal manasik, dan pengingat jamaah dari satu tempat.' : 'Pantau jadwal manasik dan keberangkatan Anda, serta temukan paket ibadah yang tersedia.' }}</p>

                <div class="dashboard-chips">
                    @if ($isAdmin)
                        <span class="dashboard-chip {{ $pendingOrders ? 'is-alert' : '' }}">{{ $pendingOrders }} pendaftaran menunggu</span>
                    @elseif ($myOrder)
                        <span class="dashboard-chip">Berangkat {{ $myOrder->departure->departure_date->format('d M Y') }}</span>
                        <span class="dashboard-chip">Manasik {{ $myOrder->departure->manasik_date ? $myOrder->departure->manasik_date->format('d M Y') : 'belum ditentukan' }}</span>
                    @else
                        <span class="dashboard-chip">Belum ada pendaftaran aktif</span>
                    @endif
                    @if ($daysToDeparture !== null)
                        <span class="dashboard-chip">Keberangkatan terdekat H-{{ $daysToDeparture }}</span>
                    @endif
                </div>

                <div class="dashboard-quick-actions">
                    @if ($isAdmin)
                        <a href="{{ route('admin.orders.index') }}" class="dashboard-quick is-primary">Tinjau pendaftaran</a>
                        <a href="{{ route('admin.notifications.index') }}" class="dashboard-quick">Kirim notifikasi</a>
                        <a href="{{ route('admin.manasik.index') }}" class="dashboard-quick">Jadwal manasik</a>
                    @else
                        <a href="{{ route('packages.browse') }}" class="dashboard-quick is-primary">Pilih paket</a>
                        <a href="{{ route('orders.index') }}" class="dashboard-quick">Pendaftaran saya</a>
                        <a href="{{ route('umrah-prayers') }}" class="dashboard-quick">Doa-doa umroh</a>
                    @endif
                </div>
            </div>

        </section>

        <section class="dashboard-stats" aria-label="Ringkasan">
            <article class="dashboard-stat stat-green">
                <span class="dashboard-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m12 3 8.5 4.5v9L12 21l-8.5-4.5v-9L12 3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m3.8 7.7 8.2 4.5 8.2-4.5M12 12.2V21" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
                <span class="dashboard-stat-copy"><span>Paket tersedia</span><strong>{{ $packages->count() }}</strong></span>
            </article>
            <article class="dashboard-stat stat-gold">
                <span class="dashboard-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="9" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0m1-15a3.5 3.5 0 0 1 0 6.8m1 2.2a6.5 6.5 0 0 1 4 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                <span class="dashboard-stat-copy"><span>{{ $isAdmin ? 'Total jamaah' : 'Kuota tersedia' }}</span><strong>{{ $isAdmin ? number_format($jamaahCount, 0, ',', '.') : number_format($totalQuota, 0, ',', '.') }}</strong></span>
            </article>
            <article class="dashboard-stat stat-blue">
                <span class="dashboard-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <span class="dashboard-stat-copy"><span>Keberangkatan terdekat</span><strong>{{ $nextDeparture ? \Illuminate\Support\Carbon::parse($nextDeparture)->format('d/m/Y') : '—' }}</strong></span>
            </article>
            @if ($isAdmin)
                <article class="dashboard-stat stat-amber">
                    <span class="dashboard-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M8 4h8l4 4v12H4V4h4Zm0 0v4h8V4M8 14h8M8 17h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    <span class="dashboard-stat-copy"><span>Menunggu persetujuan</span><strong>{{ $pendingOrders }}</strong></span>
                </article>
            @endif
        </section>

        <section>
            <div class="dashboard-section-heading">
                <div><h2>Paket Umroh</h2><p>Pilihan perjalanan yang tersedia saat ini.</p></div>
                @unless ($isAdmin)
                    <div class="dashboard-section-actions">
                        <a href="{{ route('packages.browse') }}" class="package-cancel">Buka halaman paket</a>
                    </div>
                @endunless
                @can('manage-packages')
                    <div class="dashboard-section-actions">
                        <a href="{{ route('admin.requirements.index') }}" class="package-cancel">Kelola persyaratan</a>
                        <a href="{{ route('admin.packages') }}" class="package-add-trigger">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            Kelola paket
                        </a>
                    </div>
                @endcan
            </div>

            @include('packages._catalog')
        </section>
    </div>
</x-app-layout>
