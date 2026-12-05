@php
    $icons = [
        403 => '<rect x="5" y="11" width="14" height="10" rx="2.5"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/><path d="M12 15v2"/>',
        404 => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/><path d="M9 9.2c.4-1.2 2.9-1.4 3.4.2.3 1-.9 1.4-1.4 2M11 13.6v.1"/>',
        419 => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3 2"/>',
        429 => '<path d="M12 3 3 19h18L12 3Z"/><path d="M12 10v4m0 3v.1"/>',
        500 => '<path d="M14.5 4.5a4 4 0 0 0-5 5L4 15l2.5 2.5L12 12a4 4 0 0 0 5-5l-2.4 2.4-2-.5-.5-2 2.4-2.4Z"/><path d="m14 14 5 5"/>',
        503 => '<path d="M12 3v3m0 12v3M3 12h3m12 0h3M5.6 5.6l2.1 2.1m8.6 8.6 2.1 2.1m0-12.8-2.1 2.1m-8.6 8.6-2.1 2.1"/><circle cx="12" cy="12" r="3"/>',
    ];
    $tips = [
        403 => ['Pastikan Anda masuk dengan akun yang benar.', 'Hubungi admin bila Anda merasa seharusnya punya akses.'],
        404 => ['Periksa kembali penulisan alamat halaman.', 'Gunakan menu di dashboard untuk menuju halaman yang dicari.'],
        419 => ['Muat ulang halaman, lalu kirim ulang formulir.', 'Sesi dibatasi demi keamanan akun Anda.'],
        429 => ['Tunggu sekitar satu menit sebelum mencoba lagi.', 'Hindari menekan tombol berulang kali.'],
        500 => ['Coba muat ulang halaman beberapa saat lagi.', 'Bila berulang, kabari admin sistem.'],
        503 => ['Sistem sedang dalam perawatan singkat.', 'Silakan kembali beberapa menit lagi.'],
    ];
    $tone = in_array($code, [500, 503], true) ? 'is-danger' : (in_array($code, [419, 429], true) ? 'is-warn' : 'is-info');
@endphp
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#153b32">
        <meta name="robots" content="noindex">
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <title>{{ $code }} · {{ $title }} · {{ config('app.name', 'Safar Umroh') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css'])
    </head>
    <body class="font-sans antialiased">
        <main class="error-page">
            <div class="error-card error-card-split {{ $tone }}">
                <aside class="error-visual" aria-hidden="true">
                    <span class="error-brand"><i>✦</i> Safar Umroh</span>
                    <div class="error-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">{!! $icons[$code] ?? $icons[500] !!}</svg>
                    </div>
                    <div class="error-code">{{ $code }}</div>
                </aside>

                <section class="error-body">
                    <span class="error-kicker">KESALAHAN {{ $code }}</span>
                    <h1>{{ $title }}</h1>
                    <p>{{ $message }}</p>

                    <ul class="error-tips">
                        @foreach ($tips[$code] ?? $tips[500] as $tip)
                            <li>{{ $tip }}</li>
                        @endforeach
                    </ul>

                    <div class="error-actions">
                        @if (($retry ?? false) === true)
                            <button type="button" class="package-submit" onclick="window.location.reload()">Muat ulang halaman</button>
                            <a href="{{ url('/dashboard') }}" class="package-cancel">Ke dashboard</a>
                        @else
                            <a href="{{ url('/dashboard') }}" class="package-submit">Ke dashboard</a>
                            <button type="button" class="package-cancel" onclick="history.length > 1 ? history.back() : window.location.assign('{{ url('/') }}')">Kembali</button>
                        @endif
                    </div>
                </section>
            </div>
        </main>
    </body>
</html>
