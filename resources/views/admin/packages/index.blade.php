<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <span>AREA PENGELOLA</span>
            <h1>Kelola Paket Umroh</h1>
            <p>Kelola informasi dan jadwal keberangkatan jamaah.</p>
        </div>
    </x-slot>

    <div class="admin-packages-page package-management-page">
        @if (session('status'))
            <div class="package-status" role="status">{{ session('status') }}</div>
        @endif
        <section class="admin-panel package-list-panel">
            <div class="admin-panel-heading package-list-heading">
                <span class="panel-heading-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m4.5 7.7 7.5 4.2 7.5-4.2M12 12v8.5" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                </span>
                <div>
                    <h2>Daftar paket</h2>
                    <p>Kelola dan tinjau paket perjalanan yang tersedia.</p>
                </div>
                <div class="package-list-heading-actions">
                    <span class="package-count">{{ $packages->count() }} paket</span>
                    <button class="package-add-trigger" type="button" data-open-package-modal>
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        Tambah paket
                    </button>
                </div>
            </div>
            <div class="package-table-wrap">
                <table class="package-table">
                    <thead>
                        <tr>
                            <th scope="col">Paket</th>
                            <th scope="col">Fasilitas</th>
                            <th scope="col">Durasi</th>
                            <th scope="col" class="package-align-right">Harga</th>
                            <th scope="col">Jadwal keberangkatan</th>
                            <th scope="col" class="package-align-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($packages as $package)
                            <tr>
                                <td>
                                    <p class="package-name">{{ $package->name }}</p>
                                </td>
                                <td><p class="package-description">{{ $package->description }}</p></td>
                                <td>{{ $package->duration_days ? $package->duration_days . ' hari' : 'Belum diatur' }}</td>
                                <td class="package-price">Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                                <td>
                                    <div class="package-departure-list">
                                        @forelse ($package->departures->take(2) as $departure)
                                            <span class="package-departure-item">{{ $departure->departure_date->format('d/m/Y') }} <small>Kuota {{ $departure->quota }}</small></span>
                                        @empty
                                            <span class="package-no-departure">Belum ada jadwal</span>
                                        @endforelse
                                        @if ($package->departures->count() > 2)
                                            <span class="package-more-departures">+{{ $package->departures->count() - 2 }} jadwal lainnya</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="package-actions">
                                    <a class="package-action package-action-edit" href="{{ route('admin.packages.departures', $package) }}">Jadwal</a>
                                    <a class="package-action package-action-edit" href="{{ route('admin.packages.edit', $package) }}" aria-label="Edit {{ $package->name }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" onsubmit="return confirm('Hapus paket ini beserta semua jadwal keberangkatannya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="package-action package-action-delete" type="submit" aria-label="Hapus {{ $package->name }}">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><div class="package-empty-state">Belum ada paket. Tambahkan paket pertama Anda.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <dialog class="package-modal" data-package-modal @if ($errors->any()) data-open-on-load @endif aria-labelledby="package-modal-title">
            <section class="admin-panel package-modal-panel">
                <div class="admin-panel-heading">
                    <span class="panel-heading-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </span>
                    <div>
                        <h2 id="package-modal-title">Tambah paket baru</h2>
                        <p>Lengkapi informasi perjalanan untuk jamaah.</p>
                    </div>
                    <button class="package-modal-close" type="button" data-close-package-modal aria-label="Tutup modal">&times;</button>
                </div>
                <div class="admin-panel-body">
                    <form method="POST" action="{{ route('admin.packages.store') }}" class="package-form">
                        @csrf
                        <div class="package-form-field package-form-full">
                            <x-input-label for="name" value="Nama paket" />
                            <x-text-input id="name" name="name" type="text" class="package-form-input" :value="old('name')" placeholder="Contoh: Umroh Reguler" required />
                            <x-input-error :messages="$errors->get('name')" class="package-form-error" />
                        </div>
                        <div class="package-form-field package-form-full">
                            <x-input-label for="duration_days" value="Durasi perjalanan (hari)" />
                            <x-text-input id="duration_days" name="duration_days" type="number" min="1" max="365" class="package-form-input" :value="old('duration_days')" placeholder="Contoh: 9" required />
                            <x-input-error :messages="$errors->get('duration_days')" class="package-form-error" />
                        </div>
                        <div class="package-form-field package-form-full">
                            <x-input-label for="price" value="Harga per jamaah (Rupiah)" />
                            <x-text-input id="price" name="price" type="number" min="0" step="1000" class="package-form-input" :value="old('price')" placeholder="Contoh: 25000000" required />
                            <x-input-error :messages="$errors->get('price')" class="package-form-error" />
                        </div>
                        <div class="package-form-field package-form-full">
                            <x-input-label for="description" value="Deskripsi dan fasilitas" />
                            <textarea id="description" name="description" rows="5" class="package-form-input package-form-textarea" placeholder="Jelaskan fasilitas dan informasi perjalanan." required>{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="package-form-error" />
                        </div>
                        <div class="package-form-section package-form-full">
                            <span>Jadwal keberangkatan pertama</span>
                            <p>Tanggal dan kuota ini menjadi jadwal pertama. Anda bisa menambahkan jadwal lain setelah paket dibuat.</p>
                        </div>
                        <div class="package-form-field">
                            <x-input-label for="departure_date" value="Tanggal keberangkatan" />
                            <x-text-input id="departure_date" name="departure_date" type="date" class="package-form-input" :value="old('departure_date')" required />
                            <x-input-error :messages="$errors->get('departure_date')" class="package-form-error" />
                        </div>
                        <div class="package-form-field">
                            <x-input-label for="quota" value="Kuota jamaah" />
                            <x-text-input id="quota" name="quota" type="number" min="0" class="package-form-input" :value="old('quota')" placeholder="Contoh: 40" required />
                            <x-input-error :messages="$errors->get('quota')" class="package-form-error" />
                        </div>
                        <button class="package-submit" type="submit">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            Simpan paket
                        </button>
                    </form>
                </div>
            </section>
        </dialog>
    </div>
</x-app-layout>
