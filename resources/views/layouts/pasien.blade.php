<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Screening Gigi') — {{ config('klinik.nama') }}</title>
<meta name="description" content="Screening awal gigi: rekomendasi tambal atau cabut, tingkat urgensi, lalu ajukan janji temu.">
<link rel="icon" href="{{ asset('images/logo-gigi.svg') }}" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        @include('partials.logo')
        <nav class="main-nav" aria-label="Navigasi utama">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('cek-status') }}">Cek status</a>
            <a href="{{ route('home') }}#lokasi">Lokasi &amp; jam</a>
        </nav>
    </div>
</header>
<main>@yield('content')</main>
<footer class="site-footer">
    <div class="footer-inner">
        <div>
            <div class="footer-brand"><img src="{{ asset('images/logo-gigi.svg') }}" alt=""> {{ config('klinik.nama') }}</div>
            <p class="small" style="margin-top:12px;max-width:52ch">Hasil screening adalah rekomendasi awal, bukan diagnosis final. Keputusan tindakan tetap dari pemeriksaan langsung drg. Margareth.</p>
        </div>
        <nav aria-label="Navigasi footer" style="display:flex;gap:24px">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('cek-status') }}">Cek status</a>
        </nav>
    </div>
</footer>
@yield('sticky')
</body>
</html>
