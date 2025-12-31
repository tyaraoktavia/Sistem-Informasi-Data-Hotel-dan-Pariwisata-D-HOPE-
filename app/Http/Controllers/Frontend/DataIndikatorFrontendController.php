<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\DataIndikator;
use Illuminate\Http\Request;

class DataIndikatorFrontendController extends Controller
{
    public function getChartData(Request $request)
    {
        // 1. Ambil Parameter Filter
        $tahun = $request->input('tahun', date('Y'));
        $startMonth = $request->input('start_month', 1);
        $endMonth = $request->input('end_month', 12);
        
        // 2. Query Data sesuai Filter
        $rawData = DataIndikator::where('tahun', $tahun)
            ->whereBetween('bulan', [$startMonth, $endMonth])
            ->orderBy('bulan')
            ->get();

        // 3. Strukturkan Data untuk Chart.js
        $types = [
            'TPK' => 'hotel', 
            'RLM' => 'hotel', 
            'TPGK' => 'hotel', 
            'TPTT' => 'hotel', 
            'Wisnus Asal' => 'wisnus', 
            'Wisnus Tujuan' => 'wisnus'
        ];

        $chartData = [];
        $monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        foreach ($types as $type => $category) {
            $filtered = $rawData->where('jenis', $type);
            
            $labels = [];
            // Initialize arrays for datasets
            $dataBintang = [];
            $dataNonBintang = [];
            $dataGabungan = [];
            $dataWisnus = [];

            for ($m = $startMonth; $m <= $endMonth; $m++) {
                $item = $filtered->firstWhere('bulan', $m);
                $labels[] = $monthNames[$m - 1] . ' ' . $tahun;
                
                if ($category == 'hotel') {
                    $dataBintang[] = $item ? $item->bintang : null;
                    $dataNonBintang[] = $item ? $item->non_bintang : null;
                    $dataGabungan[] = $item ? $item->gabungan : null;
                } else {
                    $dataWisnus[] = $item ? $item->jumlah_wisnus : null;
                }
            }

            if ($category == 'hotel') {
                $chartData[$type] = [
                    'labels' => $labels,
                    'datasets' => [
                        'bintang' => $dataBintang,
                        'non_bintang' => $dataNonBintang,
                        'gabungan' => $dataGabungan
                    ]
                ];
            } else {
                $chartData[$type] = [
                    'labels' => $labels,
                    'datasets' => [
                        'gabungan' => $dataWisnus // Use 'gabungan' key for consistency or just handle it in frontend
                    ]
                ];
            }
        }

        return response()->json($chartData);
    }

    public function exportExcel(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $startMonth = $request->input('start_month', 1);
        $endMonth = $request->input('end_month', 12);
        $reqType = $request->input('type');

        $allTypes = [
            'TPK' => 'hotel', 
            'RLM' => 'hotel', 
            'TPGK' => 'hotel', 
            'TPTT' => 'hotel', 
            'Wisnus Asal' => 'wisnus', 
            'Wisnus Tujuan' => 'wisnus'
        ];

        // Filter types if specific type is requested
        if ($reqType && array_key_exists($reqType, $allTypes)) {
            $types = [$reqType => $allTypes[$reqType]];
            $fileName = 'Data_' . str_replace(' ', '_', $reqType) . '_' . $tahun . '.xls';
        } else {
            $types = $allTypes;
            $fileName = 'Data_Indikator_Pariwisata_' . $tahun . '.xls';
        }

        $rawData = DataIndikator::where('tahun', $tahun)
            ->whereBetween('bulan', [$startMonth, $endMonth])
            ->orderBy('bulan')
            ->get();

        $monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        // Generate HTML Table for Excel
        $html = '<html>
        <head>
            <style>
                table { border-collapse: collapse; width: 100%; }
                th, td { border: 1px solid #000000; padding: 5px; text-align: center; }
                th { background-color: #eeeeee; font-weight: bold; }
                .title { font-size: 14px; font-weight: bold; margin-bottom: 10px; }
            </style>
        </head>
        <body>';

        $html .= '<h2 style="text-align:center;">Data Indikator Pariwisata Kabupaten Brebes - Tahun ' . $tahun . '</h2>';

        foreach ($types as $type => $category) {
            $filtered = $rawData->where('jenis', $type);
            
            $html .= '<div style="margin-top: 20px;">';
            $html .= '<h3>' . $type . '</h3>';
            $html .= '<table>';
            
            // Header Row (Months)
            $html .= '<thead><tr>';
            $html .= '<th style="text-align:left; width: 150px;">Kategori</th>';
            for ($m = $startMonth; $m <= $endMonth; $m++) {
                $html .= '<th>' . $monthNames[$m - 1] . '</th>';
            }
            $html .= '</tr></thead>';

            // Data Rows
            $html .= '<tbody>';
            
            if ($category == 'hotel') {
                $rows = ['Bintang', 'Non Bintang', 'Gabungan'];
                $keys = ['bintang', 'non_bintang', 'gabungan'];
                
                foreach ($rows as $idx => $rowLabel) {
                    $html .= '<tr>';
                    $html .= '<td style="text-align:left;">' . $rowLabel . '</td>';
                    for ($m = $startMonth; $m <= $endMonth; $m++) {
                        $item = $filtered->firstWhere('bulan', $m);
                        $val = $item ? $item->{$keys[$idx]} : '-';
                        // Format number if numeric
                        if (is_numeric($val)) {
                            $val = number_format($val, 2, ',', '.');
                        }
                        $html .= '<td>' . $val . '</td>';
                    }
                    $html .= '</tr>';
                }
            } else {
                // Wisnus
                $html .= '<tr>';
                $html .= '<td style="text-align:left;">Jumlah Wisnus</td>';
                for ($m = $startMonth; $m <= $endMonth; $m++) {
                    $item = $filtered->firstWhere('bulan', $m);
                    $val = $item ? $item->jumlah_wisnus : '-';
                    if (is_numeric($val)) {
                        $val = number_format($val, 3, ',', '.');
                    }
                    $html .= '<td>' . $val . '</td>';
                }
                $html .= '</tr>';
            }

            $html .= '</tbody></table></div>';
        }

        $html .= '</body></html>';

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }
}
