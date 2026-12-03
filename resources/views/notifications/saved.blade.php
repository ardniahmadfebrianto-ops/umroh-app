<x-guest-layout>
    <x-slot name="header"><div class="page-heading"><span>KONFIRMASI TERSIMPAN</span><h1>Terima kasih</h1><p>Jawaban kehadiran Anda sudah dicatat.</p></div></x-slot>
    <div class="notification-confirm-wrap">
        <section class="notification-confirm-card">
            <span class="notification-confirm-mark" aria-hidden="true">OK</span>
            <span class="notification-eyebrow">SAFAR UMROH / SELESAI</span>
            <h2>{{ $notification->title }}</h2>
            <p>Konfirmasi Anda sudah berhasil disimpan. Admin dapat melihat jawaban ini di rekap notifikasi.</p>
            <a class="notification-choice-button choice-yes" href="{{ route('login') }}">Kembali ke aplikasi</a>
        </section>
    </div>
</x-guest-layout>
