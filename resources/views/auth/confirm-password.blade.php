<x-guest-layout>
    <main class="auth-page">
        <section class="auth-form-side">
            <a class="auth-mobile-brand" href="{{ route('dashboard') }}"><span class="brand-mark" aria-hidden="true">✦</span><span><strong>Safar</strong><small>UMROH &amp; HAJI</small></span></a>
            <div class="auth-card">
                @include('auth.partials.illustration')
                <div class="auth-card-form">
                    <div class="auth-heading">
                        <span class="auth-kicker">KONFIRMASI KEAMANAN</span>
                        <h2>Konfirmasi kata sandi</h2>
                        <p>Masukkan kata sandi Anda untuk melanjutkan ke area yang aman.</p>
                    </div>
                    <form method="POST" action="{{ route('password.confirm') }}" class="auth-form" data-loading-form>
                        @csrf
                        <x-auth-field id="password" type="password" label="Kata sandi" icon="lock" placeholder="Masukkan kata sandi" autocomplete="current-password" validate="required" toggle autofocus />
                        <button class="auth-submit" type="submit">
                            <span class="auth-submit-label">Konfirmasi</span>
                            <span class="button-loading"><span class="mini-skeleton" aria-hidden="true"></span><span class="sr-only">Memeriksa...</span></span>
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>
</x-guest-layout>
