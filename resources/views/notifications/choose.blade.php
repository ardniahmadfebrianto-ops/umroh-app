<x-guest-layout>
    <x-slot name="header"><div class="page-heading"><span>KONFIRMASI JAMAAH</span><h1>Konfirmasi Kehadiran</h1><p>Pilih jawaban untuk pengumuman berikut.</p></div></x-slot>
    <div class="notification-confirm-wrap">
        <section class="notification-confirm-card">
            <span class="notification-confirm-mark" aria-hidden="true">S</span>
            <span class="notification-eyebrow">SAFAR UMROH / KONFIRMASI</span>
            <h2>{{ $notification->title }}</h2>
            <p>{{ $notification->body }}</p>
            @if($response->response)<p class="notification-previous-answer">Jawaban sebelumnya: <strong>{{ $response->response === 'attending' ? 'Bisa hadir' : 'Tidak bisa hadir' }}</strong>. Pilihan baru akan menggantinya.</p>@endif
            <div class="notification-choice-links">
                <a class="notification-choice-button choice-yes" href="{{ isset($token) ? route('notifications.confirm-token', ['token' => $token, 'jawaban' => 'attending']) : route('notifications.confirm', ['notification' => $notification, 'jawaban' => 'attending']) }}">Bisa hadir</a>
                <a class="notification-choice-button choice-no" href="{{ isset($token) ? route('notifications.confirm-token', ['token' => $token, 'jawaban' => 'not_attending']) : route('notifications.confirm', ['notification' => $notification, 'jawaban' => 'not_attending']) }}">Tidak bisa hadir</a>
            </div>
        </section>
    </div>
</x-guest-layout>
