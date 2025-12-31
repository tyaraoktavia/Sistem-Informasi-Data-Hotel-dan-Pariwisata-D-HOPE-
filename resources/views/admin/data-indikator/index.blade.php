@extends('layouts.admin')

@section('page-title', 'Kelola Data Indikator')

@section('content')
<div class="bg-white rounded-lg shadow-md overflow-hidden p-6">
    
    {{-- Header & Filter --}}
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h3 class="text-xl font-bold text-gray-800">Tabel Data Indikator Tahunan</h3>
            <p class="text-sm text-gray-500">Rekapitulasi data indikator per tahun.</p>
        </div>
        
        <div class="flex items-center gap-3">
            <form action="{{ route('admin.data-indikator.index') }}" method="GET" class="flex items-center gap-2">
                <label for="year-filter" class="text-sm font-medium text-gray-700">Pilih Tahun:</label>
                <select name="tahun" id="year-filter" onchange="this.form.submit()" 
                    class="rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2 px-4 text-sm">
                    @foreach($availableYears as $y)
                        <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </form>
            
            <a href="{{ route('admin.data-indikator.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center gap-2 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Input Data Baru
            </a>
        </div>
    </div>

    @foreach($types as $type)
        @php
            $data = $groupedData[$type];
            $months = $data['months'];
            $avg = $data['averages'];
            $isWisnus = in_array($type, ['Wisnus Asal', 'Wisnus Tujuan']);
            $decimal = $isWisnus ? 3 : 2;
            $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];
        @endphp

        <div class="mb-10 border rounded-lg overflow-hidden shadow-sm">
            {{-- Table Header --}}
            <div class="bg-blue-50 px-4 py-3 border-b border-blue-100 flex items-center justify-between">
                <h4 class="font-bold text-blue-900">{{ $type }} Tahun {{ $selectedYear }}</h4>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-center border-collapse text-xs md:text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 uppercase font-semibold">
                            <th class="px-2 py-3 border text-left w-32 sticky left-0 bg-gray-100 z-10">Bulan</th>
                            @for($i = 1; $i <= 12; $i++)
                                <th class="px-2 py-3 border w-20 group relative">
                                    {{ $monthNames[$i-1] }}
                                    @if($months[$i])
                                        <a href="{{ route('admin.data-indikator.edit', $months[$i]->id) }}" class="inline-block ml-1 text-blue-400 opacity-0 group-hover:opacity-100 hover:text-blue-600 transition-opacity" title="Edit Data Bulan Ini">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </a>
                                    @endif
                                </th>
                            @endfor
                            @if(!$isWisnus)
                                <th class="px-2 py-3 border w-24 bg-gray-200">{{ $selectedYear }}</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @if(!$isWisnus)
                            {{-- Row Bintang --}}
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 border font-medium text-left bg-gray-50 sticky left-0 z-10">Bintang</td>
                                @for($i = 1; $i <= 12; $i++)
                                    <td class="px-1 py-2 border">
                                        {{ $months[$i] ? number_format($months[$i]->bintang, $decimal) : '-' }}
                                    </td>
                                @endfor
                                <td class="px-2 py-2 border font-bold bg-gray-50">
                                    {{ $avg ? number_format($avg['bintang'], $decimal) : '-' }}
                                </td>
                            </tr>

                            {{-- Row Non Bintang --}}
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 border font-medium text-left bg-gray-50 sticky left-0 z-10">Non Bintang</td>
                                @for($i = 1; $i <= 12; $i++)
                                    <td class="px-1 py-2 border">
                                        {{ $months[$i] ? number_format($months[$i]->non_bintang, $decimal) : '-' }}
                                    </td>
                                @endfor
                                <td class="px-2 py-2 border font-bold bg-gray-50">
                                    {{ $avg ? number_format($avg['non_bintang'], $decimal) : '-' }}
                                </td>
                            </tr>

                            {{-- Row Gabungan --}}
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 border font-medium text-left bg-gray-50 sticky left-0 z-10">Gabungan</td>
                                @for($i = 1; $i <= 12; $i++)
                                    <td class="px-1 py-2 border">
                                        {{ $months[$i] ? number_format($months[$i]->gabungan, $decimal) : '-' }}
                                    </td>
                                @endfor
                                <td class="px-2 py-2 border font-bold bg-gray-50">
                                    {{ $avg ? number_format($avg['gabungan'], $decimal) : '-' }}
                                </td>
                            </tr>
                        @else
                            {{-- Row Wisnus --}}
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 border font-medium text-left bg-gray-50 sticky left-0 z-10">Jumlah Wisnus</td>
                                @for($i = 1; $i <= 12; $i++)
                                    <td class="px-1 py-2 border">
                                        {{ $months[$i] ? number_format($months[$i]->jumlah_wisnus, $decimal) : '-' }}
                                    </td>
                                @endfor
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach

</div>
@endsection
