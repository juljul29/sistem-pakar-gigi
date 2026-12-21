<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Gejala;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GejalaController extends Controller
{
    public function index() { return view('admin.gejala', ['gejalas'=>Gejala::orderBy('kode_gejala')->get()]); }
    public function store(Request $request)
    {
        Gejala::create($this->validasi($request));
        return back()->with('sukses','Gejala ditambahkan.');
    }
    public function update(Request $request, Gejala $gejala)
    {
        $gejala->update($this->validasi($request, $gejala));
        return back()->with('sukses','Gejala diperbarui.');
    }
    public function toggle(Gejala $gejala)
    {
        $gejala->update(['is_active'=>!$gejala->is_active]);
        return back()->with('sukses', $gejala->is_active ? 'Gejala diaktifkan.' : 'Gejala dinonaktifkan (tidak dihapus).');
    }
    private function validasi(Request $request, ?Gejala $gejala = null): array
    {
        $data = $request->validate([
            'kode_gejala'=>['required','string','max:10', Rule::unique('gejalas','kode_gejala')->ignore($gejala?->id)],
            'nama_gejala'=>['required','string','max:255'],
            'is_red_flag'=>['nullable','boolean'],
            'is_active'=>['nullable','boolean'],
        ]);
        $data['kode_gejala'] = strtoupper($data['kode_gejala']);
        $data['is_red_flag'] = $request->boolean('is_red_flag');
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;
        return $data;
    }
}
