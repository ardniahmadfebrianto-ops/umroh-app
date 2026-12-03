<x-app-layout>
    <x-slot name="header"><div class="page-heading"><span>AREA PENGELOLA</span><h1>Edit Persyaratan</h1><p>Perbarui informasi persyaratan yang ditampilkan kepada jamaah.</p></div></x-slot>
    <div class="dashboard-page max-w-3xl mx-auto"><section class="admin-panel"><div class="admin-panel-body">
        <form method="POST" action="{{ route('admin.requirements.update', $requirement) }}" class="package-form">@csrf @method('PUT')
            <div class="package-form-field package-form-full"><x-input-label for="label" value="Nama persyaratan" /><x-text-input id="label" name="label" class="package-form-input" :value="old('label', $requirement->label)" required /><x-input-error :messages="$errors->get('label')" /></div>
            <div class="package-form-field"><x-input-label for="sort_order" value="Urutan" /><x-text-input id="sort_order" name="sort_order" type="number" min="0" class="package-form-input" :value="old('sort_order', $requirement->sort_order)" required /></div>
            <label><input type="checkbox" name="is_required" value="1" @checked(old('is_required', $requirement->is_required))> Persyaratan wajib</label><label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $requirement->is_active))> Aktif</label>
            <button class="package-submit" type="submit">Simpan perubahan</button><a href="{{ route('admin.requirements.index') }}">Kembali</a>
        </form>
    </div></section></div>
</x-app-layout>
