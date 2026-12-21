<?php
namespace App\Http\Controllers;
use App\Models\JanjiTemu;
use App\Models\Konsultasi;
use App\Services\SlotJanjiTemuService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JanjiTemuController extends Controller
{
    public function store(Request $request, string $kode, SlotJanjiTemuService $slots)
    {
        $data = $request->validate([
            'tanggal' => ['required','date'],
            'jam_mulai' => ['required','date_format:H:i'],
            'alergi_obat' => ['nullable','string','max:255'],
            'penyakit_penyerta' => ['nullable','string','max:255'],
            'lokasi_gigi' => ['nullable','string','max:100'],
        ]);
        $konsultasi = Konsultasi::where('kode_registrasi', $kode)->firstOrFail();
        abort_unless((int) $request->session()->get('konsultasi_id') === $konsultasi->id, 403);
        $tanggal = Carbon::parse($data['tanggal']);

        DB::transaction(function () use ($konsultasi, $tanggal, $data, $slots) {
            $terkunci = Konsultasi::whereKey($konsultasi->id)->lockForUpdate()->first();
            if ($terkunci->janjiTemus()->whereIn('status', JanjiTemu::STATUS_AKTIF)->exists()) {
                throw ValidationException::withMessages(['jam_mulai' => 'Anda sudah punya janji temu aktif untuk screening ini.']);
            }
            if (!$slots->slotValid($tanggal, $data['jam_mulai'])) {
                throw ValidationException::withMessages(['jam_mulai' => 'Jam tersebut tidak tersedia. Pilih jam lain.']);
            }
            $bentrokHp = JanjiTemu::whereDate('tanggal', $tanggal->toDateString())
                ->whereIn('status', JanjiTemu::STATUS_AKTIF)
                ->whereHas('konsultasi', fn ($q) => $q->where('no_hp', $terkunci->no_hp))
                ->lockForUpdate()->exists();
            if ($bentrokHp) {
                throw ValidationException::withMessages(['jam_mulai' => 'Nomor WhatsApp ini sudah punya janji aktif pada tanggal tersebut.']);
            }
            $slotDiambil = JanjiTemu::whereDate('tanggal', $tanggal->toDateString())
                ->where('jam_mulai', $data['jam_mulai'])
                ->whereIn('status', JanjiTemu::STATUS_AKTIF)
                ->lockForUpdate()->exists();
            if ($slotDiambil) {
                throw ValidationException::withMessages(['jam_mulai' => 'Jam tersebut baru saja diambil pasien lain. Pilih jam lain.']);
            }
            JanjiTemu::create([
                'konsultasi_id' => $terkunci->id,
                'tanggal' => $tanggal->toDateString(),
                'jam_mulai' => $data['jam_mulai'],
                'status' => 'menunggu_konfirmasi',
                'alergi_obat' => $data['alergi_obat'] ?? null,
                'penyakit_penyerta' => $data['penyakit_penyerta'] ?? null,
                'lokasi_gigi' => $data['lokasi_gigi'] ?? null,
            ]);
        });

        return redirect()->route('terkirim', $kode);
    }
}
