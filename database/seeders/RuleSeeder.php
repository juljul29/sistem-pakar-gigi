<?php

namespace Database\Seeders;

use App\Models\Gejala;
use App\Models\Rule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RuleSeeder extends Seeder
{
    public function run(): void
    {
        // Aturan awal dari brief client; finalnya wajib divalidasi drg. Margareth.
        $rules = [
            // kode, kondisi [tipe, nilai], tipe_hasil, hasil, prioritas, penjelasan
            ['R01', [['gejala', 'G01'], ['gejala', 'G02']], 'keputusan', 'penambalan', 10,
                'Ngilu saat dingin/panas disertai nyeri kunyah menandakan gigi masih layak dipertahankan dengan penambalan.'],
            ['R02', [['gejala', 'G03']], 'keputusan', 'penambalan', 10,
                'Lubang besar dan dalam masih dapat ditangani dengan penambalan selama struktur gigi cukup.'],
            ['R03', [['gejala', 'G08']], 'keputusan', 'penambalan', 10,
                'Gigi berlubang tanpa rasa sakit sebaiknya segera ditambal sebelum kerusakan meluas.'],
            ['R04', [['gejala', 'G04'], ['gejala', 'G05']], 'fakta', 'INFEKSI_BERAT', 50,
                'Gusi bengkak/bernanah disertai sakit berdenyut menandakan infeksi berat pada gigi.'],
            ['R05', [['fakta', 'INFEKSI_BERAT']], 'keputusan', 'pencabutan', 90,
                'Infeksi berat membuat gigi tidak layak dipertahankan dan disarankan pencabutan.'],
            ['R06', [['gejala', 'G06']], 'keputusan', 'pencabutan', 90,
                'Gigi yang tinggal sisa akar tidak dapat ditambal dan disarankan pencabutan.'],
            ['R07', [['gejala', 'G07']], 'keputusan', 'pencabutan', 80,
                'Gigi goyang karena gusi menyusut menandakan penyangga gigi sudah rusak.'],
            ['R08', [['gejala', 'G04']], 'keputusan', 'pencabutan', 70,
                'Gusi bengkak atau benjolan bernanah menandakan infeksi yang membuat gigi sulit dipertahankan.'],
        ];

        DB::transaction(function () use ($rules) {
            foreach ($rules as [$kode, $kondisis, $tipeHasil, $hasil, $prioritas, $penjelasan]) {
                $rule = Rule::updateOrCreate(
                    ['kode_rule' => $kode],
                    [
                        'tipe_hasil' => $tipeHasil,
                        'kode_fakta_hasil' => $tipeHasil === 'fakta' ? $hasil : null,
                        'keputusan' => $tipeHasil === 'keputusan' ? $hasil : null,
                        'prioritas' => $prioritas,
                        'penjelasan' => $penjelasan,
                        'is_active' => true,
                    ],
                );

                $rule->kondisis()->delete();
                foreach ($kondisis as [$tipe, $nilai]) {
                    $rule->kondisis()->create([
                        'tipe' => $tipe,
                        'gejala_id' => $tipe === 'gejala'
                            ? Gejala::where('kode_gejala', $nilai)->value('id')
                            : null,
                        'kode_fakta' => $tipe === 'fakta' ? $nilai : null,
                    ]);
                }
            }
        });
    }
}
