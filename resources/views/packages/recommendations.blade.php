<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <span>REKOMENDASI CERDAS</span>
            <h1>Rekomendasi Paket Umroh</h1>
            <p>Temukan paket yang sesuai dengan anggaran, durasi, dan jadwal pilihan Anda.</p>
        </div>
    </x-slot>

    <div class="dashboard-page">
        <section class="registration-panel">
            <div class="registration-heading">
                <div><span class="registration-eyebrow">METODE SAW</span><h2>Preferensi perjalanan</h2><p>Bobot penilaian: anggaran 50%, durasi 30%, dan keberangkatan 20%.</p></div>
            </div>
            <form method="GET" action="{{ route('packages.recommendations') }}" class="grid gap-4 md:grid-cols-4 items-end">
                <div>
                    <label class="block mb-2 text-sm font-medium" for="budget">Anggaran per jamaah (Rp)</label>
                    <input class="package-form-input" id="budget" name="budget" type="number" min="1" step="1" value="{{ old('budget', $preferences['budget'] ?? '') }}" placeholder="Contoh: 30000000">
                    @error('budget')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium" for="duration">Durasi pilihan (hari)</label>
                    <input class="package-form-input" id="duration" name="duration" type="number" min="1" value="{{ old('duration', $preferences['duration'] ?? '') }}" placeholder="Contoh: 12">
                    @error('duration')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium" for="month">Bulan keberangkatan</label>
                    <select class="package-form-input" id="month" name="month">
                        <option value="">Bulan terdekat</option>
                        @foreach(range(1, 12) as $month)
                            <option value="{{ $month }}" @selected((int) ($preferences['month'] ?? 0) === $month)>{{ \Illuminate\Support\Carbon::create()->month($month)->translatedFormat('F') }}</option>
                        @endforeach
                    </select>
                    @error('month')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <button class="topbar-action justify-center" type="submit">Cari rekomendasi</button>
            </form>
        </section>

        <section>
            <div class="dashboard-section-heading"><div><h2>Peringkat paket</h2><p>Skor dihitung dari preferensi Anda dan data paket yang tersedia.</p></div></div>
            <div class="package-grid">
                @forelse($packages as $index => $package)
                    <article class="package-card p-6">
                        <div class="package-card-top"><span class="package-card-label">{{ $index === 0 ? 'Rekomendasi utama' : 'Peringkat '.($index + 1) }}</span><strong>{{ number_format($package->recommendation_score * 100, 1, ',', '.') }}%</strong></div>
                        <h3 class="text-xl font-semibold mt-4">{{ $package->name }}</h3>
                        <p class="package-card-price">Rp {{ number_format($package->price, 0, ',', '.') }} <small>/ jamaah</small></p>
                        <div class="package-card-meta">
                            <span>{{ $package->duration_days ? $package->duration_days.' hari' : 'Durasi belum diatur' }}</span>
                            <span>Berangkat {{ $package->recommendation_departure->departure_date->translatedFormat('d F Y') }}</span>
                            <span>Kuota {{ number_format($package->recommendation_departure->quota, 0, ',', '.') }}</span>
                        </div>
                        @if($package->description)<p class="mt-4">{{ $package->description }}</p>@endif
                        <a class="topbar-action mt-5 inline-flex" href="{{ route('orders.create', $package) }}">Lihat paket &amp; daftar</a>
                    </article>
                @empty
                    <div class="empty-state"><strong>Belum ada paket dengan jadwal dan kuota tersedia</strong><p>Coba periksa kembali setelah jadwal paket diperbarui.</p></div>
                @endforelse
            </div>
        </section>
    </div>
</x-app-layout>
