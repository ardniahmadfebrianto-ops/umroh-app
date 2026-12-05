<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <span>PENGINGAT OTOMATIS</span>
            <h1>Jadwal Manasik</h1>
            <p>Tentukan tanggal manasik tiap keberangkatan. Pengingat dikirim otomatis ke jamaah yang pendaftarannya sudah disetujui.</p>
        </div>
    </x-slot>

    @php
        $today = today('Asia/Jakarta');
        $leadDays = max($settings->daily_start_day, $settings->frequent_start_day);
        $lastDays = min($settings->daily_end_day, $settings->frequent_end_day);

        $rows = $schedules->map(function ($schedule) use ($today, $leadDays, $lastDays) {
            $manasik = $schedule->manasik_date?->startOfDay();
            $days = $manasik ? (int) $today->diffInDays($manasik, false) : null;

            if (! $manasik) {
                $state = 'empty';
                $label = 'Belum diatur';
                $note = 'Jamaah belum menerima pengingat manasik.';
            } elseif ($days < 0) {
                $state = 'past';
                $label = 'Sudah lewat';
                $note = 'Manasik berlangsung '.$manasik->locale('id')->translatedFormat('d M Y').'. Tidak ada pengingat lagi; ubah tanggal bila manasik diundur.';
            } elseif ($days === 0) {
                $state = 'today';
                $label = 'Manasik hari ini';
                $note = 'Pengingat terakhir sudah terkirim sebelum hari ini.';
            } elseif ($days <= $leadDays) {
                $state = 'running';
                $label = 'Pengingat berjalan';
                $note = 'H-'.$days.' · pengingat berlangsung sampai H-'.$lastDays.'.';
            } else {
                $state = 'waiting';
                $label = 'Terjadwal';
                $note = 'Pengingat mulai '.$manasik->subDays($leadDays)->locale('id')->translatedFormat('d M Y').' (H-'.$leadDays.').';
            }

            return compact('schedule', 'manasik', 'days', 'state', 'label', 'note');
        });

        $withDate = $rows->filter(fn ($r) => $r['manasik'])->count();
        $running = $rows->whereIn('state', ['running', 'waiting'])->count();
        $missing = $rows->where('state', 'empty')->count();
    @endphp

    <div class="manasik-page">
        <section class="manasik-overview" aria-label="Ringkasan">
            <div class="manasik-overview-card {{ $missing ? 'is-warn' : 'is-ok' }}">
                <strong>{{ $missing }}</strong>
                <span>keberangkatan belum punya tanggal manasik</span>
            </div>
            <div class="manasik-overview-card is-ok">
                <strong>{{ $running }}</strong>
                <span>jadwal dengan pengingat aktif atau terjadwal</span>
            </div>
            <div class="manasik-overview-card">
                <strong>H-{{ $leadDays }} → H-{{ $lastDays }}</strong>
                <span>masa pengingat otomatis · <a href="{{ route('admin.notifications.index') }}">ubah pengaturan</a></span>
            </div>
        </section>

        <section class="admin-panel">
            <div class="admin-panel-heading">
                <div>
                    <h2>Keberangkatan mendatang</h2>
                    <p>{{ $withDate }} dari {{ $rows->count() }} jadwal sudah punya tanggal manasik. Pilih tanggal lalu simpan; kosongkan untuk menghapus.</p>
                </div>
            </div>

            <ul class="manasik-list">
                @forelse ($rows as $row)
                    @php
                        $schedule = $row['schedule'];
                        $mine = (string) old('_departure_id') === (string) $schedule->id;
                        $value = $mine ? old('manasik_date') : $schedule->manasik_date?->format('Y-m-d');
                    @endphp
                    <li class="manasik-item is-{{ $row['state'] }}">
                        <div class="manasik-item-main">
                            <strong>{{ $schedule->package->name }}</strong>
                            <span>Berangkat {{ $schedule->departure_date->locale('id')->translatedFormat('d M Y') }} · {{ $schedule->orders_count }} pendaftar</span>
                        </div>

                        <div class="manasik-item-status">
                            <span class="manasik-badge is-{{ $row['state'] }}">{{ $row['label'] }}</span>
                            <small>{{ $row['note'] }}</small>
                        </div>

                        <form method="POST" action="{{ route('admin.manasik.update', $schedule) }}" class="manasik-item-form">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="_departure_id" value="{{ $schedule->id }}">
                            <label class="sr-only" for="manasik-{{ $schedule->id }}">Tanggal manasik {{ $schedule->package->name }}</label>
                            <input id="manasik-{{ $schedule->id }}" type="date" name="manasik_date" class="package-form-input" value="{{ $value }}" max="{{ $schedule->departure_date->format('Y-m-d') }}">
                            <button class="package-submit" type="submit">Simpan</button>
                            @if ($mine)
                                @error('manasik_date')
                                    <small class="package-form-error">{{ $message }}</small>
                                @enderror
                            @endif
                        </form>
                    </li>
                @empty
                    <li class="manasik-empty">Belum ada keberangkatan mendatang. Buat jadwal keberangkatan dulu di menu <a href="{{ route('admin.packages') }}">Kelola Paket</a>.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-app-layout>
