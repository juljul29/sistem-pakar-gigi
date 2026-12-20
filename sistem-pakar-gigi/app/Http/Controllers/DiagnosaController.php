<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gejala;
use App\Models\Rule;

class DiagnosaController extends Controller
{
    public function proses(Request $request)
    {
        $gejalaDipilih = $request->input('gejala', []);
        $nama = $request->input('nama');
        $no_hp = $request->input('no_hp');
        $alamat = $request->input('alamat');

        if (empty($gejalaDipilih)) {
            return redirect('/konsultasi')->with('error', 'Pilih minimal satu gejala!');
        }

        // 1. Ambil semua rule dari database
        $rules = Rule::all();

        // 2. Proses Forward Chaining
        $hasil = [];
        foreach ($rules as $rule) {
            if (in_array($rule->gejala_id, $gejalaDipilih)) {
                $hasil[$rule->hasil_keputusan] = ($hasil[$rule->hasil_keputusan] ?? 0) + 1;
            }
        }

        // 3. Tentukan keputusan akhir (suara terbanyak)
        $keputusanAkhir = 'Tidak dapat ditentukan';
        if (!empty($hasil)) {
            arsort($hasil);
            $keputusanAkhir = array_key_first($hasil);
        }

        // 4. Ambil detail gejala yang dipilih
        $detailGejala = Gejala::whereIn('kode_gejala', $gejalaDipilih)->get();

        return view('hasil', compact('keputusanAkhir', 'detailGejala', 'nama', 'no_hp', 'alamat'));
    }
}
