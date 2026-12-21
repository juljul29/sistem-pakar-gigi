@extends('layouts.admin')
@section('title', 'Laporan')
@section('content')
<div class="admin-head"><h1 style="font-size:34px;margin:0">Laporan</h1></div>
<form method="GET" class="toolbar">
    <label>Dari <input class="input" type="date" name="dari" value="{{ $dari->toDateString() }}"></label>
    <label>Sampai <input class="input" type="date" name="sampai" value="{{ $sampai->toDateString() }}"></label>
    <button class="btn" type="submit">Tampilkan</button>
</form>
<div class="stat-grid">
    <div class="stat"><div class="num">{{ $totalScreening }}</div><div class="muted">Screening</div></div>
    <div class="stat"><div class="num">{{ $totalJanji }}</div><div class="muted">Janji temu</div></div>
    <div class="stat"><div class="num">{{ $konversi }}%</div><div class="muted">Konversi</div></div>
    <div class="stat"><div class="num">{{ $statusJanji['tidak_hadir'] ?? 0 }}</div><div class="muted">Tidak hadir</div></div>
</div>
<div class="grid-2">
    <section class="card">
        <h2 style="font-size:24px">Distribusi hasil</h2>
        @foreach (['penambalan'=>'Penambalan','pencabutan'=>'Pencabutan','perlu_pemeriksaan'=>'Perlu pemeriksaan'] as $key => $label)
            @php $n = $distribusi[$key] ?? 0; $pct = $totalScreening ? round($n/$totalScreening*100) : 0; @endphp
            <div class="bar-row"><span>{{ $label }}</span><span class="bar"><i style="width:{{ $pct }}%"></i></span><span>{{ $n }} · {{ $pct }}%</span></div>
        @endforeach
        <h2 style="font-size:24px;margin-top:40px">Status janji temu</h2>
        @foreach (['menunggu_konfirmasi'=>'Menunggu konfirmasi','dikonfirmasi'=>'Dikonfirmasi','selesai'=>'Selesai','ditolak'=>'Ditolak','dibatalkan'=>'Dibatalkan','tidak_hadir'=>'Tidak hadir'] as $key => $label)
            @php $n = $statusJanji[$key] ?? 0; $pct = $totalJanji ? round($n/$totalJanji*100) : 0; @endphp
            <div class="bar-row"><span>{{ $label }}</span><span class="bar"><i style="width:{{ $pct }}%"></i></span><span>{{ $n }} · {{ $pct }}%</span></div>
        @endforeach
    </section>
    <section class="card">
        <h2 style="font-size:24px">Gejala terbanyak</h2>
        <div class="table-wrap" style="box-shadow:none">
        <table>
            <thead><tr><th>Kode</th><th>Gejala</th><th>Jumlah</th></tr></thead>
            <tbody>
            @foreach ($gejalaTerbanyak as $g)
                <tr><td class="mono">{{ $g->kode_gejala }}</td><td>{{ $g->nama_gejala }}</td><td>{{ $g->konsultasis_count }}</td></tr>
            @endforeach
            </tbody>
        </table>
        </div>
        <p class="small muted" style="margin-top:16px">Periode {{ $dari->translatedFormat('d F Y') }} – {{ $sampai->translatedFormat('d F Y') }}. Semua angka turunan data screening dan janji temu.</p>
    </section>
</div>
@endsection
