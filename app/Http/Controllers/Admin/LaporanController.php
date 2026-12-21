<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Gejala;
use App\Models\JanjiTemu;
use App\Models\Konsultasi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function __invoke(Request $request)
    {
        $dari = $request->query('dari') ? Carbon::parse($request->query('dari')) : Carbon::today()->subDays(29);
        $sampai = $request->query('sampai') ? Carbon::parse($request->query('sampai')) : Carbon::today();
        $screening = Konsultasi::whereBetween('created_at', [$dari->startOfDay(), $sampai->copy()->endOfDay()]);
        $janji = JanjiTemu::whereBetween('created_at', [$dari, $sampai->copy()->endOfDay()]);
        $totalScreening = (clone $screening)->count();
        $totalJanji = (clone $janji)->count();
        return view('admin.laporan', [
            'dari'=>$dari,'sampai'=>$sampai,
            'totalScreening'=>$totalScreening,'totalJanji'=>$totalJanji,
            'konversi'=>$totalScreening ? round($totalJanji/$totalScreening*100) : 0,
            'distribusi'=>(clone $screening)->selectRaw('hasil, count(*) as total')->groupBy('hasil')->pluck('total','hasil'),
            'statusJanji'=>(clone $janji)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status'),
            'gejalaTerbanyak'=>Gejala::withCount(['konsultasis'=>fn ($q) => $q->whereBetween('konsultasis.created_at', [$dari, $sampai->copy()->endOfDay()])])
                ->orderByDesc('konsultasis_count')->limit(5)->get(),
        ]);
    }
}
