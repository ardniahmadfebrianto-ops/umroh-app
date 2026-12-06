<x-app-layout>
    <x-slot name="header">
        <div class="page-heading"><span>PUSAT INFORMASI</span>
            <h1>Notifikasi Jamaah</h1>
            <p>Sampaikan pengumuman langsung ke perangkat jamaah yang mengaktifkan notifikasi.</p>
        </div>
    </x-slot>

    <div class="notification-admin-page">

        <section class="notification-hero">
            <div class="notification-hero-copy">
                <span class="notification-eyebrow">SAFAR UMROH / PUSAT KOMUNIKASI</span>
                <h2>Informasi penting, sampai tepat waktu.</h2>
                <p>Kirim pengumuman dan pantau konfirmasi kehadiran jamaah dari satu tempat.</p>
            </div>
            <div class="notification-stats" aria-label="Jumlah pelanggan notifikasi">
                <div><strong>{{ number_format($subscriberCount, 0, ',', '.') }}</strong><span>jamaah berlangganan</span>
                </div>
                <div><strong>{{ number_format($deviceCount, 0, ',', '.') }}</strong><span>perangkat terhubung</span>
                </div>
            </div>
            <div class="notification-hero-actions">
                <button class="package-submit" type="button" data-dialog-open="notification-compose-dialog">+ Buat
                    pengumuman</button>
                <button class="notification-settings-trigger" type="button"
                    data-dialog-open="notification-settings-dialog">Atur pengingat otomatis</button>
                <button class="notification-settings-trigger" type="button" data-test-push
                    data-url="{{ route('admin.notifications.test-push') }}">Tes notifikasi browser</button>
            </div>
        </section>

        <section class="notification-response-stats notification-overall-stats"
            aria-label="Total jawaban dari seluruh notifikasi">
            <a class="notification-total-card total-yes"
                href="{{ route('admin.notifications.responses', 'attending') }}"><span class="notification-total-icon"
                    aria-hidden="true">✓</span><span class="notification-total-label">BISA
                    HADIR</span><strong>{{ number_format($attendanceTotals['attending'], 0, ',', '.') }}</strong><small>Lihat
                    daftar jamaah</small></a>
            <a class="notification-total-card total-no"
                href="{{ route('admin.notifications.responses', 'not_attending') }}"><span
                    class="notification-total-icon" aria-hidden="true">×</span><span
                    class="notification-total-label">TIDAK
                    BISA</span><strong>{{ number_format($attendanceTotals['not_attending'], 0, ',', '.') }}</strong><small>Lihat
                    daftar jamaah</small></a>
            <a class="notification-total-card total-pending"
                href="{{ route('admin.notifications.responses', 'unanswered') }}"><span class="notification-total-icon"
                    aria-hidden="true">…</span><span class="notification-total-label">BELUM
                    MENJAWAB</span><strong>{{ number_format($attendanceTotals['unanswered'], 0, ',', '.') }}</strong><small>Lihat
                    daftar jamaah</small></a>
        </section>

        <dialog class="notification-dialog" id="notification-settings-dialog"
            aria-labelledby="notification-settings-title">
            <section class="admin-panel notification-settings-panel">
                <div class="admin-panel-heading">
                    <div>
                        <h2 id="notification-settings-title">Ketentuan pengingat otomatis</h2>
                        <p>Ubah rentang hari dan jam kirim. Zona waktu yang digunakan adalah WIB.</p>
                    </div><span class="notification-live-badge"><i></i> OTOMATIS</span><button
                        class="notification-dialog-close" type="button" data-dialog-close
                        aria-label="Tutup">&times;</button>
                </div>
                <div class="admin-panel-body">
                    <form method="POST" action="{{ route('admin.notifications.reminder-settings.update') }}"
                        class="notification-settings-form">
                        @csrf @method('PUT')
                    <fieldset class="notification-rule-card notification-package-rule-card">
                        <legend>Paket pengingat otomatis</legend>
                        <p>Pilih paket yang jadwal keberangkatan dan manasiknya diproses. Rentang H- dan jam di bawah berlaku untuk semua paket terpilih.</p>
                        <details class="notification-package-dropdown" data-package-dropdown>
                            <summary><span>Pilih paket</span><span class="notification-package-count" data-package-count></span></summary>
                            <div class="notification-package-options">
                                @forelse($reminderPackages as $package)
                                    <label class="notification-package-option"><input type="checkbox" name="package_ids[]" value="{{ $package->id }}" @checked(in_array($package->id, old('package_ids', $selectedReminderPackageIds)))><span>{{ $package->name }}</span></label>
                                @empty
                                    <p class="notification-calendar-empty">Belum ada paket dengan jadwal keberangkatan.</p>
                                @endforelse
                            </div>
                        </details>
                        <x-input-error :messages="$errors->get('package_ids')" />
                        <x-input-error :messages="$errors->get('package_ids.*')" />
                    </fieldset>
                        <fieldset class="notification-rule-card">
                            <legend>Pengingat harian</legend>
                            <p>Kirim satu kali sehari dalam rentang ini.</p>
                            <div class="notification-rule-days">
                                <div class="package-form-field"><label for="daily_start_day">Mulai pada H-</label><input
                                        id="daily_start_day" name="daily_start_day" type="number" min="1"
                                        max="60" class="package-form-input"
                                        value="{{ old('daily_start_day', $reminderSettings->daily_start_day) }}"
                                        required><x-input-error :messages="$errors->get('daily_start_day')" /></div>
                                <div class="package-form-field"><label for="daily_end_day">Berakhir pada
                                        H-</label><input id="daily_end_day" name="daily_end_day" type="number"
                                        min="1" max="60" class="package-form-input"
                                        value="{{ old('daily_end_day', $reminderSettings->daily_end_day) }}"
                                        required><x-input-error :messages="$errors->get('daily_end_day')" /></div>
                            </div>
                            <div class="package-form-field"><label for="daily_time">Jam kirim</label><input
                                    id="daily_time" name="daily_time" type="time" class="package-form-input"
                                    value="{{ old('daily_time', $reminderSettings->daily_time) }}"
                                    required><x-input-error :messages="$errors->get('daily_time')" /></div>
                        </fieldset>
                        <fieldset class="notification-rule-card">
                            <legend>Pengingat lebih sering</legend>
                            <p>Kirim pada beberapa jam dalam rentang ini (maksimal empat kali sehari).</p>
                            <div class="notification-rule-days">
                                <div class="package-form-field"><label for="frequent_start_day">Mulai pada
                                        H-</label><input id="frequent_start_day" name="frequent_start_day"
                                        type="number" min="1" max="60" class="package-form-input"
                                        value="{{ old('frequent_start_day', $reminderSettings->frequent_start_day) }}"
                                        required><x-input-error :messages="$errors->get('frequent_start_day')" /></div>
                                <div class="package-form-field"><label for="frequent_end_day">Berakhir pada
                                        H-</label><input id="frequent_end_day" name="frequent_end_day" type="number"
                                        min="1" max="60" class="package-form-input"
                                        value="{{ old('frequent_end_day', $reminderSettings->frequent_end_day) }}"
                                        required><x-input-error :messages="$errors->get('frequent_end_day')" /></div>
                            </div>
                            <div class="package-form-field"><label for="frequent_times">Jam kirim (pisahkan dengan
                                    koma)</label><input id="frequent_times" name="frequent_times"
                                    class="package-form-input"
                                    value="{{ old('frequent_times', implode(',', $reminderSettings->frequent_times)) }}"
                                    placeholder="09:00,17:00" required><small>Format 24 jam, contoh
                                    09:00,17:00.</small><x-input-error :messages="$errors->get('frequent_times')" /></div>
                        </fieldset>
                        <fieldset class="notification-rule-card notification-test-rule-card">
                            <legend>Mode uji sementara</legend>
                            <p>Pengingat percobaan hanya dikirim ke perangkat akun admin yang menyimpan pengaturan ini.
                                Mode berhenti otomatis setelah 30 menit.</p>
                            <div class="notification-test-controls">
                                <label class="notification-test-toggle" for="test_mode_enabled"><input
                                        id="test_mode_enabled" name="test_mode_enabled" type="checkbox"
                                        value="1" @checked(old('test_mode_enabled', $reminderSettings->test_mode_enabled))><span>Aktifkan pengingat
                                        uji</span></label>
                                <div class="package-form-field"><label for="test_interval_minutes">Kirim
                                        setiap</label><select id="test_interval_minutes" name="test_interval_minutes"
                                        class="package-form-input">
                                        @foreach ([2, 3, 5, 10] as $minutes)
                                            <option value="{{ $minutes }}" @selected((int) old('test_interval_minutes', $reminderSettings->test_interval_minutes) === $minutes)>
                                                {{ $minutes }} menit</option>
                                        @endforeach
                                    </select><x-input-error :messages="$errors->get('test_interval_minutes')" /></div>
                            </div>
                        </fieldset>
                        @error('frequent_start_day')
                            <p class="notification-settings-error">{{ $message }}</p>
                        @enderror
                        <button class="package-submit notification-settings-submit" type="submit">Simpan
                            ketentuan</button>
                    </form>
                    <section class="notification-calendar-preview" aria-labelledby="notification-calendar-title">
                        <div class="notification-calendar-heading"><span class="notification-calendar-icon"
                                aria-hidden="true"><svg viewBox="0 0 24 24" fill="none">
                                    <rect x="3.5" y="5" width="17" height="16" rx="3"
                                        stroke="currentColor" stroke-width="1.6" />
                                    <path d="M7.5 3v4M16.5 3v4M4 9h16" stroke="currentColor" stroke-width="1.6"
                                        stroke-linecap="round" />
                                    <path d="M8 13h2m4 0h2m-8 4h2" stroke="currentColor" stroke-width="1.6"
                                        stroke-linecap="round" />
                                </svg></span>
                            <div>
                                <h3 id="notification-calendar-title">Kalender pengingat</h3>
                                <p>Perkiraan tanggal pengiriman untuk keberangkatan terdekat.</p>
                            </div>
                        </div>
                        @forelse($reminderPreviews as $preview)
                            <article class="notification-calendar-row">
                                <div class="notification-calendar-departure">
                                    <strong>{{ $preview['package'] }}</strong><span>Berangkat
                                        {{ $preview['departure_date'] }}</span></div>
                                <div class="notification-calendar-dates"><span><small>Harian ·
                                            H-{{ $reminderSettings->daily_start_day }} s.d.
                                            H-{{ $reminderSettings->daily_end_day }} ·
                                            {{ $reminderSettings->daily_time }}
                                            WIB</small><strong>{{ $preview['daily_dates'] }}</strong></span><span><small>Lebih
                                            sering · H-{{ $reminderSettings->frequent_start_day }} s.d.
                                            H-{{ $reminderSettings->frequent_end_day }} ·
                                            {{ implode(', ', $reminderSettings->frequent_times) }}
                                            WIB</small><strong>{{ $preview['frequent_dates'] }}</strong></span></div>
                            </article>
                            @if ($preview['manasik_date'])
                                <article class="notification-calendar-row">
                                    <div class="notification-calendar-departure"><strong>{{ $preview['package'] }} ·
                                            Manasik</strong><span>Manasik {{ $preview['manasik_date'] }}</span></div>
                                    <div class="notification-calendar-dates"><span><small>Harian ·
                                                H-{{ $reminderSettings->daily_start_day }} s.d.
                                                H-{{ $reminderSettings->daily_end_day }} ·
                                                {{ $reminderSettings->daily_time }}
                                                WIB</small><strong>{{ $preview['manasik_daily_dates'] }}</strong></span><span><small>Lebih
                                                sering · H-{{ $reminderSettings->frequent_start_day }} s.d.
                                                H-{{ $reminderSettings->frequent_end_day }} ·
                                                {{ implode(', ', $reminderSettings->frequent_times) }}
                                                WIB</small><strong>{{ $preview['manasik_frequent_dates'] }}</strong></span>
                                    </div>
                                </article>
                            @endif
                        @empty
                            <p class="notification-calendar-empty">Belum ada jadwal keberangkatan mendatang untuk
                                ditampilkan.</p>
                        @endforelse
                    </section>
                </div>
            </section>

        </dialog>

        <dialog class="notification-dialog notification-compose-dialog" id="notification-compose-dialog"
            aria-labelledby="notification-compose-title">
            <section class="admin-panel notification-compose-panel">
                <div class="admin-panel-heading">
                    <div>
                        <h2 id="notification-compose-title">Buat pengumuman</h2>
                        <p>Pilih penerima, tulis atau pilih template pesan, lalu kirim.</p>
                    </div><span class="notification-live-badge"><i></i> BROWSER + WHATSAPP</span><button
                        class="notification-dialog-close" type="button" data-dialog-close
                        aria-label="Tutup">&times;</button>
                </div>
                <div class="admin-panel-body">
                    <form method="POST" action="{{ route('admin.notifications.send') }}" class="compose-form" data-compose-form>
                        @csrf

                        {{-- 1. Penerima --}}
                        <section class="compose-step">
                            <div class="compose-step-title"><span>1</span><strong>Penerima</strong></div>
                            @php $audienceValue = old('audience', 'all'); @endphp
                            <div class="audience-cards" role="radiogroup" aria-label="Kirim kepada">
                                <label class="audience-card">
                                    <input type="radio" name="audience" value="all" @checked($audienceValue === 'all')>
                                    <span class="audience-card-body">
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3.5" stroke="currentColor" stroke-width="1.6"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0m1-15a3.5 3.5 0 0 1 0 6.8m1 2.2a6.5 6.5 0 0 1 4 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                        <strong>Semua jamaah</strong>
                                        <small>{{ count($jamaahList) }} jamaah terdaftar</small>
                                    </span>
                                </label>
                                <label class="audience-card">
                                    <input type="radio" name="audience" value="departure" @checked($audienceValue === 'departure')>
                                    <span class="audience-card-body">
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3" stroke="currentColor" stroke-width="1.6"/><path d="M16 3v4M8 3v4M3 10h18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                        <strong>Per jadwal paket</strong>
                                        <small>Pendaftar yang sudah disetujui</small>
                                    </span>
                                </label>
                                <label class="audience-card">
                                    <input type="radio" name="audience" value="selected" @checked($audienceValue === 'selected')>
                                    <span class="audience-card-body">
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.6"/><path d="M4 20a8 8 0 0 1 16 0m-2-6 2 2 3-3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        <strong>Pilih jamaah</strong>
                                        <small>Tentukan sendiri penerimanya</small>
                                    </span>
                                </label>
                            </div>
                            <x-input-error :messages="$errors->get('audience')" />

                            {{-- Semua jamaah --}}
                            <div class="compose-group" data-group="all" @if ($audienceValue !== 'all') hidden @endif>
                                <label class="only-approved">
                                    <input type="checkbox" name="only_approved" value="1" data-only-approved @checked(old('only_approved'))>
                                    <span>
                                        <strong>Hanya jamaah yang pendaftarannya sudah disetujui</strong>
                                        <small>Setiap jamaah menerima pesan dengan paket dan tanggal keberangkatannya sendiri. Cocok untuk template yang memakai data paket. Kosongkan untuk pengumuman umum ke semua akun.</small>
                                    </span>
                                </label>
                            </div>

                            {{-- Per jadwal --}}
                            <div class="compose-group" data-group="departure" @if ($audienceValue !== 'departure') hidden @endif>
                                <div class="compose-row">
                                    <div class="package-form-field">
                                        <label for="event_type">Jenis acara</label>
                                        <select id="event_type" name="event_type" class="package-form-input" data-event-type>
                                            <option value="departure" @selected(old('event_type', 'departure') === 'departure')>Keberangkatan</option>
                                            <option value="manasik" @selected(old('event_type') === 'manasik')>Manasik</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('event_type')" />
                                    </div>
                                    <div class="package-form-field">
                                        <label for="package_departure_id" data-schedule-label>Jadwal keberangkatan</label>
                                        <select id="package_departure_id" name="package_departure_id" class="package-form-input" data-departure-audience-select>
                                            <option value="">Pilih paket dan tanggal</option>
                                            @foreach ($targetDepartures as $departure)
                                                <option value="{{ $departure->id }}"
                                                    data-package-name="{{ $departure->package->name }}"
                                                    data-departure-date="{{ $departure->departure_date->format('d/m/Y') }}"
                                                    data-manasik-date="{{ $departure->manasik_date?->format('d/m/Y') ?? '' }}"
                                                    @selected((string) old('package_departure_id') === (string) $departure->id)>{{ $departure->package->name }} · {{ $departure->departure_date->format('d/m/Y') }}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error :messages="$errors->get('package_departure_id')" />
                                    </div>
                                </div>
                                <small class="compose-hint" data-manasik-empty hidden>Belum ada tanggal manasik yang bisa dipilih. <a href="{{ route('admin.manasik.index') }}">Atur jadwal manasik</a> terlebih dahulu.</small>
                            </div>

                            {{-- Pilih jamaah --}}
                            <div class="compose-group" data-group="selected" @if ($audienceValue !== 'selected') hidden @endif>
                                <div class="jamaah-picker">
                                    <div class="jamaah-picker-bar">
                                        <input type="search" class="package-form-input" placeholder="Cari nama, email, atau nomor…" data-jamaah-search aria-label="Cari jamaah">
                                        <button type="button" class="package-cancel" data-jamaah-all>Pilih semua yang terjangkau</button>
                                        <button type="button" class="package-cancel" data-jamaah-none>Kosongkan</button>
                                    </div>
                                    <ul class="jamaah-list" data-jamaah-list>
                                        @forelse ($jamaahList as $jamaah)
                                            <li class="{{ $jamaah['reachable'] ? '' : 'is-unreachable' }}" data-search="{{ mb_strtolower($jamaah['name'].' '.$jamaah['email'].' '.$jamaah['phone']) }}">
                                                <label>
                                                    <input type="checkbox" name="user_ids[]" value="{{ $jamaah['id'] }}" @disabled(! $jamaah['reachable']) @checked(in_array($jamaah['id'], array_map('intval', (array) old('user_ids', []))))>
                                                    <span class="jamaah-avatar" aria-hidden="true">{{ strtoupper(mb_substr($jamaah['name'], 0, 1)) }}</span>
                                                    <span class="jamaah-info">
                                                        <strong>{{ $jamaah['name'] }}</strong>
                                                        <small>{{ $jamaah['phone'] ?: $jamaah['email'] }} · {{ $jamaah['paket'] !== '-' ? $jamaah['paket'] : 'belum ada paket disetujui' }}</small>
                                                    </span>
                                                    <span class="jamaah-channels">
                                                        @if ($jamaah['wa'])<em class="is-wa">WA</em>@endif
                                                        @if ($jamaah['push'])<em class="is-push">Browser</em>@endif
                                                        @unless ($jamaah['reachable'])<em class="is-none">Belum terjangkau</em>@endunless
                                                    </span>
                                                </label>
                                            </li>
                                        @empty
                                            <li class="jamaah-empty">Belum ada akun jamaah.</li>
                                        @endforelse
                                        <li class="jamaah-empty" data-jamaah-nomatch hidden>Tidak ada jamaah yang cocok dengan pencarian.</li>
                                    </ul>
                                    <div class="jamaah-picker-foot"><span><b data-jamaah-count>0</b> jamaah dipilih</span><span>Jamaah tanpa nomor WhatsApp dan tanpa push tidak bisa dipilih.</span></div>
                                </div>
                                <x-input-error :messages="$errors->get('user_ids')" />
                            </div>
                        </section>

                        {{-- 2. Pesan --}}
                        <section class="compose-step">
                            <div class="compose-step-title"><span>2</span><strong>Isi pesan</strong></div>

                            <div class="template-section">
                                <span class="template-label">Pilih template <small>— label data paket berarti isinya mengikuti paket dan jadwal tiap jamaah</small></span>
                                <div class="template-grid" data-template-grid>
                                    @foreach ([
                                        ['umum', 'Pengumuman umum', '📢', false],
                                        ['doa', 'Doa & ucapan', '🤲', false],
                                        ['manasik', 'Pengingat manasik', '🕋', true],
                                        ['berangkat', 'Pengingat keberangkatan', '✈️', true],
                                        ['dokumen', 'Lengkapi dokumen', '📄', true],
                                        ['jadwal', 'Perubahan jadwal', '🗓️', true],
                                        ['setuju', 'Pendaftaran disetujui', '✅', true],
                                    ] as [$key, $label, $emoji, $personal])
                                        <button type="button" class="template-chip" data-template="{{ $key }}" @if ($personal) data-personal title="Memakai data paket dan tanggal masing-masing jamaah" @endif><span aria-hidden="true">{{ $emoji }}</span>{{ $label }}@if ($personal)<i class="template-tag">data paket</i>@endif</button>
                                    @endforeach
                                </div>
                                @if ($reusableCampaigns->isNotEmpty())
                                    <details class="template-previous">
                                        <summary>Atau pakai ulang pengumuman sebelumnya</summary>
                                        <select id="notification-template" class="package-form-input" data-notification-template>
                                            <option value="">Pilih pengumuman…</option>
                                            @foreach ($reusableCampaigns as $previousCampaign)
                                                <option value="{{ $previousCampaign->id }}"
                                                    data-title="{{ $previousCampaign->title }}"
                                                    data-body="{{ $previousCampaign->body }}"
                                                    data-url="{{ $previousCampaign->url }}">
                                                    {{ $previousCampaign->title }} · {{ $previousCampaign->created_at->format('d/m/Y') }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </details>
                                @endif
                            </div>

                            <div class="package-form-field">
                                <label for="title">Judul <small class="compose-count" data-count-for="title">0/80</small></label>
                                <input id="title" name="title" class="package-form-input" value="{{ old('title') }}" maxlength="80" placeholder="Contoh: Jadwal keberangkatan diperbarui" required>
                                <x-input-error :messages="$errors->get('title')" />
                            </div>
                            <div class="package-form-field">
                                <label for="body">Isi pesan <small class="compose-count" data-count-for="body">0/240</small></label>
                                <textarea id="body" name="body" class="package-form-input notification-message-input" maxlength="240" rows="4" placeholder="Tulis pesan, atau pilih template di atas." required>{{ old('body') }}</textarea>
                                <div class="placeholder-row">
                                    <span>Sisipkan data otomatis:</span>
                                    @foreach (['{nama}', '{paket}', '{tanggal_berangkat}', '{tanggal_manasik}'] as $ph)
                                        <button type="button" class="placeholder-chip" data-insert="{{ $ph }}">{{ $ph }}</button>
                                    @endforeach
                                </div>
                                <x-input-error :messages="$errors->get('body')" />
                            </div>
                        </section>

                        {{-- 3. Tautan & pratinjau --}}
                        <section class="compose-step">
                            <div class="compose-step-title"><span>3</span><strong>Tautan &amp; pratinjau</strong></div>
                            <div class="package-form-field">
                                <label for="url">Halaman yang dibuka saat pesan diketuk <small>(opsional)</small></label>
                                <select id="url-preset" class="package-form-input" data-url-preset>
                                    <option value="">Dashboard (bawaan)</option>
                                    <option value="/jamaah/pendaftaran">Pendaftaran saya</option>
                                    <option value="/jamaah/paket">Pilih paket</option>
                                    <option value="/panduan-doa-umroh">Doa umroh</option>
                                    <option value="/kotak-masuk">Kotak masuk</option>
                                    <option value="custom">Alamat lain…</option>
                                </select>
                                <input id="url" name="url" class="package-form-input" value="{{ old('url') }}" placeholder="/jamaah/pendaftaran" data-url-input hidden>
                                <x-input-error :messages="$errors->get('url')" />
                            </div>
                            <aside class="notification-preview compose-preview" aria-label="Pratinjau notifikasi">
                                <span class="notification-preview-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
                                <span><small data-preview-who>SAFAR UMROH · CONTOH TAMPILAN</small><strong data-preview-title>Pratinjau judul</strong><span data-preview-body>Isi notifikasi akan tampil di sini.</span></span>
                            </aside>
                            <p class="compose-hint compose-autofill">Nama jamaah, paket, dan tanggal terisi otomatis dari data masing-masing jamaah saat pesan dikirim.</p>
                            <p class="compose-warn" data-autofill-warn hidden></p>
                        </section>

                        <div class="compose-footer">
                            <p data-compose-summary>Akan dikirim ke semua jamaah yang bisa dijangkau.</p>
                            <div class="package-edit-actions">
                                <button type="button" class="package-cancel" data-dialog-close>Batal</button>
                                <button class="package-submit notification-send-button" type="submit">Kirim pengumuman</button>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        </dialog>

        <section class="admin-panel notification-history-panel">
            <div class="admin-panel-heading"><div><h2>Riwayat pengumuman</h2><p>Pilih paket untuk melihat rekap konfirmasi dan pengumuman di dalamnya.</p></div></div>
            <div class="notification-package-history-list">
                @forelse($campaignGroups as $group)
                    <details class="notification-package-history">
                        <summary>
                            <span class="notification-package-history-name"><strong>{{ $group['name'] }}</strong><small>{{ $group['campaigns']->count() }} pengumuman</small></span>
                            <span class="notification-package-history-counts"><span><strong>{{ number_format($group['attending_count'], 0, ',', '.') }}</strong> bisa hadir</span><span><strong>{{ number_format($group['not_attending_count'], 0, ',', '.') }}</strong> tidak bisa</span><span><strong>{{ number_format($group['unanswered_count'], 0, ',', '.') }}</strong> belum menjawab</span></span>
                        </summary>
                        <div class="notification-package-history-campaigns">
                            @foreach($group['campaigns'] as $campaign)
                                <article class="notification-history-campaign">
                                    <div class="notification-history-campaign-copy">
                                        <strong>{{ $campaign->title }}</strong>
                                        <small>{{ ($campaign->is_automatic ? 'Pengingat otomatis · ' : '').($campaign->departure ? $campaign->departure->departure_date->format('d/m/Y') : 'Semua jamaah') }} · {{ $campaign->created_at->format('d M Y, H:i') }}</small>
                                        <span class="notification-history-body">{{ $campaign->body }}</span>
                                    </div>
                                    <div class="notification-history-campaign-stats"><span><strong>{{ $campaign->attending_count }}</strong> bisa hadir</span><span><strong>{{ $campaign->not_attending_count }}</strong> tidak bisa</span><span><strong>{{ $campaign->responses_count - $campaign->attending_count - $campaign->not_attending_count }}</strong> belum menjawab</span></div>
                                    <a class="package-action package-action-edit" href="{{ route('admin.notifications.show', $campaign) }}">Lihat jawaban</a>
                                </article>
                            @endforeach
                        </div>
                    </details>
                @empty
                    <p class="notification-calendar-empty">Belum ada notifikasi yang dikirim.</p>
                @endforelse
            </div>
        </section>
    </div>

    <script>
        (() => {
            const dialogs = [...document.querySelectorAll('.notification-dialog')];
            document.querySelectorAll('[data-dialog-open]').forEach((button) => {
                button.addEventListener('click', () => document.getElementById(button.dataset.dialogOpen)?.showModal());
            });
            document.querySelectorAll('[data-dialog-close]').forEach((button) => {
                button.addEventListener('click', () => button.closest('dialog')?.close());
            });
            dialogs.forEach((dialog) => dialog.addEventListener('click', (event) => {
                if (event.target === dialog) dialog.close();
            }));

            document.querySelectorAll('[data-package-dropdown]').forEach((dropdown) => {
                const count = dropdown.querySelector('[data-package-count]');
                const checkboxes = [...dropdown.querySelectorAll('input[name="package_ids[]"]')];
                const updateCount = () => {
                    count.textContent = `${checkboxes.filter((checkbox) => checkbox.checked).length} paket dipilih`;
                };
                checkboxes.forEach((checkbox) => checkbox.addEventListener('change', updateCount));
                updateCount();
            });

            const form = document.querySelector('[data-compose-form]');
            if (form) {
                const $ = (selector) => form.querySelector(selector);
                const title = form.elements.namedItem('title');
                const body = form.elements.namedItem('body');
                const url = $('[data-url-input]');
                const urlPreset = $('[data-url-preset]');
                const eventType = $('[data-event-type]');
                const departureSelect = $('[data-departure-audience-select]');
                const audienceRadios = [...form.querySelectorAll('input[name="audience"]')];
                const checkboxes = () => [...form.querySelectorAll('input[name="user_ids[]"]')];
                const summary = $('[data-compose-summary]');
                const onlyApproved = $('[data-only-approved]');
                const jamaahCount = $('[data-jamaah-count]');

                // Template pesan
                const templates = {
                    manasik: { personal: true, event: 'manasik', url: '/jamaah/pendaftaran', title: 'Pengingat manasik {paket}',
                        body: 'Assalamualaikum {nama}, manasik paket {paket} akan dilaksanakan pada {tanggal_manasik}, keberangkatan {tanggal_berangkat}. Mohon hadir tepat waktu dan konfirmasi kehadiran Anda.' },
                    berangkat: { personal: true, event: 'departure', url: '/jamaah/pendaftaran', title: 'Pengingat keberangkatan {paket}',
                        body: 'Assalamualaikum {nama}, keberangkatan paket {paket} pada {tanggal_berangkat}. Pastikan paspor, dokumen, dan perlengkapan sudah siap.' },
                    dokumen: { personal: true, url: '/jamaah/pendaftaran', title: 'Mohon lengkapi dokumen {paket}',
                        body: 'Assalamualaikum {nama}, mohon segera lengkapi dokumen paket {paket} (berangkat {tanggal_berangkat}) agar dapat kami proses.' },
                    jadwal: { personal: true, event: 'departure', url: '/jamaah/pendaftaran', title: 'Perubahan jadwal {paket}',
                        body: 'Assalamualaikum {nama}, ada pembaruan jadwal paket {paket}. Berangkat: {tanggal_berangkat}, manasik: {tanggal_manasik}. Mohon periksa kembali.' },
                    setuju: { personal: true, url: '/jamaah/pendaftaran', title: 'Pendaftaran {paket} disetujui',
                        body: 'Alhamdulillah {nama}, pendaftaran paket {paket} telah disetujui. Keberangkatan: {tanggal_berangkat}. Informasi selanjutnya akan kami sampaikan di sini.' },
                    doa: { title: 'Semoga perjalanan lancar',
                        body: 'Assalamualaikum {nama}, semoga Allah mudahkan seluruh persiapan dan perjalanan ibadah Anda. Aamiin.' },
                    umum: { title: 'Pengumuman Safar Umroh',
                        body: 'Assalamualaikum {nama}, ' },
                };

                const jamaahData = @json($jamaahList);
                const dashDate = (value) => (value || '').split('/').join('-');
                const sampleJamaah = () => {
                    const checked = checkboxes().find((c) => c.checked);
                    if (checked) return jamaahData.find((j) => String(j.id) === checked.value);
                    return jamaahData.find((j) => j.reachable && j.paket !== '-') || jamaahData.find((j) => j.reachable) || jamaahData[0];
                };
                const sample = () => {
                    const mode = audienceRadios.find((r) => r.checked)?.value;
                    const person = sampleJamaah();
                    const option = departureSelect?.selectedOptions[0];
                    const useDeparture = mode === 'departure' && option?.value;
                    return {
                        '{nama}': person?.name || 'Nama jamaah',
                        '{paket}': useDeparture ? option.dataset.packageName : (person?.paket ?? 'Paket Umroh'),
                        '{tanggal_berangkat}': useDeparture ? dashDate(option.dataset.departureDate) : (person?.berangkat ?? '-'),
                        '{tanggal_manasik}': useDeparture ? (dashDate(option.dataset.manasikDate) || 'belum ditentukan') : (person?.manasik ?? 'belum ditentukan'),
                    };
                };
                const fill = (text) => Object.entries(sample()).reduce((out, [key, value]) => out.split(key).join(value), text);

                const updateCounts = () => {
                    [title, body].forEach((field) => {
                        const counter = form.querySelector(`[data-count-for="${field.name}"]`);
                        if (counter) counter.textContent = `${field.value.length}/${field.maxLength}`;
                    });
                };
                const updatePreview = () => {
                    const who = $('[data-preview-who]');
                    if (who) who.textContent = `SAFAR UMROH · CONTOH UNTUK ${(sampleJamaah()?.name || 'JAMAAH').toUpperCase()}`;
                    const warn = $('[data-autofill-warn]');
                    if (warn) {
                        const mode = audienceRadios.find((r) => r.checked)?.value;
                        const uses = /\{(paket|tanggal_berangkat|tanggal_manasik)\}/.test(title.value + body.value);
                        let missing = 0;
                        if (mode === 'selected') missing = checkboxes().filter((c) => c.checked && jamaahData.find((j) => String(j.id) === c.value)?.paket === '-').length;
                        if (mode === 'all' && !onlyApproved?.checked) missing = jamaahData.filter((j) => j.reachable && j.paket === '-').length;
                        warn.hidden = !(uses && missing > 0);
                        warn.textContent = `${missing} jamaah belum punya pendaftaran yang disetujui, jadi paket dan tanggal mereka akan tampil "-".`;
                    }
                    $('[data-preview-title]').textContent = fill(title.value) || 'Pratinjau judul';
                    $('[data-preview-body]').textContent = fill(body.value) || 'Isi notifikasi akan tampil di sini.';
                    updateCounts();
                };
                // Teks template disimpan sebagai sumber (dengan {placeholder}); bagian yang pasti
                // (nama jamaah terpilih, paket & tanggal jadwal) langsung diisi di kolom.
                let source = null;
                const resolveKnown = (text) => {
                    const mode = audienceRadios.find((r) => r.checked)?.value;
                    const option = departureSelect?.selectedOptions[0];
                    const picked = checkboxes().filter((c) => c.checked);
                    const map = {};
                    if (mode === 'selected' && picked.length === 1) {
                        const person = jamaahData.find((j) => String(j.id) === picked[0].value);
                        if (person) {
                            map['{nama}'] = person.name;
                            if (person.paket !== '-') {
                                map['{paket}'] = person.paket;
                                map['{tanggal_berangkat}'] = person.berangkat;
                                map['{tanggal_manasik}'] = person.manasik;
                            }
                        }
                    } else if (mode === 'departure' && option?.value) {
                        map['{paket}'] = option.dataset.packageName;
                        map['{tanggal_berangkat}'] = dashDate(option.dataset.departureDate);
                        map['{tanggal_manasik}'] = dashDate(option.dataset.manasikDate) || 'belum ditentukan';
                    }
                    return Object.entries(map).reduce((out, [key, value]) => out.split(key).join(value), text);
                };
                function applyTemplateText() {
                    if (!source) return;
                    title.value = resolveKnown(source.title).slice(0, title.maxLength);
                    body.value = resolveKnown(source.body).slice(0, body.maxLength);
                    updatePreview();
                }
                title.addEventListener('input', () => { source = null; updatePreview(); });
                body.addEventListener('input', () => { source = null; updatePreview(); });

                const syncUrlPreset = () => {
                    const known = [...urlPreset.options].map((o) => o.value).filter((v) => v && v !== 'custom');
                    if (!url.value) { urlPreset.value = ''; url.hidden = true; }
                    else if (known.includes(url.value)) { urlPreset.value = url.value; url.hidden = true; }
                    else { urlPreset.value = 'custom'; url.hidden = false; }
                };
                urlPreset.addEventListener('change', () => {
                    if (urlPreset.value === 'custom') { url.hidden = false; url.focus(); return; }
                    url.value = urlPreset.value;
                    url.hidden = true;
                });

                const setAudience = (value) => {
                    const radio = audienceRadios.find((r) => r.value === value);
                    if (radio && !radio.checked) { radio.checked = true; radio.dispatchEvent(new Event('change', { bubbles: true })); }
                };

                form.querySelectorAll('[data-template]').forEach((chip) => {
                    chip.addEventListener('click', () => {
                        const tpl = templates[chip.dataset.template];
                        if (!tpl) return;
                        source = { title: tpl.title, body: tpl.body };
                        if (tpl.personal && onlyApproved && audienceRadios.find((r) => r.checked)?.value === 'all' && !onlyApproved.checked) {
                            onlyApproved.checked = true;
                            refreshSummary();
                            window.safarToast?.('success', 'Penerima disesuaikan', 'Template ini memakai data paket, jadi hanya jamaah yang pendaftarannya disetujui yang dipilih.');
                        }
                        url.value = tpl.url || '';
                        syncUrlPreset();
                        if (tpl.event) {
                            const current = audienceRadios.find((r) => r.checked)?.value;
                            if (current === 'departure') { eventType.value = tpl.event; refreshEventOptions(); }
                        }
                        form.querySelectorAll('[data-template]').forEach((c) => c.classList.toggle('is-active', c === chip));
                        applyTemplateText();
                        body.focus();
                    });
                });

                form.querySelectorAll('[data-insert]').forEach((chip) => {
                    chip.addEventListener('click', () => {
                        const start = body.selectionStart ?? body.value.length;
                        const end = body.selectionEnd ?? body.value.length;
                        const text = chip.dataset.insert;
                        if (body.value.length - (end - start) + text.length > body.maxLength) return;
                        body.setRangeText(text, start, end, 'end');
                        source = null;
                        body.focus();
                        updatePreview();
                    });
                });

                // Pengumuman sebelumnya
                $('[data-notification-template]')?.addEventListener('change', (event) => {
                    const option = event.currentTarget.selectedOptions[0];
                    if (!option?.value) return;
                    source = { title: option.dataset.title || '', body: option.dataset.body || '' };
                    url.value = option.dataset.url || '';
                    syncUrlPreset();
                    applyTemplateText();
                });

                // Penerima
                const refreshSummary = () => {
                    const mode = audienceRadios.find((r) => r.checked)?.value;
                    const count = checkboxes().filter((c) => c.checked).length;
                    if (jamaahCount) jamaahCount.textContent = count;
                    if (!summary) return;
                    if (mode === 'selected') summary.textContent = count ? `Akan dikirim ke ${count} jamaah terpilih.` : 'Belum ada jamaah dipilih.';
                    else if (mode === 'departure') summary.textContent = 'Akan dikirim ke pendaftar disetujui pada jadwal terpilih.';
                    else if (onlyApproved?.checked) summary.textContent = `Akan dikirim ke ${jamaahData.filter((j) => j.reachable && j.paket !== '-').length} jamaah yang pendaftarannya disetujui.`;
                    else summary.textContent = 'Akan dikirim ke semua jamaah yang bisa dijangkau.';
                };

                const scheduleLabel = $('[data-schedule-label]');
                const manasikEmpty = $('[data-manasik-empty]');
                function refreshEventOptions() {
                    if (!eventType || !departureSelect) return;
                    const manasik = eventType.value === 'manasik';
                    let available = 0;
                    [...departureSelect.options].filter((o) => o.value).forEach((option) => {
                        const date = manasik ? option.dataset.manasikDate : option.dataset.departureDate;
                        option.hidden = !date;
                        option.disabled = !date;
                        if (date) available++;
                        option.textContent = `${option.dataset.packageName} · ${manasik ? 'Manasik ' : 'Berangkat '}${date || 'belum diatur'}`;
                    });
                    if (scheduleLabel) scheduleLabel.textContent = manasik ? 'Jadwal manasik' : 'Jadwal keberangkatan';
                    if (manasikEmpty) manasikEmpty.hidden = !manasik || available > 0;
                    if (departureSelect.selectedOptions[0]?.disabled) departureSelect.value = '';
                    updatePreview();
                }
                eventType?.addEventListener('change', refreshEventOptions);
                departureSelect?.addEventListener('change', () => { applyTemplateText(); updatePreview(); });

                const applyAudience = () => {
                    const mode = audienceRadios.find((r) => r.checked)?.value;
                    form.querySelectorAll('.audience-card').forEach((card) => card.classList.toggle('is-selected', card.querySelector('input').checked));
                    form.querySelector('[data-group="all"]').hidden = mode !== 'all';
                    form.querySelector('[data-group="departure"]').hidden = mode !== 'departure';
                    form.querySelector('[data-group="selected"]').hidden = mode !== 'selected';
                    if (departureSelect) departureSelect.required = mode === 'departure';
                    refreshSummary();
                    applyTemplateText();
                    updatePreview();
                };
                audienceRadios.forEach((r) => r.addEventListener('change', applyAudience));
                onlyApproved?.addEventListener('change', () => { refreshSummary(); updatePreview(); });

                const search = $('[data-jamaah-search]');
                search?.addEventListener('input', () => {
                    const term = search.value.trim().toLowerCase();
                    let shown = 0;
                    form.querySelectorAll('[data-jamaah-list] li[data-search]').forEach((li) => {
                        const match = !term || li.dataset.search.includes(term);
                        li.hidden = !match;
                        if (match) shown++;
                    });
                    const none = $('[data-jamaah-nomatch]');
                    if (none) none.hidden = shown > 0;
                });
                const setAll = (checked) => {
                    checkboxes().forEach((c) => { if (!c.disabled && !c.closest('li').hidden) c.checked = checked; });
                    refreshSummary(); applyTemplateText(); updatePreview();
                };
                $('[data-jamaah-all]')?.addEventListener('click', () => setAll(true));
                $('[data-jamaah-none]')?.addEventListener('click', () => { checkboxes().forEach((c) => { c.checked = false; }); refreshSummary(); applyTemplateText(); updatePreview(); });
                form.addEventListener('change', (event) => { if (event.target.name === 'user_ids[]') { refreshSummary(); applyTemplateText(); updatePreview(); } });

                form.addEventListener('submit', (event) => {
                    const mode = audienceRadios.find((r) => r.checked)?.value;
                    if (mode === 'selected' && !checkboxes().some((c) => c.checked)) {
                        event.preventDefault();
                        event.stopPropagation();
                        window.safarToast?.('error', 'Belum ada penerima', 'Pilih minimal satu jamaah.');
                    }
                }, true);

                syncUrlPreset();
                refreshEventOptions();
                applyAudience();
                updatePreview();
            }

            @if ($errors->any())
                @if (
                    $errors->has('daily_start_day') ||
                        $errors->has('daily_end_day') ||
                        $errors->has('daily_time') ||
                        $errors->has('frequent_start_day') ||
                        $errors->has('frequent_end_day') ||
                        $errors->has('frequent_times') ||
                        $errors->has('test_interval_minutes'))
                    document.getElementById('notification-settings-dialog')?.showModal();
                @else
                    document.getElementById('notification-compose-dialog')?.showModal();
                @endif
            @endif
        })();
    </script>
</x-app-layout>
