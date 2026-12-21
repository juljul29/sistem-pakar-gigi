<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Services\ForwardChainingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule as ValidationRule;

class DiagnosaController extends Controller
{
    public function proses(Request $request, ForwardChainingService $forwardChaining)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
            'gejala' => ['required', 'array', 'min:1'],
            'gejala.*' => [ValidationRule::exists('gejalas', 'kode_gejala')->where('is_active', true)],
        ], [
            'gejala.required' => 'Pilih minimal satu gejala!',
        ]);

        $gejalaTerpilih = Gejala::whereIn('kode_gejala', $data['gejala'])
            ->orderBy('kode_gejala')
            ->get();
        $inferensi = $forwardChaining->proses($gejalaTerpilih);
        $noHp = $this->normalisasiNoHp($data['no_hp']);

        $konsultasi = DB::transaction(function () use ($data, $noHp, $gejalaTerpilih, $inferensi) {
            $konsultasi = Konsultasi::create([
                'kode_registrasi' => $this->buatKodeRegistrasi(),
                'nama' => $data['nama'],
                'no_hp' => $noHp,
                'alamat' => $data['alamat'],
                'hasil' => $inferensi['hasil'],
                'tingkat_urgensi' => $inferensi['tingkat_urgensi'],
            ]);

            $konsultasi->gejalas()->attach($gejalaTerpilih->pluck('id'));
            foreach ($inferensi['rules_terpicu']->values() as $index => $rule) {
                $konsultasi->rulesTerpicu()->attach($rule->id, [
                    'urutan_terpicu' => $index + 1,
                ]);
            }

            return $konsultasi;
        });

        session(['konsultasi_id' => $konsultasi->id]);

        return redirect()->route('hasil', $konsultasi->kode_registrasi);
    }

    private function normalisasiNoHp(string $noHp): string
    {
        $angka = preg_replace('/\D+/', '', $noHp);

        return str_starts_with($angka, '0') ? '62'.substr($angka, 1) : $angka;
    }

    private function buatKodeRegistrasi(): string
    {
        do {
            $kode = 'REG-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
        } while (Konsultasi::where('kode_registrasi', $kode)->exists());

        return $kode;
    }
}
