<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BeritaStatistik;
use Illuminate\Http\Request;

class BeritaFrontendController extends Controller
{
    public function index(Request $request)
    {
        $query = BeritaStatistik::query();

        if ($request->has('bulan') && $request->bulan != 'Pilih Periode') {
            $query->where('bulan', $request->bulan);
        }

        if ($request->has('tahun') && $request->tahun != 'Pilih Tahun') {
            $query->where('tahun', $request->tahun);
        }

        $allBerita = $query->latest()->paginate(9);

        return view('frontend.berita.index', compact('allBerita'));
    }

    public function filter(Request $request)
    {
        $tahun = $request->tahun ?? date('Y');
        $periode = $request->periode;

        $query = BeritaStatistik::where('tahun', $tahun);

        if ($periode) {
            switch ($periode) {
                case '1':
                    $query->whereBetween('bulan', [1, 3]);
                    break;
                case '2':
                    $query->whereBetween('bulan', [4, 6]);
                    break;
                case '3':
                    $query->whereBetween('bulan', [7, 9]);
                    break;
                case '4':
                    $query->whereBetween('bulan', [10, 12]);
                    break;
            }
        }

        $beritas = $query->latest()->take(3)->get();

        return view('frontend.partials.berita-cards', compact('beritas'))->render();
    }
}