<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GejalaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('gejalas')->insert([
            ['kode_gejala' => 'G01', 'nama_gejala' => 'Gigi ngilu saat minum air dingin/panas', 'created_at' => now(), 'updated_at' => now()],
            ['kode_gejala' => 'G02', 'nama_gejala' => 'Gigi terasa nyeri saat mengunyah makanan keras', 'created_at' => now(), 'updated_at' => now()],
            ['kode_gejala' => 'G03', 'nama_gejala' => 'Lubang gigi terlihat besar dan dalam', 'created_at' => now(), 'updated_at' => now()],
            ['kode_gejala' => 'G04', 'nama_gejala' => 'Gusi bengkak atau ada benjolan bernanah', 'created_at' => now(), 'updated_at' => now()],
            ['kode_gejala' => 'G05', 'nama_gejala' => 'Sakit gigi berdenyut dan terasa hingga ke kepala', 'created_at' => now(), 'updated_at' => now()],
            ['kode_gejala' => 'G06', 'nama_gejala' => 'Gigi sudah tinggal sisa akar saja', 'created_at' => now(), 'updated_at' => now()],
            ['kode_gejala' => 'G07', 'nama_gejala' => 'Gigi goyang karena gusi menyusut', 'created_at' => now(), 'updated_at' => now()],
            ['kode_gejala' => 'G08', 'nama_gejala' => 'Gigi berlubang tapi tidak terasa sakit', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
