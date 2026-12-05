<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="theme-color" content="#153b32">
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <title>{{ config('app.name', 'Safar Umroh') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased {{ request()->routeIs('profile*') ? 'profile-scroll-page' : '' }}">
        <div class="app-shell" data-app-shell>
            <script>try { if (localStorage.getItem('safar.sidebar') === 'collapsed' && window.matchMedia('(min-width: 801px)').matches) document.querySelector('[data-app-shell]').classList.add('is-sidebar-collapsed'); } catch (e) {}</script>
            @include('layouts.sidebar')

            <div class="app-main">
                <header class="app-topbar">
                    <button class="mobile-menu-toggle" type="button" data-sidebar-toggle aria-controls="app-sidebar" aria-expanded="false" aria-label="Buka atau tutup menu navigasi" title="Menu">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </button>
                    <div class="app-topbar-spacer"></div>

                    <details class="bell-menu" data-bell data-user-id="{{ auth()->id() }}" data-feed-url="{{ route('inbox.feed') }}">
                        <summary class="bell-trigger" aria-label="Notifikasi">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 9a6 6 0 1 1 12 0c0 5 2 6.5 2 6.5H4S6 14 6 9Zm4 9.5a2 2 0 0 0 4 0" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span class="bell-badge" data-bell-badge hidden>0</span>
                        </summary>
                        <div class="bell-panel">
                            <div class="bell-panel-heading"><strong>Notifikasi</strong><a href="{{ route('inbox.index') }}">Lihat semua</a></div>
                            <ul class="bell-list" data-bell-list><li class="bell-empty">Memuat...</li></ul>
                        </div>
                    </details>

                    @if(config('services.webpush.public_key'))
                        <button type="button" class="push-switch" role="switch" aria-checked="false" data-push-toggle
                            data-public-key="{{ config('services.webpush.public_key') }}"
                            data-store-url="{{ route('push-subscriptions.store') }}"
                            data-delete-url="{{ route('push-subscriptions.destroy') }}"
                            title="Notifikasi browser" aria-label="Notifikasi browser">
                            <span class="push-switch-track" aria-hidden="true">
                                <span class="push-switch-knob">
                                    <svg viewBox="0 0 24 24" fill="none"><path d="M6 9a6 6 0 1 1 12 0c0 5 2 6.5 2 6.5H4S6 14 6 9Zm4 9.5a2 2 0 0 0 4 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                            </span>
                        </button>
                    @elseif(auth()->user()->can('manage-packages'))
                        <span class="push-pill push-pill-warning" role="status" title="Isi VAPID_PUBLIC_KEY dan VAPID_PRIVATE_KEY di .env (php artisan webpush:keys), lalu muat ulang.">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 8v5m0 3.5h.01M10.3 4.2 2.6 17.5A2 2 0 0 0 4.3 20.5h15.4a2 2 0 0 0 1.7-3L13.7 4.2a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                    @endif

                    <details class="profile-menu">
                        <summary class="profile-menu-trigger" aria-label="Buka menu profil">
                            <span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            <span class="profile-trigger-copy">
                                <strong>{{ auth()->user()->name }}</strong>
                                <small>{{ auth()->user()->role === 'admin' ? 'Pengelola Sistem' : 'Jamaah' }}</small>
                            </span>
                            <svg class="profile-chevron" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m7 10 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </summary>
                        <div class="profile-dropdown">
                            <div class="profile-dropdown-heading">
                                <span class="profile-avatar profile-avatar-large">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                                <span><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></span>
                            </div>
                            <a href="{{ route('profile') }}" class="profile-dropdown-link">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.7"/><path d="M4 20a8 8 0 0 1 16 0" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                                <span>Pengaturan profil</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}" data-confirm="Anda akan keluar dari akun {{ auth()->user()->name }}. Pastikan semua perubahan sudah tersimpan." data-confirm-title="Keluar dari akun?" data-confirm-type="logout" data-confirm-button="Ya, keluar">
                                @csrf
                                <button type="submit" class="profile-dropdown-link profile-logout">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </details>
                </header>

                <main class="app-content">
                    @isset($header)
                        <div class="page-header">{{ $header }}</div>
                    @endisset
                    {{ $slot }}
                </main>
            </div>
        </div>
        <x-toasts />
        @include('components.page-loading')
    </body>
</html>
