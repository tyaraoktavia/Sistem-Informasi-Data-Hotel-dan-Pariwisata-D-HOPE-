<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DataIndikator;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class DataIndikatorController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil Tahun dari Filter atau Default Tahun Saat Ini
        $selectedYear = $request->input('tahun', date('Y'));
        
        // 2. Ambil semua data untuk tahun tersebut
        $rawData = DataIndikator::where('tahun', $selectedYear)->get();

        // 3. Struktur Data untuk View
        // Kita butuh array: $data['TPK'][1] = ObjectDataBulan1
        $groupedData = [];
        $types = ['TPK', 'RLM', 'TPGK', 'TPTT', 'Wisnus Asal', 'Wisnus Tujuan'];

        foreach ($types as $type) {
            // Inisialisasi array bulan 1-12 dengan null
            $monthsData = array_fill(1, 12, null);
            
            // Filter data mentah sesuai jenis
            $typeData = $rawData->where('jenis', $type);

            foreach ($typeData as $item) {
                $monthsData[$item->bulan] = $item;
            }

            // Hitung Rata-rata / Total Tahunan
            // Logika: Rata-rata untuk hotel (TPK, RLM, dll), Total untuk Wisnus?
            // User request: "rata rata data selama 1 tahun" (umum)
            
            $stats = [
                'bintang' => 0, 'non_bintang' => 0, 'gabungan' => 0, 'jumlah_wisnus' => 0,
                'count_bintang' => 0, 'count_non' => 0, 'count_gabungan' => 0, 'count_wisnus' => 0
            ];

            $isComplete = true; // Cek apakah data 12 bulan lengkap
            $filledMonths = 0;

            foreach ($typeData as $item) {
                $filledMonths++;
                if ($item->bintang !== null) { $stats['bintang'] += $item->bintang; $stats['count_bintang']++; }
                if ($item->non_bintang !== null) { $stats['non_bintang'] += $item->non_bintang; $stats['count_non']++; }
                if ($item->gabungan !== null) { $stats['gabungan'] += $item->gabungan; $stats['count_gabungan']++; }
                if ($item->jumlah_wisnus !== null) { $stats['jumlah_wisnus'] += $item->jumlah_wisnus; $stats['count_wisnus']++; }
            }

            $averages = null;
            // Tampilkan rata-rata hanya jika data 12 bulan LENGKAP (sesuai request)
            // Dan HANYA untuk indikator hotel (bukan wisnus)
            if ($filledMonths === 12 && !in_array($type, ['Wisnus Asal', 'Wisnus Tujuan'])) {
                $averages = [
                    'bintang' => $stats['count_bintang'] > 0 ? $stats['bintang'] / $stats['count_bintang'] : 0,
                    'non_bintang' => $stats['count_non'] > 0 ? $stats['non_bintang'] / $stats['count_non'] : 0,
                    'gabungan' => $stats['count_gabungan'] > 0 ? $stats['gabungan'] / $stats['count_gabungan'] : 0,
                    'jumlah_wisnus' => $stats['count_wisnus'] > 0 ? $stats['jumlah_wisnus'] / $stats['count_wisnus'] : 0,
                ];
            }

            $groupedData[$type] = [
                'months' => $monthsData,
                'averages' => $averages
            ];
        }

        // List tahun untuk dropdown (ambil dari DB agar dinamis + tahun skrg)
        $availableYears = DataIndikator::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun')->toArray();
        if (!in_array(date('Y'), $availableYears)) {
            array_unshift($availableYears, date('Y'));
        }
        
        return view('admin.data-indikator.index', compact('groupedData', 'selectedYear', 'availableYears', 'types'));
    }

    public function create()
    {
        return view('admin.data-indikator.create');
    }

    public function store(Request $request)
    {
        // Custom validation untuk memastikan unique combination dari jenis + tahun + bulan
        $request->validate([
            'jenis' => 'required|string',
            'tahun' => 'required|integer',
            'bulan' => [
                'required',
                'integer',
                'between:1,12',
                Rule::unique('data_indikators')->where(function ($query) use ($request) {
                    return $query->where('jenis', $request->jenis)
                                 ->where('tahun', $request->tahun);
                })
            ],
            'bintang' => 'nullable|numeric',
            'non_bintang' => 'nullable|numeric',
            'gabungan' => 'nullable|numeric',
            'jumlah_wisnus' => 'nullable|numeric',
        ], [
            'bulan.unique' => 'Data indikator untuk jenis dan periode (Bulan/Tahun) tersebut sudah ada. Silahkan edit data yang sudah ada.',
        ]);

        DataIndikator::create($request->all());

        return redirect()->route('admin.data-indikator.create')->with('success', 'Data indikator berhasil ditambahkan');
    }

    public function edit(DataIndikator $dataIndikator)
    {
        return view('admin.data-indikator.edit', compact('dataIndikator'));
    }

    public function update(Request $request, DataIndikator $dataIndikator)
    {
         $request->validate([
            'jenis' => 'required|string',
            'tahun' => 'required|integer',
            'bulan' => [
                'required',
                'integer',
                'between:1,12',
                // Ignore current record saat validasi unique update
                Rule::unique('data_indikators')->where(function ($query) use ($request) {
                    return $query->where('jenis', $request->jenis)
                                 ->where('tahun', $request->tahun);
                })->ignore($dataIndikator->id)
            ],
            'bintang' => 'nullable|numeric',
            'non_bintang' => 'nullable|numeric',
            'gabungan' => 'nullable|numeric',
            'jumlah_wisnus' => 'nullable|numeric',
        ], [
            'bulan.unique' => 'Data indikator untuk jenis dan periode (Bulan/Tahun) tersebut sudah ada.',
        ]);

        $dataIndikator->update($request->all());

        return redirect()->route('admin.data-indikator.index')->with('success', 'Data indikator berhasil diperbarui');
    }

    public function destroy(DataIndikator $dataIndikator)
    {
        $dataIndikator->delete();
        return redirect()->route('admin.data-indikator.index')->with('success', 'Data indikator berhasil dihapus');
    }
}
