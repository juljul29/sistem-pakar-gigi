<?php
namespace App\Services;
use App\Models\JanjiTemu;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class SlotJanjiTemuService
{
    /** Daftar tanggal yang bisa dipilih (hari praktik, bukan libur, dalam batas booking). */
    public function tanggalTersedia(int $jumlah = 14): Collection
    {
        $hasil = collect();
        $cursor = Carbon::today();
        $batas = Carbon::today()->addDays((int) config('klinik.maks_booking_hari_ke_depan', 30));
        while ($hasil->count() < $jumlah && $cursor->lte($batas)) {
            if ($this->hariPraktik($cursor)) {
                $hasil->push($cursor->copy());
            }
            $cursor->addDay();
        }
        return $hasil;
    }

    public function hariPraktik(Carbon $tanggal): bool
    {
        $jadwal = config('klinik.jadwal_praktik', []);
        if (!isset($jadwal[$tanggal->dayOfWeek])) return false;
        return !in_array($tanggal->toDateString(), config('klinik.jadwal_libur', []), true);
    }

    public function isLibur(Carbon $tanggal): bool
    {
        return in_array($tanggal->toDateString(), config('klinik.jadwal_libur', []), true)
            || !isset(config('klinik.jadwal_praktik', [])[$tanggal->dayOfWeek]);
    }

    /** Slot untuk satu tanggal: [['jam'=>'09:00','status'=>'tersedia|penuh|libur|lewat']] */
    public function slotPada(Carbon $tanggal): array
    {
        $jadwal = config('klinik.jadwal_praktik', [])[$tanggal->dayOfWeek] ?? null;
        if (!$jadwal) return [];
        [$mulai, $selesai] = $jadwal;
        $durasi = (int) config('klinik.durasi_slot_menit', 60);
        $buffer = (int) config('klinik.buffer_antar_pasien_menit', 0);
        $terisi = JanjiTemu::whereDate('tanggal', $tanggal->toDateString())
            ->whereIn('status', JanjiTemu::STATUS_AKTIF)
            ->pluck('jam_mulai')->map(fn ($j) => substr((string) $j, 0, 5))->all();
        $libur = $this->isLibur($tanggal);
        $minBooking = now()->addHours((int) config('klinik.min_booking_jam_sebelum', 2));
        $slots = [];
        $cursor = Carbon::parse($tanggal->toDateString().' '.$mulai);
        $akhir = Carbon::parse($tanggal->toDateString().' '.$selesai);
        while ($cursor->copy()->addMinutes($durasi)->lte($akhir)) {
            $jam = $cursor->format('H:i');
            $status = 'tersedia';
            if ($libur) $status = 'libur';
            elseif (in_array($jam, $terisi, true)) $status = 'penuh';
            elseif ($cursor->lt($minBooking)) $status = 'lewat';
            $slots[] = ['jam' => $jam, 'status' => $status];
            $cursor->addMinutes($durasi + $buffer);
        }
        return $slots;
    }

    public function slotValid(Carbon $tanggal, string $jam): bool
    {
        foreach ($this->slotPada($tanggal) as $slot) {
            if ($slot['jam'] === $jam) return $slot['status'] === 'tersedia';
        }
        return false;
    }
}
