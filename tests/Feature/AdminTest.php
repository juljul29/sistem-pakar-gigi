<?php
namespace Tests\Feature;
use App\Models\Gejala;
use App\Models\JanjiTemu;
use App\Models\Konsultasi;
use App\Models\Rule;
use App\Models\User;
use Database\Seeders\GejalaSeeder;
use Database\Seeders\RuleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;
    private User $admin;
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([GejalaSeeder::class, RuleSeeder::class]);
        $this->admin = User::factory()->create(['email'=>'admin@klinik.test']);
    }

    public function test_tamu_diarahkan_ke_login_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/janji-temu')->assertRedirect(route('admin.login'));
    }

    public function test_login_dan_dashboard(): void
    {
        $this->post(route('admin.login.proses'), ['email'=>'admin@klinik.test','password'=>'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Janji yang perlu dikonfirmasi');
    }

    public function test_crud_gejala_dan_nonaktifkan(): void
    {
        $this->actingAs($this->admin);
        $this->post(route('admin.gejala.store'), [
            'kode_gejala'=>'G09','nama_gejala'=>'Gigi sensitif terhadap manis','is_active'=>1,
        ])->assertRedirect();
        $gejala = Gejala::where('kode_gejala','G09')->firstOrFail();
        $this->post(route('admin.gejala.toggle', $gejala));
        $this->assertFalse($gejala->fresh()->is_active);
        $this->assertDatabaseHas('gejalas', ['kode_gejala'=>'G09']); // tidak dihapus
    }

    public function test_crud_rule_dengan_kondisi_and(): void
    {
        $this->actingAs($this->admin);
        $g1 = Gejala::where('kode_gejala','G01')->first();
        $this->post(route('admin.rules.store'), [
            'kode_rule'=>'R09','tipe_hasil'=>'keputusan','keputusan'=>'penambalan',
            'prioritas'=>5,'penjelasan'=>'Ngilu ringan dapat ditambal.','gejala_ids'=>[$g1->id],
        ])->assertRedirect();
        $rule = Rule::where('kode_rule','R09')->firstOrFail();
        $this->assertSame(1, $rule->kondisis()->count());
    }

    public function test_konfirmasi_janji_dan_laporan(): void
    {
        $konsultasi = Konsultasi::create([
            'kode_registrasi'=>'REG-TEST-12345678','nama'=>'Pasien','no_hp'=>'6281234567890',
            'alamat'=>'Jl. Uji','hasil'=>'pencabutan','tingkat_urgensi'=>'merah',
        ]);
        $janji = JanjiTemu::create([
            'konsultasi_id'=>$konsultasi->id,'tanggal'=>now()->addDay()->toDateString(),
            'jam_mulai'=>'09:00','status'=>'menunggu_konfirmasi',
        ]);
        $this->actingAs($this->admin);
        $this->post(route('admin.janji-temu.status', $janji), ['status'=>'dikonfirmasi']);
        $this->assertSame('dikonfirmasi', $janji->fresh()->status);
        $this->assertNotNull($janji->fresh()->dikonfirmasi_at);
        $this->get(route('admin.laporan'))->assertOk()->assertSee('Distribusi hasil');
        $this->get(route('admin.konsultasi', ['q'=>'Pasien']))->assertOk()->assertSee('Pasien');
        $this->get(route('admin.konsultasi.detail', $konsultasi))->assertOk()->assertSee('Jejak Forward Chaining');
    }
}
