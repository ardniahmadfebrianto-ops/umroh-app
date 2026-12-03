<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <span>JADWAL KEBERANGKATAN</span>
            <h1>{{ $package->name }}</h1>
            <p>Edit jadwal keberangkatan paket.</p>
        </div>
    </x-slot>

    <div class="package-edit-page">
        <section class="admin-panel">
            <div class="admin-panel-heading">
                <span class="panel-heading-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="m14 5 5 5M4 20l4.2-.8L19 8.4 15.6 5 4.8 15.8 4 20Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <div>
                    <h2>Edit jadwal</h2>
                    <p>Ubah tanggal dan kuota untuk jadwal ini.</p>
                </div>
            </div>
            <div class="admin-panel-body">
                <form method="POST" action="{{ route('admin.packages.departures.update', [$package, $departure]) }}" class="package-form package-schedule-form">
                    @csrf
                    @method('PUT')
                    <div class="package-form-field package-form-full">
                        <x-input-label for="departure_date" value="Tanggal keberangkatan" />
                        <x-text-input id="departure_date" name="departure_date" type="date" class="package-form-input" :value="old('departure_date', $departure->departure_date->format('Y-m-d'))" required />
                        <x-input-error :messages="$errors->get('departure_date')" class="package-form-error" />
                    </div>
                    <div class="package-form-field package-form-full">
                        <x-input-label for="manasik_date" value="Tanggal manasik (opsional)" />
                        <x-text-input id="manasik_date" name="manasik_date" type="date" class="package-form-input" :value="old('manasik_date', $departure->manasik_date?->format('Y-m-d'))" />
                        <x-input-error :messages="$errors->get('manasik_date')" class="package-form-error" />
                    </div>
                    <div class="package-form-field package-form-full">
                        <x-input-label for="quota" value="Kuota jamaah pada tanggal ini" />
                        <x-text-input id="quota" name="quota" type="number" min="0" class="package-form-input" :value="old('quota', $departure->quota)" required />
                        <x-input-error :messages="$errors->get('quota')" class="package-form-error" />
                    </div>
                    <div class="package-edit-actions">
                        <a class="package-cancel" href="{{ route('admin.packages.departures', $package) }}">Batal</a>
                        <button class="package-submit" type="submit">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Simpan perubahan
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</x-app-layout>
