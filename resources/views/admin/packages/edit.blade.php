<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <span>AREA PENGELOLA</span>
            <h1>Edit Paket Umroh</h1>
            <p>Perbarui informasi dasar paket umroh.</p>
        </div>
    </x-slot>

    <div class="package-edit-page">
        <section class="admin-panel">
            <div class="admin-panel-heading">
                <span class="panel-heading-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="m14 5 5 5M4 20l4.2-.8L19 8.4 15.6 5 4.8 15.8 4 20Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <div>
                    <h2>{{ $package->name }}</h2>
                    <p>Nama, harga, dan fasilitas berlaku untuk semua jadwal paket ini.</p>
                </div>
            </div>

            <div class="admin-panel-body">
                <a class="package-manage-departures-link" href="{{ route('admin.packages.departures', $package) }}">
                    Kelola jadwal keberangkatan
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <form method="POST" action="{{ route('admin.packages.update', $package) }}" class="package-form">
                    @csrf
                    @method('PUT')
                    <div class="package-form-field package-form-full">
                        <x-input-label for="name" value="Nama paket" />
                        <x-text-input id="name" name="name" type="text" class="package-form-input" :value="old('name', $package->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="package-form-error" />
                    </div>
                    <div class="package-form-field package-form-full">
                        <x-input-label for="duration_days" value="Durasi perjalanan (hari)" />
                        <x-text-input id="duration_days" name="duration_days" type="number" min="1" max="365" class="package-form-input" :value="old('duration_days', $package->duration_days)" placeholder="Contoh: 9" required />
                        <x-input-error :messages="$errors->get('duration_days')" class="package-form-error" />
                    </div>
                    <div class="package-form-field package-form-full">
                        <x-input-label for="price" value="Harga per jamaah (Rupiah)" />
                        <x-text-input id="price" name="price" type="number" min="0" step="1000" class="package-form-input" :value="old('price', $package->price)" required />
                        <x-input-error :messages="$errors->get('price')" class="package-form-error" />
                    </div>
                    <div class="package-form-field package-form-full">
                        <x-input-label for="description" value="Deskripsi dan fasilitas" />
                        <textarea id="description" name="description" rows="5" class="package-form-input package-form-textarea" required>{{ old('description', $package->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="package-form-error" />
                    </div>
                    <div class="package-edit-actions">
                        <a class="package-cancel" href="{{ route('admin.packages') }}">Batal</a>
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
