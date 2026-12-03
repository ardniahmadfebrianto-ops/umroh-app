<x-app-layout>
    <x-slot name="header"><div class="page-heading"><span>PUSAT INFORMASI</span><h1>Notifikasi Jamaah</h1><p>Sampaikan pengumuman langsung ke perangkat jamaah yang mengaktifkan notifikasi.</p></div></x-slot>

    <div class="notification-admin-page">
        @if(session('status'))<div class="package-status" role="status">{{ session('status') }}</div>@endif

        <section class="notification-hero">
            <div class="notification-hero-copy">
                <span class="notification-eyebrow">SAFAR UMROH / PUSAT KOMUNIKASI</span>
                <h2>Informasi penting, sampai tepat waktu.</h2>
                <p>Kirim pengumuman dan pantau konfirmasi kehadiran jamaah dari satu tempat.</p>
            </div>
            <div class="notification-stats" aria-label="Jumlah pelanggan notifikasi">
                <div><strong>{{ number_format($subscriberCount, 0, ',', '.') }}</strong><span>jamaah berlangganan</span></div>
                <div><strong>{{ number_format($deviceCount, 0, ',', '.') }}</strong><span>perangkat terhubung</span></div>
            </div>
            <div class="notification-hero-actions">
                <button class="package-submit" type="button" data-dialog-open="notification-compose-dialog">+ Buat pengumuman</button>
                <button class="notification-settings-trigger" type="button" data-dialog-open="notification-settings-dialog">Atur pengingat otomatis</button>
            </div>
        </section>

        <section class="notification-response-stats notification-overall-stats" aria-label="Total jawaban dari seluruh notifikasi">
            <a class="notification-total-card total-yes" href="{{ route('admin.notifications.responses', 'attending') }}"><span class="notification-total-icon" aria-hidden="true">✓</span><span class="notification-total-label">BISA HADIR</span><strong>{{ number_format($attendanceTotals['attending'], 0, ',', '.') }}</strong><small>Lihat daftar jamaah</small></a>
            <a class="notification-total-card total-no" href="{{ route('admin.notifications.responses', 'not_attending') }}"><span class="notification-total-icon" aria-hidden="true">×</span><span class="notification-total-label">TIDAK BISA</span><strong>{{ number_format($attendanceTotals['not_attending'], 0, ',', '.') }}</strong><small>Lihat daftar jamaah</small></a>
            <a class="notification-total-card total-pending" href="{{ route('admin.notifications.responses', 'unanswered') }}"><span class="notification-total-icon" aria-hidden="true">…</span><span class="notification-total-label">BELUM MENJAWAB</span><strong>{{ number_format($attendanceTotals['unanswered'], 0, ',', '.') }}</strong><small>Lihat daftar jamaah</small></a>
        </section>
        <p class="notification-total-note">Akumulasi seluruh pengumuman; satu jamaah dapat terhitung pada beberapa pengumuman.</p>

        <dialog class="notification-dialog" id="notification-settings-dialog" aria-labelledby="notification-settings-title">
        <section class="admin-panel notification-settings-panel">
            <div class="admin-panel-heading"><div><h2 id="notification-settings-title">Ketentuan pengingat otomatis</h2><p>Ubah rentang hari dan jam kirim. Zona waktu yang digunakan adalah WIB.</p></div><span class="notification-live-badge"><i></i> OTOMATIS</span><button class="notification-dialog-close" type="button" data-dialog-close aria-label="Tutup">&times;</button></div>
            <div class="admin-panel-body">
                <form method="POST" action="{{ route('admin.notifications.reminder-settings.update') }}" class="notification-settings-form">
                    @csrf @method('PUT')
                    <fieldset class="notification-rule-card">
                        <legend>Pengingat harian</legend>
                        <p>Kirim satu kali sehari dalam rentang ini.</p>
                        <div class="notification-rule-days">
                            <div class="package-form-field"><label for="daily_start_day">Mulai pada H-</label><input id="daily_start_day" name="daily_start_day" type="number" min="1" max="60" class="package-form-input" value="{{ old('daily_start_day', $reminderSettings->daily_start_day) }}" required><x-input-error :messages="$errors->get('daily_start_day')" /></div>
                            <div class="package-form-field"><label for="daily_end_day">Berakhir pada H-</label><input id="daily_end_day" name="daily_end_day" type="number" min="1" max="60" class="package-form-input" value="{{ old('daily_end_day', $reminderSettings->daily_end_day) }}" required><x-input-error :messages="$errors->get('daily_end_day')" /></div>
                        </div>
                        <div class="package-form-field"><label for="daily_time">Jam kirim</label><input id="daily_time" name="daily_time" type="time" class="package-form-input" value="{{ old('daily_time', $reminderSettings->daily_time) }}" required><x-input-error :messages="$errors->get('daily_time')" /></div>
                    </fieldset>
                    <fieldset class="notification-rule-card">
                        <legend>Pengingat lebih sering</legend>
                        <p>Kirim pada beberapa jam dalam rentang ini (maksimal empat kali sehari).</p>
                        <div class="notification-rule-days">
                            <div class="package-form-field"><label for="frequent_start_day">Mulai pada H-</label><input id="frequent_start_day" name="frequent_start_day" type="number" min="1" max="60" class="package-form-input" value="{{ old('frequent_start_day', $reminderSettings->frequent_start_day) }}" required><x-input-error :messages="$errors->get('frequent_start_day')" /></div>
                            <div class="package-form-field"><label for="frequent_end_day">Berakhir pada H-</label><input id="frequent_end_day" name="frequent_end_day" type="number" min="1" max="60" class="package-form-input" value="{{ old('frequent_end_day', $reminderSettings->frequent_end_day) }}" required><x-input-error :messages="$errors->get('frequent_end_day')" /></div>
                        </div>
                        <div class="package-form-field"><label for="frequent_times">Jam kirim (pisahkan dengan koma)</label><input id="frequent_times" name="frequent_times" class="package-form-input" value="{{ old('frequent_times', implode(',', $reminderSettings->frequent_times)) }}" placeholder="09:00,17:00" required><small>Format 24 jam, contoh 09:00,17:00.</small><x-input-error :messages="$errors->get('frequent_times')" /></div>
                    </fieldset>
                    <fieldset class="notification-rule-card notification-test-rule-card">
                        <legend>Mode uji sementara</legend>
                        <p>Pengingat percobaan hanya dikirim ke perangkat akun admin yang menyimpan pengaturan ini. Mode berhenti otomatis setelah 30 menit.</p>
                        <div class="notification-test-controls">
                            <label class="notification-test-toggle" for="test_mode_enabled"><input id="test_mode_enabled" name="test_mode_enabled" type="checkbox" value="1" @checked(old('test_mode_enabled', $reminderSettings->test_mode_enabled))><span>Aktifkan pengingat uji</span></label>
                            <div class="package-form-field"><label for="test_interval_minutes">Kirim setiap</label><select id="test_interval_minutes" name="test_interval_minutes" class="package-form-input">@foreach([2, 3, 5, 10] as $minutes)<option value="{{ $minutes }}" @selected((int) old('test_interval_minutes', $reminderSettings->test_interval_minutes) === $minutes)>{{ $minutes }} menit</option>@endforeach</select><x-input-error :messages="$errors->get('test_interval_minutes')" /></div>
                        </div>
                    </fieldset>
                    @error('frequent_start_day')<p class="notification-settings-error">{{ $message }}</p>@enderror
                    <button class="package-submit notification-settings-submit" type="submit">Simpan ketentuan</button>
                </form>
                <section class="notification-calendar-preview" aria-labelledby="notification-calendar-title">
                    <div class="notification-calendar-heading"><span class="notification-calendar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><rect x="3.5" y="5" width="17" height="16" rx="3" stroke="currentColor" stroke-width="1.6"/><path d="M7.5 3v4M16.5 3v4M4 9h16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M8 13h2m4 0h2m-8 4h2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></span><div><h3 id="notification-calendar-title">Kalender pengingat</h3><p>Perkiraan tanggal pengiriman untuk keberangkatan terdekat.</p></div></div>
                    @forelse($reminderPreviews as $preview)
                        <article class="notification-calendar-row">
                            <div class="notification-calendar-departure"><strong>{{ $preview['package'] }}</strong><span>Berangkat {{ $preview['departure_date'] }}</span></div>
                            <div class="notification-calendar-dates"><span><small>Harian · H-{{ $reminderSettings->daily_start_day }} s.d. H-{{ $reminderSettings->daily_end_day }} · {{ $reminderSettings->daily_time }} WIB</small><strong>{{ $preview['daily_dates'] }}</strong></span><span><small>Lebih sering · H-{{ $reminderSettings->frequent_start_day }} s.d. H-{{ $reminderSettings->frequent_end_day }} · {{ implode(', ', $reminderSettings->frequent_times) }} WIB</small><strong>{{ $preview['frequent_dates'] }}</strong></span></div>
                        </article>
                        @if($preview['manasik_date'])
                            <article class="notification-calendar-row">
                                <div class="notification-calendar-departure"><strong>{{ $preview['package'] }} · Manasik</strong><span>Manasik {{ $preview['manasik_date'] }}</span></div>
                                <div class="notification-calendar-dates"><span><small>Harian · H-{{ $reminderSettings->daily_start_day }} s.d. H-{{ $reminderSettings->daily_end_day }} · {{ $reminderSettings->daily_time }} WIB</small><strong>{{ $preview['manasik_daily_dates'] }}</strong></span><span><small>Lebih sering · H-{{ $reminderSettings->frequent_start_day }} s.d. H-{{ $reminderSettings->frequent_end_day }} · {{ implode(', ', $reminderSettings->frequent_times) }} WIB</small><strong>{{ $preview['manasik_frequent_dates'] }}</strong></span></div>
                            </article>
                        @endif
                    @empty
                        <p class="notification-calendar-empty">Belum ada jadwal keberangkatan mendatang untuk ditampilkan.</p>
                    @endforelse
                </section>
            </div>
        </section>

        </dialog>

        <dialog class="notification-dialog notification-compose-dialog" id="notification-compose-dialog" aria-labelledby="notification-compose-title">
        <section class="admin-panel notification-compose-panel">
            <div class="admin-panel-heading"><div><h2 id="notification-compose-title">Buat pengumuman</h2><p>Kirim ke semua jamaah atau pilih satu jadwal keberangkatan.</p></div><span class="notification-live-badge"><i></i> WEB PUSH</span><button class="notification-dialog-close" type="button" data-dialog-close aria-label="Tutup">&times;</button></div>
            <div class="admin-panel-body">
                <form method="POST" action="{{ route('admin.notifications.send') }}" class="notification-form">
                    @csrf
                    <div class="package-form-field notification-template-field">
                        <label for="notification-template">Pilih pengumuman sebelumnya <span>(opsional)</span></label>
                        <select id="notification-template" class="package-form-input" data-notification-template>
                            <option value="">Buat pengumuman baru</option>
                            @foreach($reusableCampaigns as $previousCampaign)
                                <option value="{{ $previousCampaign->id }}" data-title="{{ $previousCampaign->title }}" data-body="{{ $previousCampaign->body }}" data-url="{{ $previousCampaign->url }}" data-audience="{{ $previousCampaign->package_departure_id ? 'departure' : 'all' }}" data-departure-id="{{ $previousCampaign->package_departure_id }}">{{ $previousCampaign->title }} · {{ $previousCampaign->created_at->format('d/m/Y') }} · {{ $previousCampaign->departure ? $previousCampaign->departure->package->name : 'Semua jamaah' }}</option>
                            @endforeach
                        </select>
                        <small>Pilih untuk mengisi judul, isi, tautan, dan sasaran dari pengumuman tersebut.</small>
                    </div>
                    <div class="package-form-field notification-audience-field"><label for="notification-audience">Kirim kepada</label><select id="notification-audience" name="audience" class="package-form-input" data-notification-audience required><option value="all" @selected(old('audience', 'all') === 'all')>Semua jamaah berlangganan</option><option value="departure" @selected(old('audience') === 'departure')>Pendaftar pada jadwal paket tertentu</option></select><small>Jika memilih jadwal, notifikasi hanya dikirim ke pendaftar yang disetujui dan sudah mengaktifkan push.</small><x-input-error :messages="$errors->get('audience')" /></div>
                    <div class="package-form-field notification-audience-field" data-event-type-field @if(old('audience', 'all') !== 'departure') hidden @endif>
                        <label for="event_type">Jenis acara</label>
                        <select id="event_type" name="event_type" class="package-form-input" data-event-type>
                            <option value="departure" @selected(old('event_type', 'departure') === 'departure')>Keberangkatan</option>
                            <option value="manasik" @selected(old('event_type') === 'manasik')>Manasik</option>
                        </select>
                        <small data-event-type-help>Pilih jadwal keberangkatan yang akan menerima pengumuman.</small>
                        <x-input-error :messages="$errors->get('event_type')" />
                    </div>
                    <div class="package-form-field notification-departure-field" data-departure-audience-field @if(old('audience', 'all') !== 'departure') hidden @endif>
                        <label for="package_departure_id" data-schedule-label>Jadwal keberangkatan</label>
                        <select id="package_departure_id" name="package_departure_id" class="package-form-input" data-departure-audience-select>
                            <option value="">Pilih paket dan tanggal</option>
                            @foreach($targetDepartures as $departure)
                                <option value="{{ $departure->id }}" data-package-name="{{ $departure->package->name }}" data-departure-date="{{ $departure->departure_date->format('d/m/Y') }}" data-manasik-date="{{ $departure->manasik_date?->format('d/m/Y') ?? '' }}" @selected((string) old('package_departure_id') === (string) $departure->id)>{{ $departure->package->name }} · Berangkat {{ $departure->departure_date->format('d/m/Y') }}{{ $departure->manasik_date ? ' · Manasik '.$departure->manasik_date->format('d/m/Y') : '' }}</option>
                            @endforeach
                        </select>
                        <small data-schedule-help>Penerima hanya jamaah terdaftar yang sudah disetujui dan mengaktifkan notifikasi.</small>
                        <small data-manasik-empty hidden>Belum ada tanggal manasik yang bisa dipilih. <a href="{{ route('admin.manasik.index') }}">Atur jadwal manasik</a> terlebih dahulu.</small>
                        <x-input-error :messages="$errors->get('package_departure_id')" />
                    </div>
                    <div class="package-form-field"><label for="title">Judul notifikasi</label><input id="title" name="title" class="package-form-input" value="{{ old('title') }}" maxlength="80" placeholder="Contoh: Jadwal keberangkatan diperbarui" required><small>Maksimal 80 karakter.</small><x-input-error :messages="$errors->get('title')" /></div>
                    <div class="package-form-field"><label for="body">Isi pesan</label><textarea id="body" name="body" class="package-form-input notification-message-input" maxlength="240" rows="4" placeholder="Tuliskan informasi yang perlu diketahui jamaah..." required>{{ old('body') }}</textarea><small>Maksimal 240 karakter.</small><x-input-error :messages="$errors->get('body')" /></div>
                    <div class="package-form-field"><label for="url">Tautan saat notifikasi dibuka <span>(opsional)</span></label><input id="url" name="url" class="package-form-input" value="{{ old('url') }}" placeholder="/jamaah/pendaftaran"><small>Gunakan path halaman di dalam aplikasi, diawali garis miring.</small><x-input-error :messages="$errors->get('url')" /></div>

                    <aside class="notification-preview" aria-label="Pratinjau notifikasi">
                        <span class="notification-preview-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <span><small>SAFAR UMROH</small><strong data-preview-title>Pratinjau judul</strong><span data-preview-body>Isi notifikasi akan tampil di sini.</span></span>
                    </aside>
                    <button class="package-submit notification-send-button" type="submit" @if($subscriberCount === 0) disabled @endif>Kirim notifikasi</button>
                    @if($subscriberCount === 0)<p class="notification-empty-note">Belum ada jamaah berlangganan. Minta jamaah login lalu mengaktifkan notifikasi terlebih dahulu.</p>@endif
                </form>
            </div>
        </section>
        </dialog>

        <section class="admin-panel notification-history-panel">
            <div class="admin-panel-heading"><div><h2>Riwayat pengumuman</h2><p>Pantau jawaban konfirmasi kehadiran jamaah.</p></div></div>
            <div class="package-table-wrap"><table class="package-table notification-history-table"><thead><tr><th>Pengumuman</th><th>Bisa hadir</th><th>Tidak bisa</th><th>Belum menjawab</th><th></th></tr></thead><tbody>
                @forelse($campaigns as $campaign)
                    <tr>
                        <td>
                            <strong>{{ $campaign->title }}</strong>
                            <small>{{ ($campaign->is_automatic ? 'Pengingat otomatis · ' : '').($campaign->departure ? $campaign->departure->package->name.' · '.$campaign->departure->departure_date->format('d/m/Y') : 'Semua jamaah') }} · {{ $campaign->created_at->format('d M Y, H:i') }}</small>
                            <span class="notification-history-body">{{ $campaign->body }}</span>
                        </td>
                        <td>{{ $campaign->attending_count }}</td>
                        <td>{{ $campaign->not_attending_count }}</td>
                        <td>{{ $campaign->responses_count - $campaign->attending_count - $campaign->not_attending_count }}</td>
                        <td class="notification-history-actions">
                            <a class="package-action package-action-edit" href="{{ route('admin.notifications.show', $campaign) }}">Lihat jawaban</a>
                        </td>
                    </tr>
                @empty<tr><td colspan="5">Belum ada notifikasi yang dikirim.</td></tr>@endforelse
            </tbody></table></div>
            @if($campaigns->hasPages())<div class="registration-pagination">{{ $campaigns->links() }}</div>@endif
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
            const reusableEventTypes = @json($reusableCampaigns->pluck('event_type', 'id'));
            document.querySelector('[data-notification-template]')?.addEventListener('change', (event) => {
                const option = event.currentTarget.selectedOptions[0];
                const form = event.currentTarget.closest('form');
                if (!form) return;

                form.elements.namedItem('title').value = option?.dataset.title || '';
                form.elements.namedItem('body').value = option?.dataset.body || '';
                form.elements.namedItem('url').value = option?.dataset.url || '';
                const audience = form.querySelector('[data-notification-audience]');
                audience.value = option?.dataset.audience || 'all';
                audience.dispatchEvent(new Event('change', { bubbles: true }));
                const templateEventType = form.querySelector('[data-event-type]');
                if (templateEventType) {
                    templateEventType.value = reusableEventTypes[option?.value] || 'departure';
                    templateEventType.dispatchEvent(new Event('change', { bubbles: true }));
                }
                const departure = form.querySelector('[data-departure-audience-select]');
                if (departure) departure.value = option?.dataset.departureId || '';
                form.elements.namedItem('title').dispatchEvent(new Event('input', { bubbles: true }));
                form.elements.namedItem('body').dispatchEvent(new Event('input', { bubbles: true }));
            });
            const eventType = document.querySelector('[data-event-type]');
            const departureSelect = document.querySelector('[data-departure-audience-select]');
            const scheduleLabel = document.querySelector('[data-schedule-label]');
            const eventTypeHelp = document.querySelector('[data-event-type-help]');
            const scheduleHelp = document.querySelector('[data-schedule-help]');
            const manasikEmpty = document.querySelector('[data-manasik-empty]');
            const refreshEventOptions = () => {
                if (!eventType || !departureSelect) return;
                const manasik = eventType.value === 'manasik';
                let availableCount = 0;
                [...departureSelect.options].forEach((option) => {
                    if (!option.value) return;
                    const manasikDate = option.dataset.manasikDate;
                    const departureDate = option.dataset.departureDate;
                    const date = manasik ? manasikDate : departureDate;
                    option.hidden = !date;
                    option.disabled = !date;
                    if (date) availableCount++;
                    option.textContent = `${option.dataset.packageName} · ${date || 'Manasik belum diatur'}`;
                });
                [...departureSelect.options].filter((option) => option.value).forEach((option) => {
                    const manasikDate = option.dataset.manasikDate;
                    const departureDate = option.dataset.departureDate;
                    option.textContent = manasik
                        ? `${option.dataset.packageName} - Manasik ${manasikDate} - Berangkat ${departureDate}`
                        : `${option.dataset.packageName} - Berangkat ${departureDate}${manasikDate ? ` - Manasik ${manasikDate}` : ''}`;
                });
                if (scheduleLabel) scheduleLabel.textContent = manasik ? 'Pilih jadwal manasik' : 'Pilih jadwal keberangkatan';
                if (eventTypeHelp) eventTypeHelp.textContent = manasik
                    ? 'Daftar di bawah hanya menampilkan jadwal yang tanggal manasiknya sudah diatur.'
                    : 'Daftar di bawah menampilkan tanggal keberangkatan yang akan menjadi sasaran pengumuman.';
                if (scheduleHelp) scheduleHelp.hidden = manasik;
                if (manasikEmpty) manasikEmpty.hidden = !manasik || availableCount > 0;
                if (departureSelect.selectedOptions[0]?.disabled) departureSelect.value = '';
            };
            eventType?.addEventListener('change', refreshEventOptions);
            document.querySelector('[data-notification-audience]')?.addEventListener('change', (event) => {
                const active = event.currentTarget.value === 'departure';
                document.querySelector('[data-event-type-field]')?.toggleAttribute('hidden', !active);
                document.querySelector('[data-departure-audience-field]')?.toggleAttribute('hidden', !active);
                refreshEventOptions();
            });
            refreshEventOptions();
            @if($errors->any())
                @if($errors->has('daily_start_day') || $errors->has('daily_end_day') || $errors->has('daily_time') || $errors->has('frequent_start_day') || $errors->has('frequent_end_day') || $errors->has('frequent_times') || $errors->has('test_interval_minutes'))
                    document.getElementById('notification-settings-dialog')?.showModal();
                @else
                    document.getElementById('notification-compose-dialog')?.showModal();
                @endif
            @endif
        })();
    </script>
</x-app-layout>
