<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk Admin — {{ config('klinik.nama') }}</title>
<link rel="icon" href="{{ asset('images/logo-gigi.svg') }}" type="image/svg+xml">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="login-wrap">
    <div class="login-visual" style="background-image:linear-gradient(rgba(31,36,48,.55),rgba(31,36,48,.75)),url('{{ asset('images/klinik-interior.jpg') }}')">
        <img src="{{ asset('images/logo-gigi.svg') }}" alt="Logo gigi" style="width:56px;height:56px;background:var(--primary);border-radius:12px;padding:10px">
        <h1 style="color:#fff;font-size:40px;margin:0">{{ config('klinik.nama') }}</h1>
        <p style="margin:0">Panel admin untuk janji temu, konsultasi, gejala, rules, dan laporan screening.</p>
        <p class="small" style="margin:0;opacity:.8">Foto ilustrasi layanan, bukan interior klinik ini.</p>
    </div>
    <div class="login-form">
        <form class="login-card" method="POST" action="{{ route('admin.login.proses') }}">
            @csrf
            <h2>Masuk admin</h2>
            <p class="muted">Khusus drg. Margareth. Pasien tidak perlu akun.</p>
            @if ($errors->any())<div class="alert error" role="alert">{{ $errors->first() }}</div>@endif
            <div class="field">
                <label for="email">Email</label>
                <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input class="input" id="password" name="password" type="password" required autocomplete="current-password">
            </div>
            <label style="display:flex;gap:8px;align-items:center;margin-bottom:24px">
                <input type="checkbox" name="remember" value="1"> Ingat saya
            </label>
            <button class="btn" type="submit" style="width:100%">Masuk</button>
        </form>
    </div>
</div>
</body>
</html>
