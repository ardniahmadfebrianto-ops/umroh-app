<x-guest-layout>
    <main class="auth-page">
        <section class="auth-form-side" aria-label="Masuk ke akun Safar Umroh">
            <a class="auth-mobile-brand" href="{{ route('login') }}">
                <span class="brand-mark" aria-hidden="true">✦</span>
                <span><strong>Safar</strong><small>UMROH &amp; HAJI</small></span>
            </a>

            <div class="auth-card">
                <aside class="auth-illustration" aria-labelledby="login-welcome-title">
                    <a class="auth-brand" href="{{ route('login') }}">
                        <span class="brand-mark" aria-hidden="true">✦</span>
                        <span><strong>Safar</strong><small>UMROH &amp; HAJI</small></span>
                    </a>
                    <div class="auth-illustration-copy">
                        <span class="auth-kicker">SAFAR UMROH &amp; HAJI</span>
                        <h1 id="login-welcome-title">Selamat Datang</h1>
                        <p>Masuk untuk mengakses layanan dan informasi perjalanan ibadah Anda.</p>
                    </div>
                    <ul class="auth-benefits">
                        <li>Kelola rencana perjalanan dengan mudah</li>
                        <li>Pantau informasi dan jadwal keberangkatan</li>
                        <li>Akses layanan jamaah dalam satu tempat</li>
                    </ul>
                </aside>
                <div class="auth-card-form">
                <div class="auth-heading">
                    <span class="auth-kicker">AKUN SAFAR UMROH</span>
                    <h2>Login Akun</h2>
                    <p>Masukkan email dan kata sandi untuk melanjutkan.</p>
                </div>

                <x-auth-session-status class="auth-status" :status="session('status')" />

                <form id="auth-login-form" method="POST" action="{{ route('login') }}" class="auth-form" data-loading-form>
                    @csrf
                    <x-auth-field id="email" type="email" label="Alamat email" icon="mail" placeholder="nama@email.com" autocomplete="username" :value="old('email')" validate="email" autofocus />

                    <x-auth-field id="password" type="password" label="Kata sandi" icon="lock" placeholder="Masukkan kata sandi" autocomplete="current-password" validate="required" toggle>
                        <x-slot name="aside"><a href="{{ route('password.request') }}">Lupa kata sandi?</a></x-slot>
                    </x-auth-field>
                    <x-password-checklist target="password" title="Panduan kata sandi kuat" />

                    <label class="remember-row" for="remember">
                        <input id="remember" type="checkbox" name="remember" value="1" @checked(old('remember')) />
                        <span>Ingat saya di perangkat ini</span>
                    </label>

                    <button class="auth-submit" type="submit">
                        <span class="auth-submit-label">Masuk ke akun</span>
                        <span class="button-loading"><span class="mini-skeleton" aria-hidden="true"></span><span class="sr-only">Memeriksa akun...</span></span>
                        <svg class="auth-submit-arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </form>

                <div class="auth-security"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3 19 6v5c0 4.7-3 8-7 10-4-2-7-5.3-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.5"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>Data akun Anda terlindungi dengan aman</div>
                <p class="auth-register">Belum punya akun? <a href="{{ route('register') }}">Daftar akun</a></p>
                </div>
            </div>
        </section>

    </main>
</x-guest-layout>
