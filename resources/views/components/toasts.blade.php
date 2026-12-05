@php
    $toasts = [];
    $profileMessages = [
        'profile-updated' => 'Informasi profil berhasil diperbarui.',
        'password-updated' => 'Kata sandi berhasil diperbarui.',
    ];

    if ($status = session('status')) {
        $status = $profileMessages[$status] ?? $status;
        $lower = mb_strtolower($status);

        $type = match (true) {
            str_contains($lower, 'dihapus') => 'delete',
            str_contains($lower, 'diperbarui'), str_contains($lower, 'disimpan') => 'edit',
            str_contains($lower, 'sudah diproses'), str_contains($lower, 'ditujukan ke akun lain') => 'warning',
            default => 'success',
        };

        $toasts[] = ['type' => $type, 'title' => match ($type) {
            'delete' => 'Berhasil dihapus',
            'edit' => 'Perubahan tersimpan',
            'warning' => 'Perlu perhatian',
            default => 'Berhasil',
        }, 'message' => $status];
    }

    if ($error = session('error')) {
        $toasts[] = ['type' => 'error', 'title' => 'Gagal', 'message' => $error];
    }

    if ($errors->any() && ! session('error')) {
        $toasts[] = ['type' => 'error', 'title' => 'Gagal menyimpan', 'message' => $errors->first().($errors->count() > 1 ? ' (+'.($errors->count() - 1).' kesalahan lain)' : '')];
    }
@endphp

<div class="toast-stack" data-toast-stack aria-live="polite" aria-atomic="false">
    @foreach ($toasts as $toast)
        <div class="toast is-{{ $toast['type'] }}" role="{{ $toast['type'] === 'error' ? 'alert' : 'status' }}" data-toast>
            <span class="toast-icon" aria-hidden="true"></span>
            <span class="toast-copy"><strong>{{ $toast['title'] }}</strong><span>{{ $toast['message'] }}</span></span>
            <button type="button" class="toast-close" data-toast-close aria-label="Tutup">&times;</button>
        </div>
    @endforeach
</div>
