<?php
namespace Tests\Feature;
use App\Models\JanjiTemu;
use App\Models\Konsultasi;
use App\Services\SlotJanjiTemuService;
use Carbon\Carbon;
use Database\Seeders\GejalaSeeder;
use Database\Seeders\RuleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JanjiTemuTest extends TestCase
{
    use RefreshDatabase;
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([GejalaSeeder::class, RuleSeeder::class]);
        Carbon::setTestNow(Carbon::parse('2026-12-21 08:00')); // Senin
    }
    protected function tearDown(): void { Carbon::setTestNow(); parent::tearDown(); }

    private function buatKonsultasi(string $noHp = '6281234567890'): Konsultasi
    {
        $this->post('/proses-diagnosa', [
            'nama'=>'Pasien Uji','no_hp'=>$noHp,'alamat'=>'Jl. Uji','gejala'=>['G01','G02'],
        ]);
        return Konsultasi::orderByDesc('id')->first();
    }

    public function test_ajukan_janji_temu_berhasil_dan_terkirim(): void
    {
        $k = $this->buatKonsultasi();
        $this->post(route('janji.store', $k->kode_registrasi), [
            'tanggal'=>'2026-12-22','jam_mulai'=>'09:00','lokasi_gigi'=>'Geraham kanan',
        ])->assertRedirect(route('terkirim', $k->kode_registrasi));
        $this->assertDatabaseHas('janji_temus', ['konsultasi_id'=>$k->id,'status'=>'menunggu_konfirmasi']);
        $this->get(route('terkirim', $k->kode_registrasi))->assertOk()->assertSee('Pengajuan terkirim');
    }

    public function test_slot_bentrok_dan_janji_aktif_kedua_ditolak(): void
    {
        $k1 = $this->buatKonsultasi('6281111111111');
        $this->post(route('janji.store', $k1->kode_registrasi), ['tanggal'=>'2026-12-22','jam_mulai'=>'09:00']);
        // janji aktif kedua untuk konsultasi sama
        $this->post(route('janji.store', $k1->kode_registrasi), ['tanggal'=>'2026-12-22','jam_mulai'=>'10:00'])
            ->assertSessionHasErrors('jam_mulai');
        // pasien lain slot sama
        $k2 = $this->buatKonsultasi('6282222222222');
        $this->post(route('janji.store', $k2->kode_registrasi), ['tanggal'=>'2026-12-22','jam_mulai'=>'09:00'])
            ->assertSessionHasErrors('jam_mulai');
        $this->assertDatabaseCount('janji_temus', 1);
    }

    public function test_slot_libur_dan_lewat_tidak_valid(): void
    {
        $slots = app(SlotJanjiTemuService::class);
        $minggu = Carbon::parse('2026-12-27'); // Minggu
        $this->assertFalse($slots->slotValid($minggu, '09:00'));
        $this->assertFalse($slots->slotValid(Carbon::parse('2026-12-21'), '09:00')); // <2 jam dari 08.00
        $this->assertTrue($slots->slotValid(Carbon::parse('2026-12-22'), '09:00'));
    }

    public function test_cek_status_dengan_kode_dan_no_hp(): void
    {
        $k = $this->buatKonsultasi();
        $this->post(route('janji.store', $k->kode_registrasi), ['tanggal'=>'2026-12-22','jam_mulai'=>'09:00']);
        $this->post(route('cek-status.proses'), [
            'kode_registrasi'=>$k->kode_registrasi,'no_hp'=>'081234567890',
        ])->assertOk()->assertSee('Menunggu konfirmasi');
        $this->post(route('cek-status.proses'), [
            'kode_registrasi'=>$k->kode_registrasi,'no_hp'=>'089999999999',
        ])->assertOk()->assertSee('Data tidak ditemukan');
    }

    public function test_ditolak_boleh_ajukan_lagi(): void
    {
        $k = $this->buatKonsultasi();
        $this->post(route('janji.store', $k->kode_registrasi), ['tanggal'=>'2026-12-22','jam_mulai'=>'09:00']);
        JanjiTemu::first()->update(['status'=>'ditolak']);
        $this->post(route('janji.store', $k->kode_registrasi), ['tanggal'=>'2026-12-22','jam_mulai'=>'09:00'])
            ->assertRedirect(route('terkirim', $k->kode_registrasi));
        $this->assertDatabaseCount('janji_temus', 2);
    }
}
