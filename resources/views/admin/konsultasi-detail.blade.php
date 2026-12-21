@extends('layouts.admin')
@section('title', 'Detail Konsultasi')
@section('content')
@php use App\Support\Klinik; @endphp
<div class="admin-head">
    <div>
        <h1 style="font-size:34px;margin:0">{{ $konsultasi->nama }}</h1>
        <p class="muted" style="margin:4px 0 0"><span class="mono">{{ $konsultasi->kode_registrasi }}</span> · {{ $konsultasi->created_at->translatedFormat('d F Y H:i') }} WIB</p>
    </div>
    <a class="btn secondary" href="{{ route('admin.konsultasi') }}">Kembali</a>
</div>
<div class="grid-2">
    <section class="card">
        <h2 style="font-size:24px">Data pasien</h2>
        <p><strong>WhatsApp:</strong> {{ $konsultasi->no_hp }}<br>
           <strong>Alamat:</strong> {{ $konsultasi->alamat }}</p>
        <h3>Gejala dipilih</h3>
        <ul class="check-list">
            @foreach ($konsultasi->gejalas as $g)
                <li><span class="mono">{{ $g->kode_gejala }}</span> {{ $g->nama_gejala }}
                    @if ($g->is_red_flag)<span class="badge merah">Tanda bahaya</span>@endif</li>
            @endforeach
        </ul>
        <h3 style="margin-top:32px">Kesimpulan</h3>
        <p style="font-size:20px"><strong>{{ Klinik::labelHasil($konsultasi->hasil) }}</strong></p>
        <p>@include('partials.badge-urgensi', ['urgensi' => $konsultasi->tingkat_urgensi])</p>
    </section>
    <section class="card">
        <h2 style="font-size:24px">Jejak Forward Chaining</h2>
        <ol class="trace-list">
            @foreach ($konsultasi->rulesTerpicu as $rule)
                <li>
                    <span class="mono">{{ $rule->kode_rule }}</span>
                    <span class="small muted">prioritas {{ $rule->prioritas }} ·
                        {{ $rule->kondisis->map(fn ($k) => $k->tipe === 'gejala' ? $k->gejala?->kode_gejala : $k->kode_fakta)->join(' + ') }}
                        → {{ $rule->tipe_hasil === 'fakta' ? $rule->kode_fakta_hasil : Klinik::labelHasilSingkat($rule->keputusan) }}
                    </span><br>{{ $rule->penjelasan }}
                </li>
            @endforeach
        </ol>
        <h3 style="margin-top:32px">Janji temu</h3>
        @forelse ($konsultasi->janjiTemus as $janji)
            <div class="context-card" style="margin-bottom:12px">
                <strong>{{ $janji->tanggal->translatedFormat('d F Y') }} · {{ substr($janji->jam_mulai,0,5) }} WIB</strong>
                <div style="margin-top:8px">@include('partials.badge-status', ['status' => $janji->status])</div>
                @if ($janji->lokasi_gigi)<div class="small muted">Lokasi: {{ $janji->lokasi_gigi }}</div>@endif
                @if ($janji->alergi_obat)<div class="small muted">Alergi: {{ $janji->alergi_obat }}</div>@endif
                @if ($janji->penyakit_penyerta)<div class="small muted">Penyakit penyerta: {{ $janji->penyakit_penyerta }}</div>@endif
            </div>
        @empty
            <p class="muted">Belum ada janji temu.</p>
        @endforelse
    </section>
</div>
@endsection
