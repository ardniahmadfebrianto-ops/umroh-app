@php
    /** @var \Illuminate\Support\Collection $packages */
    /** @var \Illuminate\Support\Collection $requirements */
    $isAdmin = auth()->user()->role === 'admin';
@endphp

<div class="package-grid">
    @forelse ($packages as $package)
        @php
            $nextPackageDeparture = $package->departures->first();
            $packageQuota = $package->departures->sum('quota');
            $hasSeats = $package->departures->where('quota', '>', 0)->isNotEmpty();
            $tag = $isAdmin ? 'article' : 'button';
        @endphp
        <{{ $tag }} class="package-card package-card-pick" @unless($isAdmin) type="button" data-modal-open="order-modal-{{ $package->id }}" @endunless>
            <span class="package-card-top">
                <span class="package-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3 20 7.5v9L12 21l-8-4.5v-9L12 3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12.1V21" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg></span>
                <span class="package-card-label">Paket perjalanan</span>
            </span>
            <span class="package-card-body">
                <h3>{{ $package->name }}</h3>
                <span class="package-card-price">Rp {{ number_format($package->price, 0, ',', '.') }} <small>/ jamaah</small></span>
                <span class="package-card-meta">
                    <span><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.6"/><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>{{ $package->duration_days ? $package->duration_days . ' hari' : 'Durasi belum diatur' }}</span>
                    <span><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M16 3v4M8 3v4M3 10h18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>{{ $nextPackageDeparture ? $nextPackageDeparture->departure_date->format('d M Y') : 'Jadwal menyusul' }}</span>
                    <span><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3.5" stroke="currentColor" stroke-width="1.6"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0m1-15a3.5 3.5 0 0 1 0 6.8m1 2.2a6.5 6.5 0 0 1 4 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>{{ $packageQuota > 0 ? 'Kuota ' . number_format($packageQuota, 0, ',', '.') : 'Kuota belum tersedia' }}</span>
                </span>
            </span>
            @unless ($isAdmin)
                <span class="package-card-cta">{{ $hasSeats ? 'Daftar paket ini' : 'Lihat detail paket' }}<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            @endunless
        </{{ $tag }}>
    @empty
        <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m12 3 8.5 4.5v9L12 21l-8.5-4.5v-9L12 3Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M12 8v5m0 3h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            <strong>Belum ada paket tersedia</strong>
            <p>{{ $isAdmin ? 'Tambahkan paket agar jamaah dapat melihat pilihan perjalanan.' : 'Silakan periksa kembali nanti untuk melihat paket baru.' }}</p>
        </div>
    @endforelse
</div>

@unless ($isAdmin)
    @foreach ($packages as $package)
        @php
            $openDepartures = $package->departures->where('quota', '>', 0);
            $reopen = $errors->any() && old('_dialog') === 'order-'.$package->id;
        @endphp
        <dialog class="package-modal" data-modal id="order-modal-{{ $package->id }}" aria-labelledby="order-modal-title-{{ $package->id }}" @if ($reopen) data-open-on-load @endif>
            <section class="admin-panel package-modal-panel">
                <div class="admin-panel-heading">
                    <div>
                        <h2 id="order-modal-title-{{ $package->id }}">{{ $package->name }}</h2>
                        <p>Rp {{ number_format($package->price, 0, ',', '.') }} per jamaah{{ $package->duration_days ? ' · '.$package->duration_days.' hari' : '' }}</p>
                    </div>
                    <button class="package-modal-close" type="button" data-modal-close aria-label="Tutup modal">&times;</button>
                </div>
                <div class="admin-panel-body">
                    <div class="order-summary">
                        <div><small>Harga</small><strong>Rp {{ number_format($package->price, 0, ',', '.') }}</strong><em>per jamaah</em></div>
                        <div><small>Durasi</small><strong>{{ $package->duration_days ? $package->duration_days.' hari' : '-' }}</strong><em>perjalanan</em></div>
                        <div><small>Berangkat terdekat</small><strong>{{ $package->departures->first()?->departure_date->format('d M Y') ?? 'Menyusul' }}</strong><em>{{ $package->departures->sum('quota') }} kuota tersisa</em></div>
                    </div>

                    <div class="order-info">
                        <section>
                            <h3>Fasilitas</h3>
                            <p>{{ $package->description ?: 'Rincian fasilitas belum ditambahkan.' }}</p>
                        </section>
                        <section>
                            <h3>Persyaratan</h3>
                            @if ($requirements->isNotEmpty())
                                <ul>
                                    @foreach ($requirements as $requirement)
                                        <li>{{ $requirement->label }} <span class="{{ $requirement->is_required ? 'is-required' : '' }}">{{ $requirement->is_required ? 'wajib' : 'opsional' }}</span></li>
                                    @endforeach
                                </ul>
                            @else
                                <p>Belum ada persyaratan.</p>
                            @endif
                        </section>
                    </div>

                    @if ($openDepartures->isEmpty())
                        <p class="package-form-full">Kuota semua keberangkatan paket ini sedang penuh atau jadwal belum tersedia. Silakan cek kembali nanti.</p>
                        <div class="package-edit-actions"><button type="button" class="package-cancel" data-modal-close>Tutup</button></div>
                    @else
                        <form method="POST" action="{{ route('orders.store', $package) }}" enctype="multipart/form-data" class="package-form order-form">
                            @csrf
                            <input type="hidden" name="_dialog" value="order-{{ $package->id }}">
                            <div class="order-form-title package-form-full"><span>1</span><strong>Data pendaftaran</strong></div>
                            <div class="package-form-field package-form-full">
                                <x-input-label for="order-departure-{{ $package->id }}" value="Pilih keberangkatan" />
                                <select id="order-departure-{{ $package->id }}" name="departure_id" class="package-form-input" required>
                                    @foreach ($openDepartures as $departure)
                                        <option value="{{ $departure->id }}" @selected($reopen && old('departure_id') == $departure->id)>{{ $departure->departure_date->format('d M Y') }} — sisa kuota {{ $departure->quota }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$reopen ? $errors->get('departure_id') : []" class="package-form-error" />
                            </div>
                            <div class="package-form-field">
                                <x-input-label for="order-count-{{ $package->id }}" value="Jumlah jamaah" />
                                <x-text-input id="order-count-{{ $package->id }}" name="traveler_count" type="number" min="1" max="20" class="package-form-input" :value="$reopen ? old('traveler_count') : 1" required />
                                <x-input-error :messages="$reopen ? $errors->get('traveler_count') : []" class="package-form-error" />
                            </div>
                            <div class="package-form-field">
                                <x-input-label for="order-phone-{{ $package->id }}" value="Nomor WhatsApp *" />
                                <x-text-input id="order-phone-{{ $package->id }}" name="phone" type="tel" inputmode="tel" class="package-form-input" placeholder="08123456789" :value="$reopen ? old('phone') : auth()->user()->phone" required />
                                <small>Pengingat jadwal manasik dikirim ke nomor ini dan tersimpan ke profil Anda.</small>
                                <x-input-error :messages="$reopen ? $errors->get('phone') : []" class="package-form-error" />
                            </div>
                            @if ($requirements->isNotEmpty())
                                <div class="order-form-title package-form-full"><span>2</span><strong>Dokumen &amp; data persyaratan</strong></div>
                            @endif
                            @foreach ($requirements as $requirement)
                                <div class="package-form-field package-form-full">
                                    <x-input-label for="order-req-{{ $package->id }}-{{ $requirement->id }}" :value="$requirement->label . ($requirement->is_required ? ' *' : '')" />
                                    <input id="order-req-{{ $package->id }}-{{ $requirement->id }}" name="requirements[{{ $requirement->id }}]" type="{{ $requirement->type }}" @if ($requirement->type === 'file') accept=".pdf,.jpg,.jpeg,.png" @endif @required($requirement->is_required) class="package-form-input" @if ($requirement->type !== 'file') value="{{ $reopen ? old('requirements.'.$requirement->id) : '' }}" @endif>
                                    <x-input-error :messages="$reopen ? $errors->get('requirements.'.$requirement->id) : []" class="package-form-error" />
                                </div>
                            @endforeach
                            <div class="order-form-footer package-form-full">
                                <p>Setelah dikirim, pendaftaran Anda berstatus menunggu konfirmasi admin.</p>
                                <div class="package-edit-actions">
                                <button type="button" class="package-cancel" data-modal-close>Batal</button>
                                <button class="package-submit" type="submit">Kirim pendaftaran</button>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </section>
        </dialog>
    @endforeach
@endunless
