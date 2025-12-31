@forelse($beritas as $berita)
<div class="bg-white rounded-xl shadow-md hover:shadow-lg transition transform hover:-translate-y-1 flex flex-col h-full border border-gray-100">
    @if($berita->image_path)
    <div class="h-40 w-full overflow-hidden rounded-t-xl bg-gray-100 relative group">
        <img src="{{ asset('storage/' . $berita->image_path) }}" alt="Banner" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
        <div class="absolute top-2 right-2 bg-white/90 px-3 py-1 rounded-full text-xs font-bold text-[#004A99] shadow-sm">
            {{ $berita->tahun }}
        </div>
    </div>
    @else
    <div class="h-40 w-full flex items-center justify-center bg-gray-100 rounded-t-xl text-gray-400">
        <i class="fa-regular fa-image text-4xl"></i>
    </div>
    @endif

    <div class="p-6 flex flex-col flex-1">
        <div class="mb-4 text-center">
            <span class="text-xs font-semibold text-[#00ADEF] uppercase tracking-wider mb-1 block">Berita Statistik</span>
            <h3 class="font-bold text-lg text-[#004A99] leading-tight line-clamp-2">{{ $berita->judul }}</h3>
            <p class="text-xs text-gray-500 mt-2 flex items-center justify-center gap-1">
                <i class="fa-regular fa-calendar"></i> {{ $berita->nama_bulan }} {{ $berita->tahun }}
            </p>
        </div>
        <p class="text-gray-600 text-sm flex-1 leading-relaxed line-clamp-3 mb-4 text-center">
            {{ $berita->deskripsi }}
        </p>
        
        <a href="{{ $berita->link_download }}" target="_blank"
            class="mt-auto w-full flex items-center justify-center gap-2 py-2.5 bg-orange-500 text-white rounded-lg font-semibold hover:bg-orange-600 transition shadow-sm hover:shadow-md">
            <i class="fa-solid fa-download"></i> Unduh BRS
        </a>
    </div>
</div>
@empty
<div class="col-span-3 text-center py-10 bg-gray-50 rounded-xl border border-dashed border-gray-300">
    <p class="text-gray-500">Data tidak ditemukan untuk periode ini.</p>
</div>
@endforelse