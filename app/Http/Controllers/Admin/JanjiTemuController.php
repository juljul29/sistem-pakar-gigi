<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\JanjiTemu;
use Illuminate\Http\Request;

class JanjiTemuController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $q = trim((string) $request->query('q'));
        $urutUrgensi = "CASE konsultasis.tingkat_urgensi WHEN 'merah' THEN 0 WHEN 'kuning' THEN 1 ELSE 2 END";
        $janjiTemus = JanjiTemu::with('konsultasi')
            ->join('konsultasis','konsultasis.id','=','janji_temus.konsultasi_id')
            ->when($status, fn ($query) => $query->where('janji_temus.status',$status))
            ->when($q, fn ($query) => $query->where(fn ($w) => $w
                ->where('konsultasis.nama','like',"%{$q}%")->orWhere('konsultasis.no_hp','like',"%{$q}%")
                ->orWhere('konsultasis.kode_registrasi','like',"%{$q}%")))
            ->orderByRaw($urutUrgensi)->orderBy('janji_temus.tanggal')->orderBy('janji_temus.jam_mulai')
            ->select('janji_temus.*')->paginate(20)->withQueryString();
        return view('admin.janji-temu', compact('janjiTemus','status','q'));
    }
    public function updateStatus(Request $request, JanjiTemu $janjiTemu)
    {
        $data = $request->validate([
            'status'=>['required','in:dikonfirmasi,ditolak,dibatalkan,selesai,tidak_hadir'],
            'catatan_klinik'=>['nullable','string','max:1000'],
        ]);
        $janjiTemu->update([
            'status'=>$data['status'],
            'catatan_klinik'=>$data['catatan_klinik'] ?? $janjiTemu->catatan_klinik,
            'dikonfirmasi_at'=>$data['status']==='dikonfirmasi' ? now() : $janjiTemu->dikonfirmasi_at,
        ]);
        return back()->with('sukses','Status janji temu diperbarui: '.\App\Support\Klinik::labelStatus($data['status']).'.');
    }
}
