<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <span>JADWAL KEBERANGKATAN</span>
            <h1>{{ $package->name }}</h1>
            <p>Atur tanggal keberangkatan dan kuota jamaah untuk paket ini.</p>
        </div>
    </x-slot>

    <div class="package-edit-page package-schedule-page">
        @if (session('status'))
            <div class="package-status" role="status">{{ session('status') }}</div>
        @endif

        <section class="admin-panel package-list-panel">
            <div class="admin-panel-heading package-list-heading">
                <span class="panel-heading-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M16 3v4M8 3v4M3 10h18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                </span>
                <div>
                    <h2>Jadwal paket</h2>
                    <p>Harga paket Rp {{ number_format($package->price, 0, ',', '.') }} per jamaah.</p>
                </div>
                <div class="package-list-heading-actions">
                    <span class="package-count">{{ $departures->count() }} jadwal</span>
                    <button class="package-add-trigger" type="button" data-open-package-modal>
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        Tambah jadwal
                    </button>
                </div>
            </div>
            <div class="package-schedule-note">Setiap jadwal memiliki tanggal dan kuota sendiri. Informasi paket seperti harga dan fasilitas tetap sama.</div>
            <div class="package-table-wrap">
                <table class="package-table package-schedule-table">
                    <thead>
                        <tr>
                            <th scope="col">Tanggal keberangkatan</th>
                            <th scope="col">Jadwal manasik</th>
                            <th scope="col" class="package-align-right">Kuota jamaah</th>
                            <th scope="col" class="package-align-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($departures as $departure)
                            <tr>
                                <td class="package-date">{{ $departure->departure_date->format('d/m/Y') }}</td>
                                <td class="package-date">{{ $departure->manasik_date?->format('d/m/Y') ?? 'Belum diatur' }}</td>
                                <td class="package-quota">{{ number_format($departure->quota, 0, ',', '.') }} jamaah</td>
                                <td class="package-actions">
                                    <a class="package-action package-action-edit" href="{{ route('admin.packages.departures.edit', [$package, $departure]) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.packages.departures.destroy', [$package, $departure]) }}" onsubmit="return confirm('Hapus jadwal keberangkatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="package-action package-action-delete" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><div class="package-empty-state">Belum ada jadwal. Tambahkan tanggal keberangkatan untuk paket ini.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="package-schedule-footer">
                <a class="package-cancel" href="{{ route('admin.packages') }}">Kembali ke daftar paket</a>
            </div>
        </section>

        <dialog class="package-modal" data-package-modal @if ($errors->any()) data-open-on-load @endif aria-labelledby="departure-modal-title">
            <section class="admin-panel package-modal-panel">
                <div class="admin-panel-heading">
                    <span class="panel-heading-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M16 3v4M8 3v4M3 10h18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    </span>
                    <div>
                        <h2 id="departure-modal-title">Tambah jadwal</h2>
                        <p>{{ $package->name }}</p>
                    </div>
                    <button class="package-modal-close" type="button" data-close-package-modal aria-label="Tutup modal">&times;</button>
                </div>
                <div class="admin-panel-body">
                    <form method="POST" action="{{ route('admin.packages.departures.store', $package) }}" class="package-form package-schedule-form">
                        @csrf
                        <div class="package-form-field package-form-full">
                            <x-input-label for="departure_date" value="Tanggal keberangkatan" />
                            <x-text-input id="departure_date" name="departure_date" type="date" class="package-form-input" :value="old('departure_date')" required />
                            <x-input-error :messages="$errors->get('departure_date')" class="package-form-error" />
                        </div>
                        <div class="package-form-field package-form-full">
                            <x-input-label for="manasik_date" value="Tanggal manasik (opsional)" />
                            <x-text-input id="manasik_date" name="manasik_date" type="date" class="package-form-input" :value="old('manasik_date')" />
                            <x-input-error :messages="$errors->get('manasik_date')" class="package-form-error" />
                        </div>
                        <div class="package-form-field package-form-full">
                            <x-input-label for="quota" value="Kuota jamaah pada tanggal ini" />
                            <x-text-input id="quota" name="quota" type="number" min="0" class="package-form-input" :value="old('quota')" placeholder="Contoh: 40" required />
                            <x-input-error :messages="$errors->get('quota')" class="package-form-error" />
                        </div>
                        <button class="package-submit" type="submit">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            Simpan jadwal
                        </button>
                    </form>
                </div>
            </section>
        </dialog>
    </div>
</x-app-layout>
