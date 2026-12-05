<x-guest-layout>
    <main class="auth-page">
        <section class="auth-form-side">
            <a class="auth-mobile-brand" href="{{ route('login') }}"><span class="brand-mark" aria-hidden="true">✦</span><span><strong>Safar</strong><small>UMROH &amp; HAJI</small></span></a>
            <div class="auth-card">
                @include('auth.partials.illustration')
                <div class="auth-card-form">
                    <div class="auth-heading">
                        <span class="auth-kicker">BANTUAN AKUN</span>
                        <h2>Lupa kata sandi?</h2>
                        <p>Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat kata sandi baru.</p>
                    </div>
                    <x-auth-session-status class="auth-status" :status="session('status')" />
                    <form method="POST" action="{{ route('password.email') }}" class="auth-form" data-loading-form>
                        @csrf
                        <x-auth-field id="email" type="email" label="Alamat email" icon="mail" placeholder="nama@email.com" autocomplete="username" :value="old('email')" validate="email" autofocus />
                        <button class="auth-submit" type="submit">
                            <span class="auth-submit-label">Kirim tautan reset</span>
                            <span class="button-loading"><span class="mini-skeleton" aria-hidden="true"></span><span class="sr-only">Mengirim...</span></span>
                        </button>
                    </form>
                    <p class="auth-register"><a href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
                </div>
            </div>
        </section>
    </main>
</x-guest-layout>
