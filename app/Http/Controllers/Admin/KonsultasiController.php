<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use Illuminate\Http\Request;

class KonsultasiController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $konsultasis = Konsultasi::withCount('janjiTemus')
            ->when($q, fn ($query) => $query->where(fn ($w) => $w
                ->where('nama','like',"%{$q}%")->orWhere('no_hp','like',"%{$q}%")
                ->orWhere('kode_registrasi','like',"%{$q}%")))
            ->latest()->paginate(20)->withQueryString();
        return view('admin.konsultasi', compact('konsultasis','q'));
    }
    public function show(Konsultasi $konsultasi)
    {
        $konsultasi->load(['gejalas','rulesTerpicu.kondisis.gejala','janjiTemus']);
        return view('admin.konsultasi-detail', compact('konsultasi'));
    }
}
