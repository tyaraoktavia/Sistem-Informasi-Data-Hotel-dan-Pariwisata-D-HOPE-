<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Indicator;
use Illuminate\Http\Request;

class IndicatorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Indicator::query();

        // Filter berdasarkan request
        if ($request->has('indicator_type') && $request->indicator_type != '') {
            $query->where('indicator_type', $request->indicator_type);
        }

        if ($request->has('year') && $request->year != '') {
            $query->where('year', $request->year);
        }

        if ($request->has('region') && $request->region != '') {
            $query->where('region', $request->region);
        }

        $indicators = $query->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->paginate(15);

        // Get unique years untuk filter
        $years = Indicator::select('year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        return view('admin.indicators.index', compact('indicators', 'years'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $indicatorTypes = [
            'TPK' => 'Tingkat Penghunian Kamar Hotel (TPK)',
            'RLM_DOMESTIC' => 'Rata-rata Lama Menginap - Domestik',
            'RLM_FOREIGN' => 'Rata-rata Lama Menginap - Mancanegara',
            'VISITOR' => 'Jumlah Pengunjung Objek Wisata',
            'TOURIST_ORIGIN' => 'Wisata Nusantara Asal',
            'TOURIST_DESTINATION' => 'Wisata Nusantara Tujuan'
        ];

        $months = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];

        $regions = [
            'provincial' => 'Provinsi Jawa Tengah',
            'regency' => 'Kabupaten Tegal'
        ];

        return view('admin.indicators.create', compact('indicatorTypes', 'months', 'regions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'indicator_type' => 'required|in:TPK,RLM_DOMESTIC,RLM_FOREIGN,VISITOR,TOURIST_ORIGIN,TOURIST_DESTINATION',
            'value' => 'required|numeric|min:0',
            'month' => 'required|string',
            'year' => 'required|integer|min:2020|max:2100',
            'region' => 'required|in:provincial,regency',
            'description' => 'nullable|string'
        ]);

        Indicator::create($validated);

        return redirect()
            ->route('admin.indicators.index')
            ->with('success', 'Data indikator berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Indicator $indicator)
    {
        return view('admin.indicators.show', compact('indicator'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Indicator $indicator)
    {
        $indicatorTypes = [
            'TPK' => 'Tingkat Penghunian Kamar Hotel (TPK)',
            'RLM_DOMESTIC' => 'Rata-rata Lama Menginap - Domestik',
            'RLM_FOREIGN' => 'Rata-rata Lama Menginap - Mancanegara',
            'VISITOR' => 'Jumlah Pengunjung Objek Wisata',
            'TOURIST_ORIGIN' => 'Wisata Nusantara Asal',
            'TOURIST_DESTINATION' => 'Wisata Nusantara Tujuan'
        ];

        $months = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];

        $regions = [
            'provincial' => 'Provinsi Jawa Tengah',
            'regency' => 'Kabupaten Tegal'
        ];

        return view('admin.indicators.edit', compact('indicator', 'indicatorTypes', 'months', 'regions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Indicator $indicator)
    {
        $validated = $request->validate([
            'indicator_type' => 'required|in:TPK,RLM_DOMESTIC,RLM_FOREIGN,VISITOR,TOURIST_ORIGIN,TOURIST_DESTINATION',
            'value' => 'required|numeric|min:0',
            'month' => 'required|string',
            'year' => 'required|integer|min:2020|max:2100',
            'region' => 'required|in:provincial,regency',
            'description' => 'nullable|string'
        ]);

        $indicator->update($validated);

        return redirect()
            ->route('admin.indicators.index')
            ->with('success', 'Data indikator berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Indicator $indicator)
    {
        $indicator->delete();

        return redirect()
            ->route('admin.indicators.index')
            ->with('success', 'Data indikator berhasil dihapus!');
    }

    /**
     * Bulk import from form
     */
    public function bulkCreate()
    {
        $indicatorTypes = [
            'TPK' => 'Tingkat Penghunian Kamar Hotel (TPK)',
            'RLM_DOMESTIC' => 'Rata-rata Lama Menginap - Domestik',
            'RLM_FOREIGN' => 'Rata-rata Lama Menginap - Mancanegara',
            'VISITOR' => 'Jumlah Pengunjung Objek Wisata',
            'TOURIST_ORIGIN' => 'Wisata Nusantara Asal',
            'TOURIST_DESTINATION' => 'Wisata Nusantara Tujuan'
        ];

        $months = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];

        $regions = [
            'provincial' => 'Provinsi Jawa Tengah',
            'regency' => 'Kabupaten Tegal'
        ];

        return view('admin.indicators.bulk-create', compact('indicatorTypes', 'months', 'regions'));
    }

    /**
     * Store bulk data
     */
    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
            'year' => 'required|integer|min:2020|max:2100',
            'region' => 'required|in:provincial,regency',
            'data' => 'required|array',
            'data.*.indicator_type' => 'required',
            'data.*.month' => 'required',
            'data.*.value' => 'required|numeric'
        ]);

        foreach ($request->data as $item) {
            Indicator::create([
                'indicator_type' => $item['indicator_type'],
                'value' => $item['value'],
                'month' => $item['month'],
                'year' => $request->year,
                'region' => $request->region,
                'description' => $item['description'] ?? null
            ]);
        }

        return redirect()
            ->route('admin.indicators.index')
            ->with('success', 'Data indikator bulk berhasil ditambahkan!');
    }
}
