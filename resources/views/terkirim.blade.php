@extends('layouts.pasien')
@section('title', 'Pengajuan Terkirim')
@section('content')
<div class="flow-wrap">
    <div class="thread">
        <div class="bubble asisten"><div class="who">Asisten screening</div>Pengajuan janji temu Anda sudah kami terima, {{ $konsultasi->nama }}.</div>
    </div>
    <article class="card" style="margin-top:32px;text-align:center">
        <img src="{{ asset('images/logo-gigi.svg') }}" alt="" style="width:64px;height:64px;margin:0 auto 16px;background:var(--primary);border-radius:16px;padding:12px">
        <h1 style="font-size:36px">Pengajuan terkirim</h1>
        @if ($janji)
            <p style="font-size:18px">{{ $janji->tanggal->translatedFormat('l, d F Y') }} · pukul {{ substr($janji->jam_mulai,0,5) }} WIB</p>
            <p>@include('partials.badge-status', ['status' => $janji->status])</p>
        @endif
        <div class="context-card" style="margin:24px 0">
            <span class="small muted">Kode registrasi Anda</span>
            <div class="mono" style="font-size:24px;font-weight:700">{{ $konsultasi->kode_registrasi }}</div>
            <span class="small muted">Simpan kode ini untuk mengecek status janji.</span>
        </div>
        <ol style="text-align:left;display:grid;gap:12px;padding-left:20px">
            <li>Klinik memeriksa ketersediaan jadwal Anda.</li>
            <li>Konfirmasi dikirim lewat WhatsApp ke {{ $konsultasi->no_hp }}.</li>
            <li>Datang sesuai jam yang dikonfirmasi dan bawa kode registrasi.</li>
        </ol>
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:32px">
            <a class="btn" href="{{ route('cek-status') }}">Cek status janji</a>
            <a class="btn secondary" href="{{ route('home') }}">Kembali ke beranda</a>
        </div>
    </article>
</div>
@endsection
