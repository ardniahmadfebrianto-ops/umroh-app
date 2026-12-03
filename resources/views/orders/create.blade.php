<x-app-layout>
    <x-slot name="header"><div class="page-heading"><span>PENDAFTARAN JAMAAH</span><h1>Pesan Paket Umroh</h1><p>Lengkapi data untuk mengajukan pendaftaran.</p></div></x-slot>
    <div class="dashboard-page max-w-3xl mx-auto">
        <section class="admin-panel">
            <div class="admin-panel-heading"><div><h2>{{ $package->name }}</h2><p>Rp {{ number_format($package->price, 0, ',', '.') }} per jamaah</p></div></div>
            <div class="admin-panel-body">
                <form method="POST" action="{{ route('orders.store', $package) }}" enctype="multipart/form-data" class="package-form">
                    @csrf
                    <div class="package-form-field package-form-full"><x-input-label for="departure_id" value="Pilih keberangkatan" /><select id="departure_id" name="departure_id" class="package-form-input" required>@foreach($package->departures as $departure)<option value="{{ $departure->id }}" @selected(old('departure_id') == $departure->id)>{{ $departure->departure_date->format('d M Y') }} — sisa kuota {{ $departure->quota }}</option>@endforeach</select><x-input-error :messages="$errors->get('departure_id')" /></div>
                    <div class="package-form-field package-form-full"><x-input-label for="traveler_count" value="Jumlah jamaah" /><x-text-input id="traveler_count" name="traveler_count" type="number" min="1" max="20" class="package-form-input" :value="old('traveler_count', 1)" required /><x-input-error :messages="$errors->get('traveler_count')" /></div>
                    @foreach($requirements as $requirement)
                        <div class="package-form-field package-form-full"><x-input-label for="requirement_{{ $requirement->id }}" :value="$requirement->label . ($requirement->is_required ? ' *' : '')" />
                            <input id="requirement_{{ $requirement->id }}" name="requirements[{{ $requirement->id }}]" type="{{ $requirement->type }}" @if($requirement->type === 'file') accept=".pdf,.jpg,.jpeg,.png" @endif @required($requirement->is_required) class="package-form-input" value="{{ $requirement->type !== 'file' ? old('requirements.'.$requirement->id) : '' }}">
                            <x-input-error :messages="$errors->get('requirements.'.$requirement->id)" />
                        </div>
                    @endforeach
                    <p class="package-form-full">Dengan mengirim formulir ini, pendaftaran Anda berstatus menunggu konfirmasi.</p>
                    <button class="package-submit" type="submit">Kirim pendaftaran</button>
                </form>
            </div>
        </section>
    </div>
</x-app-layout>
