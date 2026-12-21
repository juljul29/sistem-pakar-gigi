<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Gejala;
use App\Models\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule as ValidationRule;

class RuleController extends Controller
{
    public function index()
    {
        return view('admin.rules', [
            'rules'=>Rule::with('kondisis.gejala')->orderBy('kode_rule')->get(),
            'gejalas'=>Gejala::orderBy('kode_gejala')->get(),
        ]);
    }
    public function store(Request $request) { $this->simpan($request); return back()->with('sukses','Rule ditambahkan.'); }
    public function update(Request $request, Rule $rule) { $this->simpan($request, $rule); return back()->with('sukses','Rule diperbarui.'); }
    public function toggle(Rule $rule)
    {
        $rule->update(['is_active'=>!$rule->is_active]);
        return back()->with('sukses', $rule->is_active ? 'Rule diaktifkan.' : 'Rule dinonaktifkan (tidak dihapus).');
    }
    private function simpan(Request $request, ?Rule $rule = null): void
    {
        $data = $request->validate([
            'kode_rule'=>['required','string','max:10', ValidationRule::unique('rules','kode_rule')->ignore($rule?->id)],
            'tipe_hasil'=>['required','in:fakta,keputusan'],
            'kode_fakta_hasil'=>['nullable','string','max:30','required_if:tipe_hasil,fakta'],
            'keputusan'=>['nullable','in:penambalan,pencabutan','required_if:tipe_hasil,keputusan'],
            'prioritas'=>['required','integer','min:0','max:999'],
            'penjelasan'=>['required','string'],
            'gejala_ids'=>['nullable','array'],
            'gejala_ids.*'=>['exists:gejalas,id'],
            'kode_fakta_kondisi'=>['nullable','string','max:255'],
        ]);
        DB::transaction(function () use ($data, $request, $rule) {
            $isi = [
                'kode_rule'=>strtoupper($data['kode_rule']),
                'tipe_hasil'=>$data['tipe_hasil'],
                'kode_fakta_hasil'=>$data['tipe_hasil']==='fakta' ? strtoupper($data['kode_fakta_hasil']) : null,
                'keputusan'=>$data['tipe_hasil']==='keputusan' ? $data['keputusan'] : null,
                'prioritas'=>$data['prioritas'],
                'penjelasan'=>$data['penjelasan'],
                'is_active'=>$rule?->is_active ?? true,
            ];
            $rule = $rule ? tap($rule)->update($isi) : Rule::create($isi);
            $rule->kondisis()->delete();
            foreach ($data['gejala_ids'] ?? [] as $gejalaId) {
                $rule->kondisis()->create(['tipe'=>'gejala','gejala_id'=>$gejalaId]);
            }
            foreach (array_filter(array_map('trim', explode(',', $data['kode_fakta_kondisi'] ?? ''))) as $fakta) {
                $rule->kondisis()->create(['tipe'=>'fakta','kode_fakta'=>strtoupper($fakta)]);
            }
        });
    }
}
