<?php
namespace App\Http\Controllers;
use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Services\SlotJanjiTemuService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function kuesioner(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required','string','max:100'],
            'no_hp' => ['required','string','max:20'],
            'alamat' => ['required','string','max:500'],
        ]);
        $gejalas = Gejala::where('is_active', true)->orderBy('kode_gejala')->get();
        $grup = [
            'Nyeri yang dirasakan' => ['G01','G02','G05'],
            'Kondisi gigi' => ['G03','G06','G08'],
            'Gusi dan penyangga' => ['G04','G07'],
        ];
        $kelompok = collect($grup)->map(fn ($kodes) => $gejalas->whereIn('kode_gejala', $kodes)->values())
            ->filter(fn ($g) => $g->isNotEmpty());
        $sisa = $gejalas->whereNotIn('kode_gejala', collect($grup)->flatten());
        if ($sisa->isNotEmpty()) $kelompok['Gejala lain'] = $sisa->values();
        return view('kuesioner', ['pasien' => $data, 'kelompok' => $kelompok]);
    }

    public function hasil(Request $request, string $kode, SlotJanjiTemuService $slots)
    {
        $konsultasi = $this->konsultasiDariSesi($request, $kode);
        $tanggalList = $slots->tanggalTersedia(14);
        $dipilih = $request->query('tanggal');
        $tanggal = $dipilih ? Carbon::parse($dipilih) : ($tanggalList->first() ?? Carbon::today());
        return view('hasil', [
            'konsultasi' => $konsultasi,
            'tanggalList' => $tanggalList,
            'tanggalDipilih' => $tanggal,
            'slotList' => $slots->slotPada($tanggal),
            'janjiAktif' => $konsultasi->janjiTemus()->whereIn('status', \App\Models\JanjiTemu::STATUS_AKTIF)->latest()->first(),
        ]);
    }

    public function terkirim(Request $request, string $kode)
    {
        $konsultasi = $this->konsultasiDariSesi($request, $kode);
        $janji = $konsultasi->janjiTemus()->latest()->first();
        return view('terkirim', compact('konsultasi','janji'));
    }

    public function cetak(Request $request, string $kode)
    {
        $konsultasi = $this->konsultasiDariSesi($request, $kode);
        return view('cetak', compact('konsultasi'));
    }

    public function cekStatus()
    {
        return view('cek-status', ['hasilCek' => null]);
    }

    public function prosesCekStatus(Request $request)
    {
        $data = $request->validate([
            'kode_registrasi' => ['required','string','max:30'],
            'no_hp' => ['required','string','max:20'],
        ]);
        $konsultasi = Konsultasi::with(['janjiTemus' => fn ($q) => $q->latest()])
            ->where('kode_registrasi', strtoupper(trim($data['kode_registrasi'])))
            ->where('no_hp', \App\Support\Klinik::normalisasiNoHp($data['no_hp']))
            ->first();
        return view('cek-status', ['hasilCek' => $konsultasi, 'dicari' => true]);
    }

    private function konsultasiDariSesi(Request $request, string $kode): Konsultasi
    {
        $konsultasi = Konsultasi::with(['gejalas','rulesTerpicu.kondisis.gejala','janjiTemus'])
            ->where('kode_registrasi', $kode)->firstOrFail();
        abort_unless((int) $request->session()->get('konsultasi_id') === $konsultasi->id, 403,
            'Buka hasil screening dari alur pengisian, atau cek status dengan kode registrasi dan nomor WhatsApp.');
        return $konsultasi;
    }
}
