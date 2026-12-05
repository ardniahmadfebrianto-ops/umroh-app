<x-guest-layout>
    <main class="auth-page">
        <section class="auth-form-side">
            <a class="auth-mobile-brand" href="{{ route('login') }}"><span class="brand-mark" aria-hidden="true">✦</span><span><strong>Safar</strong><small>UMROH &amp; HAJI</small></span></a>
            <div class="auth-card">
                @include('auth.partials.illustration')
                <div class="auth-card-form">
                    <div class="auth-heading">
                        <span class="auth-kicker">PEMULIHAN AKUN</span>
                        <h2>Buat kata sandi baru</h2>
                        <p>Gunakan kata sandi yang kuat dan mudah Anda ingat.</p>
                    </div>
                    <form method="POST" action="{{ route('password.store') }}" class="auth-form" data-loading-form>
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        <x-auth-field id="email" type="email" label="Alamat email" icon="mail" autocomplete="username" :value="old('email', $email)" validate="email" />
                        <x-auth-field id="password" type="password" label="Kata sandi baru" icon="lock" placeholder="Buat kata sandi baru" autocomplete="new-password" toggle autofocus />
                        <x-auth-field id="password_confirmation" type="password" label="Konfirmasi kata sandi" icon="lock" placeholder="Ulangi kata sandi" autocomplete="new-password" toggle />
                        <x-password-checklist target="password" confirm="password_confirmation" gate />
                        <button class="auth-submit" type="submit">
                            <span class="auth-submit-label">Simpan kata sandi baru</span>
                            <span class="button-loading"><span class="mini-skeleton" aria-hidden="true"></span><span class="sr-only">Menyimpan...</span></span>
                        </button>
                    </form>
                    <p class="auth-register"><a href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
                </div>
            </div>
        </section>
    </main>
</x-guest-layout>
