@extends('layouts.admin')
@section('title', 'Konsultasi')
@section('content')
@php use App\Support\Klinik; @endphp
<div class="admin-head"><h1 style="font-size:34px;margin:0">Konsultasi</h1></div>
<form method="GET" class="toolbar" role="search">
    <input class="input" type="search" name="q" value="{{ $q }}" placeholder="Cari nama, nomor WhatsApp, atau kode registrasi" aria-label="Cari pasien">
    <button class="btn" type="submit">Cari</button>
    @if ($q)<a class="btn secondary" href="{{ route('admin.konsultasi') }}">Reset</a>@endif
</form>
<div class="table-wrap">
<table>
    <thead><tr><th>Tanggal</th><th>Pasien</th><th>Rekomendasi</th><th>Urgensi</th><th>Janji</th><th></th></tr></thead>
    <tbody>
    @forelse ($konsultasis as $k)
        <tr>
            <td>{{ $k->created_at->translatedFormat('d M Y H:i') }}</td>
            <td><strong>{{ $k->nama }}</strong><br><span class="small muted">{{ $k->no_hp }} · <span class="mono">{{ $k->kode_registrasi }}</span></span></td>
            <td>{{ Klinik::labelHasilSingkat($k->hasil) }}</td>
            <td>@include('partials.badge-urgensi', ['urgensi' => $k->tingkat_urgensi])</td>
            <td>{{ $k->janji_temus_count }}</td>
            <td><a class="btn small secondary" href="{{ route('admin.konsultasi.detail', $k) }}">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="muted">Tidak ada konsultasi yang cocok.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div style="margin-top:24px">{{ $konsultasis->links() }}</div>
@endsection
