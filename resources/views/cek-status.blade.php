@extends('layouts.pasien')
@section('title', 'Cek Status Janji')
@section('content')
@php use App\Support\Klinik; @endphp
<div class="flow-wrap">
    <h1 style="font-size:40px">Cek status janji temu</h1>
    <p class="muted">Masukkan kode registrasi dari hasil screening dan nomor WhatsApp yang Anda pakai saat mengisi.</p>
    <form method="POST" action="{{ route('cek-status.proses') }}" class="card" style="margin-top:32px">
        @csrf
        <div class="field">
            <label for="kode_registrasi">Kode registrasi</label>
            <input class="input mono" id="kode_registrasi" name="kode_registrasi" value="{{ old('kode_registrasi') }}" required placeholder="REG-20261221-XXXXXXXX">
            @error('kode_registrasi')<div class="error-text">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="no_hp">Nomor WhatsApp</label>
            <input class="input" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required inputmode="tel" placeholder="Contoh: 0812xxxxxxxx">
            @error('no_hp')<div class="error-text">{{ $message }}</div>@enderror
        </div>
        <button class="btn" type="submit">Lihat status</button>
    </form>

    @isset($dicari)
        @if ($hasilCek)
            <article class="card" style="margin-top:24px" role="status">
                <h2 style="font-size:26px">Halo, {{ $hasilCek->nama }}</h2>
                <p>Rekomendasi awal: <strong>{{ Klinik::labelHasil($hasilCek->hasil) }}</strong>
                   @include('partials.badge-urgensi', ['urgensi' => $hasilCek->tingkat_urgensi])</p>
                @forelse ($hasilCek->janjiTemus as $janji)
                    <div class="context-card" style="margin-top:16px">
                        <strong>{{ $janji->tanggal->translatedFormat('l, d F Y') }} · {{ substr($janji->jam_mulai,0,5) }} WIB</strong>
                        <div style="margin-top:8px">@include('partials.badge-status', ['status' => $janji->status])</div>
                        @if ($janji->status === 'menunggu_konfirmasi')
                            <p class="small muted" style="margin-top:8px">Klinik akan mengonfirmasi lewat WhatsApp. Mohon tunggu kabar dari kami.</p>
                        @elseif ($janji->status === 'dikonfirmasi')
                            <p class="small muted" style="margin-top:8px">Jadwal Anda sudah dikonfirmasi. Datang sesuai jam janji dan bawa kode registrasi.</p>
                        @endif
                    </div>
                @empty
                    <p class="muted">Belum ada pengajuan janji temu untuk screening ini.</p>
                @endforelse
            </article>
        @else
            <div class="context-card" style="margin-top:24px" role="status">
                <strong>Data tidak ditemukan.</strong>
                <p class="muted" style="margin-top:8px">Periksa kembali kode registrasi dan nomor WhatsApp Anda. Bila kode hilang, hubungi klinik lewat WhatsApp{{ config('klinik.whatsapp') ? ' di '.config('klinik.whatsapp') : ' (nomor klinik placeholder — menunggu nomor resmi)' }} dengan menyebutkan nama dan tanggal screening.</p>
            </div>
        @endif
    @endisset

    <section style="margin-top:40px">
        <h2 style="font-size:26px">Status yang mungkin tampil</h2>
        <ul class="check-list">
            <li><strong>Menunggu konfirmasi</strong> — pengajuan diterima, klinik sedang memeriksa jadwal.</li>
            <li><strong>Dikonfirmasi</strong> — jadwal pasti, datang sesuai jam janji.</li>
            <li><strong>Ditolak / dibatalkan</strong> — Anda dapat mengajukan jadwal lain dari hasil screening.</li>
            <li><strong>Selesai</strong> — kunjungan sudah berlangsung.</li>
        </ul>
    </section>
</div>
@endsection
