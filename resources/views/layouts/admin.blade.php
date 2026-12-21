<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Admin') — {{ config('klinik.nama') }}</title>
<link rel="icon" href="{{ asset('images/logo-gigi.svg') }}" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="admin-shell">
    <aside class="admin-rail">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/logo-gigi.svg') }}" alt="Logo gigi">
            <span>Klinik Dental<small>drg. Margareth</small></span>
        </a>
        @php $r = request()->route()?->getName(); @endphp
        <a href="{{ route('admin.dashboard') }}" class="{{ $r === 'admin.dashboard' ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.janji-temu') }}" class="{{ str_starts_with($r ?? '', 'admin.janji') ? 'active' : '' }}">Janji temu</a>
        <a href="{{ route('admin.konsultasi') }}" class="{{ str_starts_with($r ?? '', 'admin.konsultasi') ? 'active' : '' }}">Konsultasi</a>
        <a href="{{ route('admin.gejala') }}" class="{{ str_starts_with($r ?? '', 'admin.gejala') ? 'active' : '' }}">Gejala</a>
        <a href="{{ route('admin.rules') }}" class="{{ str_starts_with($r ?? '', 'admin.rules') ? 'active' : '' }}">Rules</a>
        <a href="{{ route('admin.laporan') }}" class="{{ $r === 'admin.laporan' ? 'active' : '' }}">Laporan</a>
        <form method="POST" action="{{ route('admin.logout') }}" style="margin-top:auto">
            @csrf
            <button class="btn secondary small" type="submit" style="width:100%">Keluar</button>
        </form>
    </aside>
    <main class="admin-main">
        @if (session('sukses'))<div class="alert success" role="status">{{ session('sukses') }}</div>@endif
        @if ($errors->any())<div class="alert error" role="alert">{{ $errors->first() }}</div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>
