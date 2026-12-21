@extends('layouts.pasien')
@section('title', 'Hasil Screening')
@section('content')
@php use App\Support\Klinik; @endphp
<div class="flow-wrap">
    <div class="thread">
        <div class="bubble asisten">
            <div class="who">Asisten screening</div>
            Terima kasih, {{ $konsultasi->nama }}. Berikut rekomendasi awal dari gejala yang Anda pilih.
        </div>
    </div>

    <article class="card" style="margin-top:32px">
        <span class="small muted">Rekomendasi awal</span>
        <h1 style="font-size:40px;margin-top:8px">{{ Klinik::labelHasil($konsultasi->hasil) }}</h1>
        <p style="font-size:18px">{{ Klinik::penjelasanHasil($konsultasi) }}</p>
        <div class="chip-row">
            @include('partials.badge-urgensi', ['urgensi' => $konsultasi->tingkat_urgensi])
            <span class="chip">Kode registrasi <span class="mono">{{ $konsultasi->kode_registrasi }}</span></span>
        </div>
        @if ($konsultasi->tingkat_urgensi === 'merah')
            <div class="alert error" role="alert">
                <strong>Segera periksa.</strong> Pilih jadwal terdekat. Bila nyeri atau bengkak memburuk, hubungi klinik lewat WhatsApp dan jangan menunggu jadwal.
            </div>
        @endif
        <h3>Langkah berikutnya</h3>
        <p class="muted">Ajukan jadwal pemeriksaan di bawah ini. Klinik akan mengonfirmasi lewat WhatsApp ke {{ $konsultasi->no_hp }}.</p>

        <details class="trace">
            <summary>Lihat alasan rekomendasi</summary>
            <p class="small muted" style="margin-top:12px">Gejala yang Anda pilih:
                {{ $konsultasi->gejalas->map(fn ($g) => $g->kode_gejala.' '.$g->nama_gejala)->join('; ') }}.
            </p>
            <ol class="trace-list">
                @foreach ($konsultasi->rulesTerpicu as $rule)
                    <li>
                        <span class="mono">{{ $rule->kode_rule }}</span>
                        <span class="small muted">(prioritas {{ $rule->prioritas }})</span><br>
                        {{ $rule->penjelasan }}
                    </li>
                @endforeach
            </ol>
            <p class="small muted" style="margin-top:16px">Jejak Forward Chaining ini menunjukkan aturan klinik yang terpicu dari gejala Anda. Ini rekomendasi awal, bukan diagnosis final.</p>
        </details>
        <p style="margin-top:24px">
            <a class="btn secondary small" href="{{ route('cetak', $konsultasi->kode_registrasi) }}" target="_blank" rel="noopener">Cetak hasil</a>
        </p>
    </article>

    <section class="card" style="margin-top:24px" aria-labelledby="judul-janji">
        <h2 id="judul-janji" style="font-size:28px">Ajukan jadwal pemeriksaan</h2>
        @if ($janjiAktif)
            <div class="alert success" role="status">
                Anda sudah punya janji aktif: <strong>{{ $janjiAktif->tanggal->translatedFormat('l, d F Y') }} pukul {{ substr($janjiAktif->jam_mulai,0,5) }} WIB</strong>
                — @include('partials.badge-status', ['status' => $janjiAktif->status])
            </div>
            <a class="btn" href="{{ route('terkirim', $konsultasi->kode_registrasi) }}">Lihat pengajuan</a>
        @else
            @if ($errors->any())<div class="alert error" role="alert">{{ $errors->first() }}</div>@endif
            <div class="day-strip" role="navigation" aria-label="Pilih tanggal">
                @foreach ($tanggalList as $tgl)
                    <a class="day-chip {{ $tgl->isSameDay($tanggalDipilih) ? 'active' : '' }}"
                       href="{{ route('hasil', [$konsultasi->kode_registrasi, 'tanggal' => $tgl->toDateString()]) }}">
                        {{ $tgl->translatedFormat('D') }}<small>{{ $tgl->translatedFormat('d M') }}</small>
                    </a>
                @endforeach
            </div>
            <form method="POST" action="{{ route('janji.store', $konsultasi->kode_registrasi) }}" style="margin-top:24px">
                @csrf
                <input type="hidden" name="tanggal" value="{{ $tanggalDipilih->toDateString() }}">
                <div class="field">
                    <label id="label-jam">Jam tersedia — {{ $tanggalDipilih->translatedFormat('l, d F Y') }}</label>
                    <div class="slot-grid" role="radiogroup" aria-labelledby="label-jam">
                        @foreach ($slotList as $slot)
                            <label class="slot">
                                <input type="radio" name="jam_mulai" value="{{ $slot['jam'] }}"
                                    {{ $slot['status'] !== 'tersedia' ? 'disabled' : '' }}
                                    {{ old('jam_mulai') === $slot['jam'] ? 'checked' : '' }}>
                                <span>{{ str_replace(':', '.', $slot['jam']) }}
                                    <small>{{ ['tersedia'=>'Tersedia','penuh'=>'Penuh','libur'=>'Libur','lewat'=>'Sudah lewat'][$slot['status']] }}</small>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('jam_mulai')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="grid-2">
                    <div class="field">
                        <label for="lokasi_gigi">Lokasi gigi yang sakit</label>
                        <input class="input" id="lokasi_gigi" name="lokasi_gigi" value="{{ old('lokasi_gigi') }}" placeholder="Contoh: geraham kanan bawah">
                    </div>
                    <div class="field">
                        <label for="alergi_obat">Alergi obat</label>
                        <input class="input" id="alergi_obat" name="alergi_obat" value="{{ old('alergi_obat') }}" placeholder="Kosongkan bila tidak ada">
                    </div>
                </div>
                <div class="field">
                    <label for="penyakit_penyerta">Penyakit penyerta</label>
                    <input class="input" id="penyakit_penyerta" name="penyakit_penyerta" value="{{ old('penyakit_penyerta') }}" placeholder="Contoh: diabetes, hipertensi — kosongkan bila tidak ada">
                </div>
                <button class="btn" id="btn-janji" type="submit" disabled
                    data-tanggal-label="{{ $tanggalDipilih->translatedFormat('l, d M') }}">Pilih jam terlebih dahulu</button>
                <p class="small muted" style="margin-top:12px">Pengajuan belum berarti jadwal pasti. Klinik mengonfirmasi lewat WhatsApp.</p>
            </form>
        @endif
    </section>

    <section style="margin-top:40px">
        <h2 style="font-size:28px">Sebelum Anda datang</h2>
        <ul class="check-list">
            <li>Bawa kode registrasi <span class="mono">{{ $konsultasi->kode_registrasi }}</span></li>
            <li>Catat obat yang sedang diminum dan alergi obat</li>
            <li>Sikat gigi sebelum berangkat</li>
            <li>Datang sesuai jam janji yang dikonfirmasi</li>
        </ul>
    </section>
</div>
@endsection
