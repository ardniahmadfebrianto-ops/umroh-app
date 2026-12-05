<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <span>JADWAL KEBERANGKATAN</span>
            <h1>{{ $package->name }}</h1>
            <p>Atur tanggal keberangkatan dan kuota jamaah untuk paket ini.</p>
        </div>
    </x-slot>

    <div class="package-edit-page package-schedule-page">
        <div class="page-back-row">
            <a class="package-cancel page-back-link" href="{{ route('admin.packages') }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 12H5m6-6-6 6 6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Kembali ke daftar paket
            </a>
        </div>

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
                                    <button type="button" class="package-action package-action-edit" data-modal-open="departure-edit-{{ $departure->id }}">Edit</button>
                                    <form method="POST" action="{{ route('admin.packages.departures.destroy', [$package, $departure]) }}" data-confirm="Jadwal keberangkatan ini akan dihapus dan tidak bisa dikembalikan." data-confirm-title="Hapus jadwal?">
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
        </section>

        <dialog class="package-modal" data-package-modal @if ($errors->any() && old('_dialog', 'new') === 'new') data-open-on-load @endif aria-labelledby="departure-modal-title">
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
                        <input type="hidden" name="_dialog" value="new">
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

        @foreach ($departures as $departure)
            @php($reopen = $errors->any() && old('_dialog') === 'edit-'.$departure->id)
            <dialog class="package-modal" data-modal id="departure-edit-{{ $departure->id }}" aria-labelledby="departure-edit-title-{{ $departure->id }}" @if ($reopen) data-open-on-load @endif>
                <section class="admin-panel package-modal-panel">
                    <div class="admin-panel-heading">
                        <span class="panel-heading-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="m14 5 5 5M4 20l4.2-.8L19 8.4 15.6 5 4.8 15.8 4 20Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <div>
                            <h2 id="departure-edit-title-{{ $departure->id }}">Edit jadwal</h2>
                            <p>{{ $package->name }} · {{ $departure->departure_date->format('d/m/Y') }}</p>
                        </div>
                        <button class="package-modal-close" type="button" data-modal-close aria-label="Tutup modal">&times;</button>
                    </div>
                    <div class="admin-panel-body">
                        <form method="POST" action="{{ route('admin.packages.departures.update', [$package, $departure]) }}" class="package-form package-schedule-form">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="_dialog" value="edit-{{ $departure->id }}">
                            <div class="package-form-field package-form-full">
                                <x-input-label for="edit-departure-date-{{ $departure->id }}" value="Tanggal keberangkatan" />
                                <x-text-input id="edit-departure-date-{{ $departure->id }}" name="departure_date" type="date" class="package-form-input" :value="$reopen ? old('departure_date') : $departure->departure_date->format('Y-m-d')" required />
                                <x-input-error :messages="$reopen ? $errors->get('departure_date') : []" class="package-form-error" />
                            </div>
                            <div class="package-form-field package-form-full">
                                <x-input-label for="edit-manasik-date-{{ $departure->id }}" value="Tanggal manasik (opsional)" />
                                <x-text-input id="edit-manasik-date-{{ $departure->id }}" name="manasik_date" type="date" class="package-form-input" :value="$reopen ? old('manasik_date') : $departure->manasik_date?->format('Y-m-d')" />
                                <x-input-error :messages="$reopen ? $errors->get('manasik_date') : []" class="package-form-error" />
                            </div>
                            <div class="package-form-field package-form-full">
                                <x-input-label for="edit-quota-{{ $departure->id }}" value="Kuota jamaah pada tanggal ini" />
                                <x-text-input id="edit-quota-{{ $departure->id }}" name="quota" type="number" min="0" class="package-form-input" :value="$reopen ? old('quota') : $departure->quota" required />
                                <x-input-error :messages="$reopen ? $errors->get('quota') : []" class="package-form-error" />
                            </div>
                            <div class="package-edit-actions">
                                <button type="button" class="package-cancel" data-modal-close>Batal</button>
                                <button class="package-submit" type="submit">Simpan perubahan</button>
                            </div>
                        </form>
                    </div>
                </section>
            </dialog>
        @endforeach
    </div>
</x-app-layout>
