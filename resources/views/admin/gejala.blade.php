@extends('layouts.admin')
@section('title', 'Gejala')
@section('content')
<div class="admin-head"><h1 style="font-size:34px;margin:0">Gejala</h1></div>
<p class="muted">Master gejala untuk kuesioner pasien. Gejala yang sudah dipakai tidak dihapus — nonaktifkan saja.</p>
<div class="table-wrap" style="margin-bottom:32px">
<table>
    <thead><tr><th>Kode</th><th>Nama gejala</th><th>Tanda bahaya</th><th>Aktif</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($gejalas as $gejala)
        <tr>
            <td class="mono">{{ $gejala->kode_gejala }}</td>
            <td>{{ $gejala->nama_gejala }}</td>
            <td>@if ($gejala->is_red_flag)<span class="badge merah">Tanda bahaya</span>@else<span class="muted">—</span>@endif</td>
            <td>@if ($gejala->is_active)<span class="badge hijau">Aktif</span>@else<span class="badge abu">Nonaktif</span>@endif</td>
            <td style="white-space:nowrap">
                <button class="btn small secondary" type="button" data-confirm-dialog="edit-gejala-{{ $gejala->id }}">Ubah</button>
                <form method="POST" action="{{ route('admin.gejala.toggle', $gejala) }}" style="display:inline">
                    @csrf <button class="btn small secondary" type="submit">{{ $gejala->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                </form>
            </td>
        </tr>
        <dialog id="edit-gejala-{{ $gejala->id }}" aria-label="Ubah gejala {{ $gejala->kode_gejala }}">
            <h3>Ubah gejala {{ $gejala->kode_gejala }}</h3>
            <form method="POST" action="{{ route('admin.gejala.update', $gejala) }}">
                @csrf @method('PUT')
                <div class="field"><label for="kode-{{ $gejala->id }}">Kode</label>
                    <input class="input mono" id="kode-{{ $gejala->id }}" name="kode_gejala" value="{{ $gejala->kode_gejala }}" required></div>
                <div class="field"><label for="nama-{{ $gejala->id }}">Nama gejala</label>
                    <input class="input" id="nama-{{ $gejala->id }}" name="nama_gejala" value="{{ $gejala->nama_gejala }}" required></div>
                <label style="display:flex;gap:8px;margin-bottom:8px"><input type="checkbox" name="is_red_flag" value="1" {{ $gejala->is_red_flag ? 'checked' : '' }}> Tanda bahaya (red flag)</label>
                <label style="display:flex;gap:8px;margin-bottom:24px"><input type="checkbox" name="is_active" value="1" {{ $gejala->is_active ? 'checked' : '' }}> Aktif di kuesioner</label>
                <div style="display:flex;gap:12px"><button class="btn" type="submit">Simpan</button>
                <button class="btn secondary" type="button" data-close>Batal</button></div>
            </form>
        </dialog>
    @endforeach
    </tbody>
</table>
</div>
<section class="card" style="max-width:640px">
    <h2 style="font-size:24px">Tambah gejala</h2>
    <form method="POST" action="{{ route('admin.gejala.store') }}">
        @csrf
        <div class="field"><label for="kode_baru">Kode</label><input class="input mono" id="kode_baru" name="kode_gejala" required placeholder="G09"></div>
        <div class="field"><label for="nama_baru">Nama gejala</label><input class="input" id="nama_baru" name="nama_gejala" required placeholder="Tulis dengan bahasa pasien"></div>
        <label style="display:flex;gap:8px;margin-bottom:24px"><input type="checkbox" name="is_red_flag" value="1"> Tanda bahaya (red flag)</label>
        <input type="hidden" name="is_active" value="1">
        <button class="btn" type="submit">Tambah gejala</button>
    </form>
</section>
@endsection
