<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RuleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('rules')->insert([
            // Aturan Penambalan (Restorasi)
            ['kode_rule' => 'R01', 'gejala_id' => 'G01', 'hasil_keputusan' => 'Penambalan', 'created_at' => now(), 'updated_at' => now()],
            ['kode_rule' => 'R02', 'gejala_id' => 'G02', 'hasil_keputusan' => 'Penambalan', 'created_at' => now(), 'updated_at' => now()],
            ['kode_rule' => 'R03', 'gejala_id' => 'G03', 'hasil_keputusan' => 'Penambalan', 'created_at' => now(), 'updated_at' => now()],

            // Aturan Pencabutan (Ekstraksi)
            ['kode_rule' => 'R04', 'gejala_id' => 'G04', 'hasil_keputusan' => 'Pencabutan', 'created_at' => now(), 'updated_at' => now()],
            ['kode_rule' => 'R05', 'gejala_id' => 'G05', 'hasil_keputusan' => 'Pencabutan', 'created_at' => now(), 'updated_at' => now()],
            ['kode_rule' => 'R06', 'gejala_id' => 'G06', 'hasil_keputusan' => 'Pencabutan', 'created_at' => now(), 'updated_at' => now()],
            ['kode_rule' => 'R07', 'gejala_id' => 'G07', 'hasil_keputusan' => 'Pencabutan', 'created_at' => now(), 'updated_at' => now()],

            // Aturan khusus karies tanpa rasa sakit
            ['kode_rule' => 'R08', 'gejala_id' => 'G08', 'hasil_keputusan' => 'Penambalan', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
