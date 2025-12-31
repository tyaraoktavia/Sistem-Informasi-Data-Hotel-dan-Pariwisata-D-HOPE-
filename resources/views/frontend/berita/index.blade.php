@extends('layouts.app')

@section('content')

<div class="bg-[#F9FAFB] min-h-screen pt-3 pb-16 px-4 sm:px-6">
    
    <div class="max-w-7xl mx-auto space-y-8">

        <div class="bg-[#00ADEF] rounded-3xl p-8 md:p-10 relative overflow-hidden shadow-lg shadow-blue-200 text-center">
            <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none">
                <i class="fa-solid fa-chart-pie text-[150px] absolute -right-10 -bottom-10 transform rotate-12"></i>
                <i class="fa-solid fa-file-lines text-[150px] absolute -left-10 -top-10 transform -rotate-12"></i>
            </div>

            <div class="relative z-10 flex flex-col items-center justify-center">
                <div class="flex items-center justify-center gap-3 md:gap-4 mb-2">
                    <i class="fa-regular fa-newspaper text-3xl md:text-5xl text-white"></i>
                    <h1 class="text-2xl md:text-4xl font-bold text-white tracking-tight">
                        Berita Resmi Statistik Pariwisata
                    </h1>
                </div>

                <p class="text-blue-50 text-sm md:text-lg font-light">
                    Perkembangan Data & Statistik Pariwisata Kabupaten Tegal
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($allBerita as $berita)
            <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 p-3 h-full flex flex-col group">
                
                <div class="relative w-full aspect-[3/4] bg-gray-100 rounded-xl overflow-hidden shadow-inner">
                    @if($berita->image_path)
                        <img src="{{ asset('storage/' . $berita->image_path) }}" 
                             alt="{{ $berita->judul }}" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-300 bg-gray-50">
                            <i class="fa-regular fa-image text-4xl mb-2"></i>
                            <span class="text-xs">No Image</span>
                        </div>
                    @endif

                    <div class="absolute top-2 right-2 bg-orange-500 text-white px-2 py-1 rounded text-[10px] font-bold shadow-md z-10">
                        {{ $berita->nama_bulan }} {{ $berita->tahun }}
                    </div>
                </div>

                <div class="pt-4 px-1 flex flex-col flex-1">
                    <div class="mb-2">
                        <h3 class="font-bold text-sm text-gray-800 leading-tight group-hover:text-[#00ADEF] transition-colors line-clamp-2">
                            {{ $berita->judul }}
                        </h3>
                        <p class="text-[10px] text-gray-400 mt-1 uppercase tracking-wider">
                            No. {{ $berita->id }}/{{ $berita->tahun }}
                        </p>
                    </div>

                    <p class="text-gray-500 text-[11px] leading-relaxed line-clamp-2 mb-4 flex-1">
                        {{ $berita->deskripsi }}
                    </p>

                    <a href="{{ $berita->link_download }}" target="_blank"
                       class="block w-full text-center py-2 bg-[#e87c1e] hover:bg-[#d66b12] text-white rounded-lg text-xs font-bold transition-all shadow-sm hover:shadow-md hover:-translate-y-0.5 mt-auto">
                        <i class="fa-solid fa-download mr-1"></i> Unduh BRS
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full flex flex-col items-center justify-center py-16 text-center bg-white rounded-xl border border-dashed border-gray-300">
                <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mb-4">
                    <i class="fa-solid fa-folder-open text-2xl text-[#00ADEF]"></i>
                </div>
                <h3 class="text-base font-bold text-gray-700">Data Tidak Ditemukan</h3>
                <p class="text-gray-500 text-sm mt-1">Belum ada arsip berita statistik yang tersedia.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-10 flex justify-center">
            <nav class="flex items-center space-x-2 bg-white p-2 rounded-xl shadow-sm border border-gray-100">
                
                <a href="{{ $allBerita->previousPageUrl() }}" 
                   class="{{ $allBerita->onFirstPage() ? 'pointer-events-none text-gray-300' : 'hover:bg-gray-50 text-gray-600 hover:text-[#00ADEF]' }} w-9 h-9 flex items-center justify-center border border-transparent rounded-lg transition-colors"
                   aria-label="Previous">
                    <i class="fa-solid fa-chevron-left"></i>
                </a>

                @php
                    $currentPage = $allBerita->currentPage();
                    $lastPage = $allBerita->lastPage();
                    $window = 2;
                    $showPages = [];

                    if ($lastPage <= 7) {
                        for ($i = 1; $i <= $lastPage; $i++) $showPages[] = $i;
                    } else {
                        $showPages[] = 1;
                        if ($currentPage > $window + 2) {
                            $showPages[] = ['type' => 'gap', 'page' => floor(($currentPage - $window + 1) / 2)];
                        }
                        for ($i = max(2, $currentPage - $window); $i <= min($lastPage - 1, $currentPage + $window); $i++) {
                            $showPages[] = $i;
                        }
                        if ($currentPage < $lastPage - $window - 1) {
                            $showPages[] = ['type' => 'gap', 'page' => floor(($currentPage + $window + $lastPage) / 2)];
                        }
                        if ($lastPage > 1) $showPages[] = $lastPage;
                    }
                @endphp

                @foreach (array_unique($showPages, SORT_REGULAR) as $page)
                    @if (is_array($page))
                        <span class="w-9 h-9 flex items-center justify-center text-gray-400 text-xs">...</span>
                    @elseif ($page == $currentPage)
                        <span class="w-9 h-9 flex items-center justify-center bg-[#00ADEF] text-white rounded-lg text-xs font-bold shadow-md transform scale-105">{{ $page }}</span>
                    @else
                        <a href="{{ $allBerita->url($page) }}" class="w-9 h-9 flex items-center justify-center text-gray-600 hover:bg-blue-50 hover:text-[#00ADEF] rounded-lg text-xs font-medium transition-colors">{{ $page }}</a>
                    @endif
                @endforeach

                <a href="{{ $allBerita->nextPageUrl() }}" 
                   class="{{ !$allBerita->hasMorePages() ? 'pointer-events-none text-gray-300' : 'hover:bg-gray-50 text-gray-600 hover:text-[#00ADEF]' }} w-9 h-9 flex items-center justify-center border border-transparent rounded-lg transition-colors"
                   aria-label="Next">
                    <i class="fa-solid fa-chevron-right"></i>
                </a>

            </nav>
        </div>
        
    </div>
</div>
@endsection