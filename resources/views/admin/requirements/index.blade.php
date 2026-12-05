<x-app-layout>
    <x-slot name="header"><div class="page-heading"><span>AREA PENGELOLA</span><h1>Persyaratan Pendaftaran</h1><p>Atur informasi persyaratan yang dapat dilihat jamaah.</p></div></x-slot>

    @php
        $openDialog = $errors->any() ? old('_dialog') : null;
    @endphp

    <div class="admin-packages-page package-management-page">

        <section class="admin-panel">
            <div class="admin-panel-heading">
                <div><h2>Daftar persyaratan</h2><p>{{ $requirements->count() }} persyaratan · yang aktif tampil untuk jamaah</p></div>
                <button type="button" class="package-add-trigger" data-dialog-open="requirement-dialog-new">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    Tambah
                </button>
            </div>
            <div class="package-table-wrap">
                <table class="package-table requirement-table">
                    <thead><tr><th>Urutan</th><th>Nama</th><th>Status</th><th class="package-align-right">Aksi</th></tr></thead>
                    <tbody>
                        @forelse($requirements as $requirement)
                            <tr>
                                <td>{{ $requirement->sort_order }}</td>
                                <td>{{ $requirement->label }} @if($requirement->is_required)<span class="requirement-tag">Wajib</span>@endif</td>
                                <td><span class="registration-status {{ $requirement->is_active ? 'registration-status-approved' : 'registration-status-pending' }}">{{ $requirement->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td class="package-actions">
                                    <button type="button" class="package-action package-action-edit" data-dialog-open="requirement-dialog-{{ $requirement->id }}">Edit</button>
                                    <form method="POST" action="{{ route('admin.requirements.destroy', $requirement) }}" data-confirm="Persyaratan ini akan dihapus dari form pendaftaran." data-confirm-title="Hapus persyaratan?">@csrf @method('DELETE')<button class="package-action package-action-delete">Hapus</button></form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><div class="package-empty-state">Belum ada persyaratan.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        @foreach(array_merge([null], $requirements->all()) as $requirement)
            @php
                $dialogKey = $requirement ? (string) $requirement->id : 'new';
                $isNew = $requirement === null;
                $isOld = $openDialog === $dialogKey;
            @endphp
            <dialog class="notification-dialog requirement-dialog" id="requirement-dialog-{{ $dialogKey }}" aria-labelledby="requirement-title-{{ $dialogKey }}" {{ $isOld ? "data-open-on-load" : "" }}>
                <section class="admin-panel">
                    <div class="admin-panel-heading">
                        <div><h2 id="requirement-title-{{ $dialogKey }}">{{ $isNew ? 'Tambah persyaratan' : 'Edit persyaratan' }}</h2><p>{{ $isNew ? 'Persyaratan aktif akan ditampilkan kepada jamaah.' : $requirement->label }}</p></div>
                        <button class="notification-dialog-close" type="button" data-dialog-close aria-label="Tutup">&times;</button>
                    </div>
                    <div class="admin-panel-body">
                        <form method="POST" action="{{ $isNew ? route('admin.requirements.store') : route('admin.requirements.update', $requirement) }}" class="package-form">
                            @csrf
                            @if(! $isNew)
                                @method("PUT")
                            @endif
                            <input type="hidden" name="_dialog" value="{{ $dialogKey }}">
                            <div class="package-form-field package-form-full">
                                <x-input-label for="label-{{ $dialogKey }}" value="Nama persyaratan" />
                                <x-text-input id="label-{{ $dialogKey }}" name="label" class="package-form-input" :value="$isOld ? old('label') : ($requirement?->label)" placeholder="Contoh: Nomor paspor" required />
                                <x-input-error :messages="$isOld ? $errors->get('label') : []" />
                            </div>
                            <div class="package-form-field">
                                <x-input-label for="sort-{{ $dialogKey }}" value="Urutan" />
                                <x-text-input id="sort-{{ $dialogKey }}" name="sort_order" type="number" min="0" class="package-form-input" :value="$isOld ? old('sort_order') : ($requirement?->sort_order ?? 0)" required />
                                <x-input-error :messages="$isOld ? $errors->get('sort_order') : []" />
                            </div>
                            <div class="requirement-toggles">
                                <label><input type="checkbox" name="is_required" value="1" @checked($isOld ? old('is_required') : ($requirement?->is_required ?? true))> Wajib diisi</label>
                                <label><input type="checkbox" name="is_active" value="1" @checked($isOld ? old('is_active') : ($requirement?->is_active ?? true))> Aktif</label>
                            </div>
                            <div class="package-edit-actions">
                                <button type="button" class="package-cancel" data-dialog-close>Batal</button>
                                <button class="package-submit" type="submit">{{ $isNew ? 'Tambah persyaratan' : 'Simpan perubahan' }}</button>
                            </div>
                        </form>
                    </div>
                </section>
            </dialog>
        @endforeach
    </div>

    <script>
        (() => {
            document.querySelectorAll('[data-dialog-open]').forEach((button) => {
                button.addEventListener('click', () => document.getElementById(button.dataset.dialogOpen)?.showModal());
            });
            document.querySelectorAll('[data-dialog-close]').forEach((button) => {
                button.addEventListener('click', () => button.closest('dialog')?.close());
            });
            document.querySelectorAll('.requirement-dialog').forEach((dialog) => {
                dialog.addEventListener('click', (event) => { if (event.target === dialog) dialog.close(); });
                if (dialog.hasAttribute('data-open-on-load')) dialog.showModal();
            });
        })();
    </script>
</x-app-layout>
