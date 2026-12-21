<?php
namespace App\Support;
use App\Models\JanjiTemu;
use App\Models\Konsultasi;

class Klinik
{
    public static function labelHasil(?string $hasil): string
    {
        return [
            'penambalan' => 'Gigi masih dapat ditambal',
            'pencabutan' => 'Gigi disarankan dicabut',
            'perlu_pemeriksaan' => 'Perlu pemeriksaan langsung',
        ][$hasil] ?? 'Perlu pemeriksaan langsung';
    }
    public static function labelHasilSingkat(?string $hasil): string
    {
        return ['penambalan'=>'Penambalan','pencabutan'=>'Pencabutan','perlu_pemeriksaan'=>'Perlu pemeriksaan'][$hasil] ?? '-';
    }
    public static function labelUrgensi(?string $u): string
    {
        return ['merah'=>'Urgensi tinggi — segera','kuning'=>'Urgensi sedang','hijau'=>'Urgensi rendah'][$u] ?? '-';
    }
    public static function labelStatus(?string $s): string
    {
        return [
            'menunggu_konfirmasi'=>'Menunggu konfirmasi','dikonfirmasi'=>'Dikonfirmasi',
            'ditolak'=>'Ditolak','dibatalkan'=>'Dibatalkan','selesai'=>'Selesai','tidak_hadir'=>'Tidak hadir',
        ][$s] ?? '-';
    }
    public static function normalisasiNoHp(string $noHp): string
    {
        $angka = preg_replace('/\D+/', '', $noHp);
        return str_starts_with($angka, '0') ? '62'.substr($angka, 1) : $angka;
    }
    public static function waLink(string $noHp, string $pesan): string
    {
        return 'https://wa.me/'.self::normalisasiNoHp($noHp).'?text='.urlencode($pesan);
    }
    public static function pesanKonfirmasi(JanjiTemu $janji): string
    {
        $k = $janji->konsultasi;
        return "Halo {$k->nama}, janji temu Anda di ".config('klinik.nama')." pada "
            .$janji->tanggal->translatedFormat('l, d F Y')." pukul ".substr($janji->jam_mulai,0,5)
            ." WIB sudah dikonfirmasi. Kode registrasi: {$k->kode_registrasi}. Mohon datang sesuai jam janji dan bawa kode registrasi ini.";
    }
    public static function pesanReminder(JanjiTemu $janji): string
    {
        $k = $janji->konsultasi;
        return "Halo {$k->nama}, pengingat janji temu besok di ".config('klinik.nama')." pada "
            .$janji->tanggal->translatedFormat('l, d F Y')." pukul ".substr($janji->jam_mulai,0,5)
            ." WIB. Kode registrasi: {$k->kode_registrasi}.";
    }
    public static function penjelasanHasil(Konsultasi $k): string
    {
        return match ($k->hasil) {
            'penambalan' => 'Gejala yang Anda pilih menunjukkan kerusakan yang umumnya masih dapat ditangani dengan penambalan. Keputusan akhir tetap setelah pemeriksaan langsung.',
            'pencabutan' => 'Gejala yang Anda pilih menunjukkan gigi kemungkinan tidak dapat dipertahankan. Dokter akan memastikan lewat pemeriksaan langsung sebelum tindakan.',
            default => 'Gejala yang Anda pilih belum cukup untuk menentukan tambal atau cabut. Pemeriksaan langsung diperlukan agar keputusannya tepat.',
        };
    }
}
