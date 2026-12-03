<x-guest-layout>
    <x-slot name="header"><div class="page-heading"><span>KONFIRMASI JAMAAH</span><h1>Konfirmasi Kehadiran</h1><p>Pastikan jawaban Anda untuk pengumuman ini.</p></div></x-slot>
    <div class="notification-confirm-wrap">
        <section class="notification-confirm-card">
            <span class="notification-confirm-mark" aria-hidden="true">S</span>
            <span class="notification-eyebrow">SAFAR UMROH / KONFIRMASI</span>
            <h2>{{ $notification->title }}</h2>
            <p>{{ $notification->body }}</p>
            <div class="notification-confirm-choice">Anda memilih: <strong>{{ $answer === 'attending' ? 'Bisa hadir' : 'Tidak bisa hadir' }}</strong></div>
            @if($response->response)<p class="notification-previous-answer">Jawaban sebelumnya: <strong>{{ $response->response === 'attending' ? 'Bisa hadir' : 'Tidak bisa hadir' }}</strong>. Konfirmasi baru akan menggantinya.</p>@endif
            <form method="POST" action="{{ isset($token) ? route('notifications.respond-token', $token) : route('notifications.respond', $notification) }}" class="notification-confirm-form">
                @csrf
                <input type="hidden" name="jawaban" value="{{ $answer }}">
                <button class="package-submit" type="submit">Simpan konfirmasi</button>
                <a class="package-cancel" href="{{ route('dashboard') }}">Batal</a>
            </form>
        </section>
    </div>
</x-guest-layout>
