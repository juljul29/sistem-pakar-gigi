@extends('layouts.admin')
@section('title', 'Janji Temu')
@section('content')
@php use App\Support\Klinik; @endphp
<div class="admin-head"><h1 style="font-size:34px;margin:0">Janji temu</h1></div>
<form method="GET" class="toolbar" role="search">
    <input class="input" type="search" name="q" value="{{ $q }}" placeholder="Cari nama, nomor WhatsApp, atau kode registrasi" aria-label="Cari pasien">
    <select class="input" name="status" aria-label="Filter status" style="flex:none">
        <option value="">Semua status</option>
        @foreach (['menunggu_konfirmasi','dikonfirmasi','ditolak','dibatalkan','selesai','tidak_hadir'] as $s)
            <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>{{ Klinik::labelStatus($s) }}</option>
        @endforeach
    </select>
    <button class="btn" type="submit">Filter</button>
</form>
<div class="table-wrap">
<table>
    <thead><tr><th>Jadwal</th><th>Pasien</th><th>Rekomendasi</th><th>Urgensi</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($janjiTemus as $janji)
        <tr>
            <td>{{ $janji->tanggal->translatedFormat('d M Y') }}<br><span class="mono">{{ substr($janji->jam_mulai,0,5) }}</span></td>
            <td><strong>{{ $janji->konsultasi->nama }}</strong><br>
                <span class="small muted">{{ $janji->konsultasi->no_hp }} · <span class="mono">{{ $janji->konsultasi->kode_registrasi }}</span></span>
                @if ($janji->lokasi_gigi)<br><span class="small muted">{{ $janji->lokasi_gigi }}</span>@endif
            </td>
            <td>{{ Klinik::labelHasilSingkat($janji->konsultasi->hasil) }}</td>
            <td>@include('partials.badge-urgensi', ['urgensi' => $janji->konsultasi->tingkat_urgensi])</td>
            <td>@include('partials.badge-status', ['status' => $janji->status])</td>
            <td>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    @if ($janji->status === 'menunggu_konfirmasi')
                        <form method="POST" action="{{ route('admin.janji-temu.status', $janji) }}">
                            @csrf <input type="hidden" name="status" value="dikonfirmasi">
                            <button class="btn small emerald" type="submit">Konfirmasi</button>
                        </form>
                        <button class="btn small danger" type="button" data-confirm-dialog="tolak-{{ $janji->id }}">Tolak</button>
                    @endif
                    @if ($janji->status === 'dikonfirmasi')
                        <form method="POST" action="{{ route('admin.janji-temu.status', $janji) }}">
                            @csrf <input type="hidden" name="status" value="selesai">
                            <button class="btn small" type="submit">Selesai</button>
                        </form>
                        <button class="btn small danger" type="button" data-confirm-dialog="tidakhadir-{{ $janji->id }}">Tidak hadir</button>
                        <a class="btn small secondary" target="_blank" rel="noopener"
                           href="{{ Klinik::waLink($janji->konsultasi->no_hp, Klinik::pesanReminder($janji)) }}">Reminder</a>
                    @endif
                    <a class="btn small secondary" target="_blank" rel="noopener"
                       href="{{ Klinik::waLink($janji->konsultasi->no_hp, Klinik::pesanKonfirmasi($janji)) }}">WhatsApp</a>
                    <a class="btn small secondary" href="{{ route('admin.konsultasi.detail', $janji->konsultasi) }}">Detail</a>
                </div>
                <dialog id="tolak-{{ $janji->id }}" aria-label="Konfirmasi tolak janji">
                    <h3>Tolak janji temu ini?</h3>
                    <p class="muted">{{ $janji->konsultasi->nama }} · {{ $janji->tanggal->translatedFormat('d F Y') }} {{ substr($janji->jam_mulai,0,5) }}. Slot akan terbuka lagi dan pasien dapat mengajukan jadwal lain.</p>
                    <form method="POST" action="{{ route('admin.janji-temu.status', $janji) }}">
                        @csrf <input type="hidden" name="status" value="ditolak">
                        <div class="field"><label for="catatan-tolak-{{ $janji->id }}">Catatan klinik</label>
                        <input class="input" id="catatan-tolak-{{ $janji->id }}" name="catatan_klinik"></div>
                        <div style="display:flex;gap:12px"><button class="btn danger" type="submit">Ya, tolak</button>
                        <button class="btn secondary" type="button" data-close>Batal</button></div>
                    </form>
                </dialog>
                <dialog id="tidakhadir-{{ $janji->id }}" aria-label="Konfirmasi tidak hadir">
                    <h3>Tandai tidak hadir?</h3>
                    <p class="muted">{{ $janji->konsultasi->nama }} tidak datang pada jadwal yang dikonfirmasi.</p>
                    <form method="POST" action="{{ route('admin.janji-temu.status', $janji) }}">
                        @csrf <input type="hidden" name="status" value="tidak_hadir">
                        <div style="display:flex;gap:12px"><button class="btn danger" type="submit">Ya, tidak hadir</button>
                        <button class="btn secondary" type="button" data-close>Batal</button></div>
                    </form>
                </dialog>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="muted">Tidak ada janji temu yang cocok.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div style="margin-top:24px">{{ $janjiTemus->links() }}</div>
@endsection
