@extends('layouts.admin')
@section('title', 'Rules')
@section('content')
@php use App\Support\Klinik; @endphp
<div class="admin-head"><h1 style="font-size:34px;margin:0">Rules Forward Chaining</h1></div>
<p class="muted">Semua kondisi dalam satu rule adalah AND. Rule dapat menghasilkan fakta turunan atau keputusan akhir. Rule yang sudah dipakai tidak dihapus — nonaktifkan saja. Aturan awal menunggu validasi final drg. Margareth.</p>
<div class="table-wrap" style="margin-bottom:32px">
<table>
    <thead><tr><th>Kode</th><th>Jika (AND)</th><th>Maka</th><th>Prioritas</th><th>Aktif</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($rules as $rule)
        <tr>
            <td class="mono">{{ $rule->kode_rule }}</td>
            <td>{{ $rule->kondisis->map(fn ($k) => $k->tipe === 'gejala' ? $k->gejala?->kode_gejala : $k->kode_fakta)->join(' + ') }}</td>
            <td>{{ $rule->tipe_hasil === 'fakta' ? 'Fakta '.$rule->kode_fakta_hasil : Klinik::labelHasilSingkat($rule->keputusan) }}</td>
            <td class="mono">{{ $rule->prioritas }}</td>
            <td>@if ($rule->is_active)<span class="badge hijau">Aktif</span>@else<span class="badge abu">Nonaktif</span>@endif</td>
            <td style="white-space:nowrap">
                <button class="btn small secondary" type="button" data-confirm-dialog="edit-rule-{{ $rule->id }}">Ubah</button>
                <form method="POST" action="{{ route('admin.rules.toggle', $rule) }}" style="display:inline">
                    @csrf <button class="btn small secondary" type="submit">{{ $rule->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                </form>
            </td>
        </tr>
        <dialog id="edit-rule-{{ $rule->id }}" aria-label="Ubah rule {{ $rule->kode_rule }}" style="max-width:640px">
            <h3>Ubah rule {{ $rule->kode_rule }}</h3>
            @include('admin.partials-form-rule', ['rule' => $rule, 'gejalas' => $gejalas, 'action' => route('admin.rules.update', $rule), 'method' => 'PUT'])
        </dialog>
    @endforeach
    </tbody>
</table>
</div>
<section class="card" style="max-width:720px">
    <h2 style="font-size:24px">Tambah rule</h2>
    @include('admin.partials-form-rule', ['rule' => null, 'gejalas' => $gejalas, 'action' => route('admin.rules.store'), 'method' => 'POST'])
</section>
@endsection
