<x-guest-layout>
    <main class="auth-page">
        <section class="auth-form-side">
            <a class="auth-mobile-brand" href="{{ route('login') }}"><span class="brand-mark" aria-hidden="true">✦</span><span><strong>Safar</strong><small>UMROH &amp; HAJI</small></span></a>
            <div class="auth-card">
                @include('auth.partials.illustration')
                <div class="auth-card-form">
                    <div class="auth-heading">
                        <span class="auth-kicker">MULAI PERJALANAN ANDA</span>
                        <h2>Buat akun baru</h2>
                        <p>Daftar untuk melihat dan mengelola informasi perjalanan umroh.</p>
                    </div>
                    <form method="POST" action="{{ route('register') }}" class="auth-form" data-loading-form>
                        @csrf
                        <x-auth-field id="name" label="Nama lengkap" icon="user" placeholder="Nama lengkap sesuai identitas" autocomplete="name" :value="old('name')" validate="name" autofocus />
                        <x-auth-field id="email" type="email" label="Alamat email" icon="mail" placeholder="nama@email.com" autocomplete="username" :value="old('email')" validate="email" />
                        <x-auth-field id="password" type="password" label="Kata sandi" icon="lock" placeholder="Buat kata sandi" autocomplete="new-password" toggle />
                        <x-auth-field id="password_confirmation" type="password" label="Konfirmasi kata sandi" icon="lock" placeholder="Ulangi kata sandi" autocomplete="new-password" toggle />
                        <x-password-checklist target="password" confirm="password_confirmation" gate />
                        <button class="auth-submit" type="submit">
                            <span class="auth-submit-label">Daftar akun</span>
                            <span class="button-loading"><span class="mini-skeleton" aria-hidden="true"></span><span class="sr-only">Membuat akun...</span></span>
                            <svg class="auth-submit-arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </form>
                    <p class="auth-register">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
                </div>
            </div>
        </section>
    </main>
</x-guest-layout>
