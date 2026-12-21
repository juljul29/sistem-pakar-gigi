@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
@php use App\Support\Klinik; @endphp
<div class="admin-head">
    <div><h1 style="font-size:34px;margin:0">Dashboard</h1><p class="muted" style="margin:4px 0 0">{{ now()->translatedFormat('l, d F Y') }}</p></div>
    <a class="btn" href="{{ route('admin.janji-temu', ['status' => 'menunggu_konfirmasi']) }}">Lihat janji perlu konfirmasi</a>
</div>
<div class="stat-grid">
    <div class="stat"><div class="num">{{ $totalScreening }}</div><div class="muted">Total screening</div></div>
    <div class="stat"><div class="num">{{ $totalJanji }}</div><div class="muted">Total janji temu</div></div>
    <div class="stat"><div class="num">{{ $konversi }}%</div><div class="muted">Konversi ke janji</div></div>
    <div class="stat"><div class="num">{{ $perluKonfirmasi->count() }}</div><div class="muted">Perlu dikonfirmasi</div></div>
</div>

<h2 style="font-size:24px">Janji yang perlu dikonfirmasi</h2>
<div class="table-wrap" style="margin-bottom:40px">
<table>
    <thead><tr><th>Pasien</th><th>Jadwal</th><th>Rekomendasi</th><th>Urgensi</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($perluKonfirmasi as $janji)
        <tr>
            <td><strong>{{ $janji->konsultasi->nama }}</strong><br><span class="small muted mono">{{ $janji->konsultasi->kode_registrasi }}</span></td>
            <td>{{ $janji->tanggal->translatedFormat('d M Y') }}<br><span class="mono">{{ substr($janji->jam_mulai,0,5) }}</span></td>
            <td>{{ Klinik::labelHasilSingkat($janji->konsultasi->hasil) }}</td>
            <td>@include('partials.badge-urgensi', ['urgensi' => $janji->konsultasi->tingkat_urgensi])</td>
            <td style="white-space:nowrap">
                <form method="POST" action="{{ route('admin.janji-temu.status', $janji) }}" style="display:inline">
                    @csrf <input type="hidden" name="status" value="dikonfirmasi">
                    <button class="btn small emerald" type="submit">Konfirmasi</button>
                </form>
                <a class="btn small secondary" target="_blank" rel="noopener"
                   href="{{ Klinik::waLink($janji->konsultasi->no_hp, Klinik::pesanKonfirmasi($janji)) }}">WhatsApp</a>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="muted">Tidak ada janji yang menunggu konfirmasi.</td></tr>
    @endforelse
    </tbody>
</table>
</div>

<div class="grid-2">
    <section>
        <h2 style="font-size:24px">Jadwal hari ini</h2>
        <div class="table-wrap"><table>
            <thead><tr><th>Jam</th><th>Pasien</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($hariIni as $janji)
                <tr><td class="mono">{{ substr($janji->jam_mulai,0,5) }}</td><td>{{ $janji->konsultasi->nama }}</td>
                <td>@include('partials.badge-status', ['status' => $janji->status])</td></tr>
            @empty
                <tr><td colspan="3" class="muted">Tidak ada jadwal hari ini.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </section>
    <section>
        <h2 style="font-size:24px">Reminder besok (H-1)</h2>
        <div class="table-wrap"><table>
            <thead><tr><th>Jam</th><th>Pasien</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($reminder as $janji)
                <tr><td class="mono">{{ substr($janji->jam_mulai,0,5) }}</td><td>{{ $janji->konsultasi->nama }}</td>
                <td><a class="btn small secondary" target="_blank" rel="noopener"
                    href="{{ Klinik::waLink($janji->konsultasi->no_hp, Klinik::pesanReminder($janji)) }}">Kirim reminder</a></td></tr>
            @empty
                <tr><td colspan="3" class="muted">Tidak ada janji terkonfirmasi besok.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <h2 style="font-size:24px;margin-top:40px">Distribusi hasil</h2>
        <div class="card">
            @foreach (['penambalan'=>'Penambalan','pencabutan'=>'Pencabutan','perlu_pemeriksaan'=>'Perlu pemeriksaan'] as $key => $label)
                @php $n = $distribusi[$key] ?? 0; $pct = $totalScreening ? round($n/$totalScreening*100) : 0; @endphp
                <div class="bar-row"><span>{{ $label }}</span><span class="bar"><i style="width:{{ $pct }}%"></i></span><span>{{ $n }} · {{ $pct }}%</span></div>
            @endforeach
        </div>
    </section>
</div>
@endsection
