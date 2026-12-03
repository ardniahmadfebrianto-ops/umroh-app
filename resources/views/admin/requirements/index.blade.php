<x-app-layout>
    <x-slot name="header"><div class="page-heading"><span>AREA PENGELOLA</span><h1>Persyaratan Pendaftaran</h1><p>Atur informasi persyaratan yang dapat dilihat jamaah.</p></div></x-slot>
    <div class="admin-packages-page package-management-page">
        @if(session('status'))<div class="package-status">{{ session('status') }}</div>@endif
        <section class="admin-panel"><div class="admin-panel-heading"><div><h2>Tambah persyaratan</h2><p>Persyaratan aktif akan ditampilkan kepada jamaah.</p></div></div><div class="admin-panel-body">
            <form method="POST" action="{{ route('admin.requirements.store') }}" class="package-form">@csrf
                <div class="package-form-field package-form-full"><x-input-label for="label" value="Nama persyaratan" /><x-text-input id="label" name="label" class="package-form-input" :value="old('label')" placeholder="Contoh: Nomor paspor" required /><x-input-error :messages="$errors->get('label')" /></div>
                <div class="package-form-field"><x-input-label for="sort_order" value="Urutan" /><x-text-input id="sort_order" name="sort_order" type="number" min="0" class="package-form-input" :value="old('sort_order', 0)" required /></div>
                <label><input type="checkbox" name="is_required" value="1" checked> Persyaratan wajib</label><label><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
                <button class="package-submit" type="submit">Tambah persyaratan</button>
            </form>
        </div></section>
        <section class="admin-panel"><div class="admin-panel-heading"><div><h2>Daftar persyaratan</h2><p>{{ $requirements->count() }} persyaratan</p></div></div><div class="package-table-wrap"><table class="package-table"><thead><tr><th>Nama</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
            @forelse($requirements as $requirement)<tr><td>{{ $requirement->label }} @if($requirement->is_required)<small>(wajib)</small>@endif</td><td>{{ $requirement->is_active ? 'Aktif' : 'Nonaktif' }}</td><td class="package-actions"><a class="package-action package-action-edit" href="{{ route('admin.requirements.edit', $requirement) }}">Edit</a><form method="POST" action="{{ route('admin.requirements.destroy', $requirement) }}" onsubmit="return confirm('Hapus persyaratan ini?')">@csrf @method('DELETE')<button class="package-action package-action-delete">Hapus</button></form></td></tr>
            @empty<tr><td colspan="3">Belum ada persyaratan.</td></tr>@endforelse
        </tbody></table></div></section>
    </div>
</x-app-layout>
