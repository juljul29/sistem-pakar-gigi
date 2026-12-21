<?php

namespace Tests\Feature;

use Database\Seeders\GejalaSeeder;
use Database\Seeders\RuleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DiagnosaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([GejalaSeeder::class, RuleSeeder::class]);
    }

    public function test_tabel_mvp_terbentuk(): void
    {
        foreach ([
            'users', 'gejalas', 'rules', 'rule_kondisis', 'konsultasis',
            'konsultasi_gejala', 'konsultasi_rules', 'janji_temus',
        ] as $tabel) {
            $this->assertTrue(Schema::hasTable($tabel), "Tabel {$tabel} tidak ada");
        }
    }

    public function test_ngilu_dan_nyeri_kunyah_hasilnya_penambalan(): void
    {
        $this->followingRedirects()->post('/proses-diagnosa', $this->payload(['G01', 'G02']))
            ->assertOk()
            ->assertSee('Gigi masih dapat ditambal');

        $this->assertDatabaseHas('konsultasis', [
            'hasil' => 'penambalan',
            'tingkat_urgensi' => 'hijau',
            'no_hp' => '6281234567890',
        ]);
    }

    public function test_abses_dan_berdenyut_hasilnya_pencabutan_via_fakta_turunan(): void
    {
        $this->followingRedirects()->post('/proses-diagnosa', $this->payload(['G04', 'G05']))
            ->assertOk()
            ->assertSee('Gigi disarankan dicabut');

        $this->assertDatabaseHas('konsultasis', [
            'hasil' => 'pencabutan',
            'tingkat_urgensi' => 'merah',
        ]);
        // R04 (fakta INFEKSI_BERAT) lalu R05 (keputusan) ikut tercatat di jejak.
        $this->assertDatabaseCount('konsultasi_rules', 3);
    }

    public function test_gejala_campuran_red_flag_mengalahkan_penambalan(): void
    {
        $this->followingRedirects()->post('/proses-diagnosa', $this->payload(['G01', 'G02', 'G04', 'G05']))
            ->assertOk()
            ->assertSee('Gigi disarankan dicabut');

        $this->assertDatabaseHas('konsultasis', ['hasil' => 'pencabutan']);
    }

    public function test_tanpa_gejala_ditolak(): void
    {
        $this->post('/proses-diagnosa', $this->payload([]))
            ->assertSessionHasErrors('gejala');
    }




    private function payload(array $gejala): array
    {
        return [
            'nama' => 'Pasien Uji',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Uji No. 1',
            'gejala' => $gejala,
        ];
    }
}
