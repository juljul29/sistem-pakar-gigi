<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method === 'PUT') @method('PUT') @endif
    @php $id = $rule?->id ?? 'baru'; @endphp
    <div class="grid-2">
        <div class="field"><label for="kode_rule-{{ $id }}">Kode rule</label>
            <input class="input mono" id="kode_rule-{{ $id }}" name="kode_rule" value="{{ $rule?->kode_rule }}" required placeholder="R09"></div>
        <div class="field"><label for="prioritas-{{ $id }}">Prioritas</label>
            <input class="input" id="prioritas-{{ $id }}" name="prioritas" type="number" min="0" max="999" value="{{ $rule?->prioritas ?? 10 }}" required></div>
    </div>
    <fieldset style="border:1px solid var(--border);border-radius:8px;padding:16px;margin:0 0 16px">
        <legend style="font-weight:650;padding:0 8px">Kondisi gejala (AND)</legend>
        <div class="gejala-grid">
            @foreach ($gejalas as $gejala)
                <label style="display:flex;gap:8px;align-items:flex-start">
                    <input type="checkbox" name="gejala_ids[]" value="{{ $gejala->id }}"
                        {{ $rule && $rule->kondisis->where('gejala_id', $gejala->id)->isNotEmpty() ? 'checked' : '' }}>
                    <span><span class="mono">{{ $gejala->kode_gejala }}</span> {{ $gejala->nama_gejala }}</span>
                </label>
            @endforeach
        </div>
        <div class="field" style="margin-top:16px">
            <label for="fakta-kondisi-{{ $id }}">Kondisi fakta turunan (pisahkan koma)</label>
            <input class="input mono" id="fakta-kondisi-{{ $id }}" name="kode_fakta_kondisi"
                value="{{ $rule ? $rule->kondisis->where('tipe','fakta')->pluck('kode_fakta')->join(', ') : '' }}"
                placeholder="INFEKSI_BERAT">
        </div>
    </fieldset>
    <div class="grid-2">
        <div class="field"><label for="tipe_hasil-{{ $id }}">Tipe hasil</label>
            <select class="input" id="tipe_hasil-{{ $id }}" name="tipe_hasil">
                <option value="keputusan" {{ ($rule?->tipe_hasil ?? 'keputusan') === 'keputusan' ? 'selected' : '' }}>Keputusan akhir</option>
                <option value="fakta" {{ ($rule?->tipe_hasil ?? '') === 'fakta' ? 'selected' : '' }}>Fakta turunan</option>
            </select></div>
        <div class="field"><label for="keputusan-{{ $id }}">Keputusan</label>
            <select class="input" id="keputusan-{{ $id }}" name="keputusan">
                <option value="penambalan" {{ ($rule?->keputusan ?? '') === 'penambalan' ? 'selected' : '' }}>Penambalan</option>
                <option value="pencabutan" {{ ($rule?->keputusan ?? '') === 'pencabutan' ? 'selected' : '' }}>Pencabutan</option>
            </select></div>
    </div>
    <div class="field"><label for="kode_fakta_hasil-{{ $id }}">Kode fakta hasil (bila tipe fakta)</label>
        <input class="input mono" id="kode_fakta_hasil-{{ $id }}" name="kode_fakta_hasil" value="{{ $rule?->kode_fakta_hasil }}" placeholder="INFEKSI_BERAT"></div>
    <div class="field"><label for="penjelasan-{{ $id }}">Penjelasan untuk pasien</label>
        <textarea class="input" id="penjelasan-{{ $id }}" name="penjelasan" rows="3" required>{{ $rule?->penjelasan }}</textarea></div>
    <div style="display:flex;gap:12px">
        <button class="btn" type="submit">Simpan rule</button>
        @if ($rule)<button class="btn secondary" type="button" data-close>Batal</button>@endif
    </div>
</form>
