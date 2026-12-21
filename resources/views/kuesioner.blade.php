@extends('layouts.pasien')
@section('title', 'Pilih Gejala')
@section('content')
<div class="flow-wrap">
    <div class="thread">
        <div class="bubble asisten">
            <div class="who">Asisten screening</div>
            Halo {{ $pasien['nama'] }}, gejala apa yang Anda rasakan? Pilih semua yang sesuai — bila ragu, pilih yang paling mendekati. Dokter akan memeriksa ulang saat kunjungan.
        </div>
        <div class="context-card">
            <strong class="small">Data diri Anda</strong>
            <div class="small muted" style="margin-top:8px">{{ $pasien['nama'] }} · {{ $pasien['no_hp'] }} · {{ $pasien['alamat'] }}</div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert error" role="alert" style="margin-top:24px">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('diagnosa.proses') }}" style="margin-top:32px">
        @csrf
        <input type="hidden" name="nama" value="{{ $pasien['nama'] }}">
        <input type="hidden" name="no_hp" value="{{ $pasien['no_hp'] }}">
        <input type="hidden" name="alamat" value="{{ $pasien['alamat'] }}">

        @foreach ($kelompok as $namaGrup => $gejalas)
            <fieldset style="border:none;padding:0;margin:0 0 32px">
                <legend><h3>{{ $namaGrup }}</h3></legend>
                <div class="gejala-grid">
                    @foreach ($gejalas as $gejala)
                        <label class="gejala-option">
                            <input type="checkbox" name="gejala[]" value="{{ $gejala->kode_gejala }}"
                                {{ in_array($gejala->kode_gejala, old('gejala', [])) ? 'checked' : '' }}>
                            <span>
                                {{ $gejala->nama_gejala }}
                                <span class="small muted" style="display:block">
                                    <span class="mono">{{ $gejala->kode_gejala }}</span>
                                    @if ($gejala->is_red_flag) · <span class="badge merah">Perlu perhatian</span> @endif
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endforeach

        <div class="sticky-bar">
            <div class="sticky-inner">
                <span id="gejala-counter" aria-live="polite" class="muted">Belum ada gejala dipilih</span>
                <button class="btn" id="btn-hasil" type="submit" disabled>Lihat hasil screening</button>
            </div>
        </div>
    </form>
    <p class="small muted">Hasil langsung tersimpan dengan kode registrasi. Simpan kode itu untuk mengajukan jadwal dan mengecek status.</p>
</div>
@endsection
