<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <span>JADWAL PAKET</span>
            <h1>Jadwal Manasik</h1>
            <p>Atur tanggal manasik untuk setiap jadwal keberangkatan. Tanggal ini menjadi patokan pengingat manasik.</p>
        </div>
    </x-slot>

    <div class="package-edit-page package-schedule-page">
        @if (session('status'))
            <div class="package-status" role="status">{{ session('status') }}</div>
        @endif

        <section class="admin-panel package-list-panel">
            <div class="admin-panel-heading package-list-heading">
                <div>
                    <h2>Daftar jadwal manasik</h2>
                    <p>Pilih tanggal manasik lalu simpan pada jadwal paket yang sesuai.</p>
                </div>
                <span class="package-count">{{ $schedules->count() }} jadwal</span>
            </div>

            <div class="package-table-wrap">
                <table class="package-table">
                    <thead>
                        <tr>
                            <th scope="col">Paket</th>
                            <th scope="col">Keberangkatan</th>
                            <th scope="col">Tanggal manasik</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($schedules as $schedule)
                            <tr>
                                <td><strong>{{ $schedule->package->name }}</strong></td>
                                <td class="package-date">{{ $schedule->departure_date->format('d/m/Y') }}</td>
                                <td colspan="2">
                                    <form method="POST" action="{{ route('admin.manasik.update', $schedule) }}" class="package-actions" style="justify-content:flex-start; align-items:center; gap:10px">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="_departure_id" value="{{ $schedule->id }}">
                                        <input type="date" name="manasik_date" class="package-form-input" value="{{ (string) old('_departure_id') === (string) $schedule->id ? old('manasik_date', $schedule->manasik_date?->format('Y-m-d')) : $schedule->manasik_date?->format('Y-m-d') }}" max="{{ $schedule->departure_date->format('Y-m-d') }}" aria-label="Tanggal manasik untuk {{ $schedule->package->name }}">
                                        <button class="package-action package-action-edit" type="submit">Simpan</button>
                                    </form>
                                    @error('manasik_date')
                                        @if ((string) old('_schedule_id') === (string) $schedule->id)
                                            <small class="package-form-error">{{ $message }}</small>
                                        @endif
                                    @enderror
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><div class="package-empty-state">Belum ada jadwal keberangkatan mendatang. Buat jadwal terlebih dahulu di menu Kelola Paket.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
