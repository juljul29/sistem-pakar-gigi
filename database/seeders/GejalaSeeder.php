<?php

namespace Database\Seeders;

use App\Models\Gejala;
use Illuminate\Database\Seeder;

class GejalaSeeder extends Seeder
{
    public function run(): void
    {
        $gejalas = [
            ['G01', 'Gigi ngilu saat minum air dingin/panas', false],
            ['G02', 'Gigi terasa nyeri saat mengunyah makanan keras', false],
            ['G03', 'Lubang gigi terlihat besar dan dalam', false],
            ['G04', 'Gusi bengkak atau ada benjolan bernanah', true],
            ['G05', 'Sakit gigi berdenyut dan terasa hingga ke kepala', true],
            ['G06', 'Gigi sudah tinggal sisa akar saja', true],
            ['G07', 'Gigi goyang karena gusi menyusut', true],
            ['G08', 'Gigi berlubang tapi tidak terasa sakit', false],
        ];

        foreach ($gejalas as [$kode, $nama, $redFlag]) {
            Gejala::updateOrCreate(
                ['kode_gejala' => $kode],
                ['nama_gejala' => $nama, 'is_red_flag' => $redFlag, 'is_active' => true],
            );
        }
    }
}
