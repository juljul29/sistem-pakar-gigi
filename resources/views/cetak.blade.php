<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hasil Screening {{ $konsultasi->kode_registrasi }}</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
@vite(['resources/css/app.css'])
</head>
<body>
@php use App\Support\Klinik; @endphp
<div class="print-sheet">
    <div style="display:flex;gap:16px;align-items:center;border-bottom:2px solid var(--ink);padding-bottom:20px">
        <img src="{{ asset('images/logo-gigi.svg') }}" alt="Logo gigi" style="width:56px;height:56px;background:var(--primary);border-radius:12px;padding:10px">
        <div>
            <strong style="font-size:20px">{{ config('klinik.nama') }}</strong><br>
            <span class="muted small">Lembar hasil screening awal gigi</span>
        </div>
        <span class="mono" style="margin-left:auto">{{ $konsultasi->kode_registrasi }}</span>
    </div>
    <table style="margin:24px 0">
        <tr><th style="width:200px">Nama</th><td>{{ $konsultasi->nama }}</td></tr>
        <tr><th>Nomor WhatsApp</th><td>{{ $konsultasi->no_hp }}</td></tr>
        <tr><th>Alamat</th><td>{{ $konsultasi->alamat }}</td></tr>
        <tr><th>Tanggal screening</th><td>{{ $konsultasi->created_at->translatedFormat('d F Y, H:i') }} WIB</td></tr>
        <tr><th>Gejala dipilih</th><td>{{ $konsultasi->gejalas->map(fn ($g) => $g->kode_gejala.' '.$g->nama_gejala)->join('; ') }}</td></tr>
    </table>
    <h1 style="font-size:32px">{{ Klinik::labelHasil($konsultasi->hasil) }}</h1>
    <p>{{ Klinik::penjelasanHasil($konsultasi) }}</p>
    <p>@include('partials.badge-urgensi', ['urgensi' => $konsultasi->tingkat_urgensi])</p>
    <h3 style="margin-top:32px">Alasan rekomendasi (jejak Forward Chaining)</h3>
    <ol class="trace-list">
        @foreach ($konsultasi->rulesTerpicu as $rule)
            <li><span class="mono">{{ $rule->kode_rule }}</span> — {{ $rule->penjelasan }}</li>
        @endforeach
    </ol>
    <p class="small muted" style="margin-top:32px">Hasil ini rekomendasi awal dari sistem pakar, bukan diagnosis final. Keputusan tindakan tetap dari pemeriksaan langsung drg. Margareth.</p>
    <button class="btn no-print" onclick="window.print()">Cetak / simpan PDF</button>
</div>
</body>
</html>
