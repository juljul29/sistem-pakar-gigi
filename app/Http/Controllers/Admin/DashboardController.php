<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\JanjiTemu;
use App\Models\Konsultasi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $urutUrgensi = "CASE tingkat_urgensi WHEN 'merah' THEN 0 WHEN 'kuning' THEN 1 ELSE 2 END";
        $perluKonfirmasi = JanjiTemu::with('konsultasi')
            ->where('status','menunggu_konfirmasi')
            ->join('konsultasis','konsultasis.id','=','janji_temus.konsultasi_id')
            ->orderByRaw($urutUrgensi)->orderBy('tanggal')->orderBy('jam_mulai')
            ->select('janji_temus.*')->limit(10)->get();
        $hariIni = JanjiTemu::with('konsultasi')->whereDate('tanggal', Carbon::today())
            ->whereIn('status', JanjiTemu::STATUS_AKTIF)->orderBy('jam_mulai')->get();
        $reminder = JanjiTemu::with('konsultasi')->whereDate('tanggal', Carbon::tomorrow())
            ->where('status','dikonfirmasi')->orderBy('jam_mulai')->get();
        $totalScreening = Konsultasi::count();
        $totalJanji = JanjiTemu::count();
        return view('admin.dashboard', [
            'perluKonfirmasi'=>$perluKonfirmasi,'hariIni'=>$hariIni,'reminder'=>$reminder,
            'totalScreening'=>$totalScreening,'totalJanji'=>$totalJanji,
            'konversi'=>$totalScreening ? round($totalJanji/$totalScreening*100) : 0,
            'distribusi'=>Konsultasi::selectRaw('hasil, count(*) as total')->groupBy('hasil')->pluck('total','hasil'),
        ]);
    }
}
