<div id="wisataContainer" class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach ($pariwisatas as $item)
        <div
            class="bg-white rounded-xl shadow-md hover:shadow-xl transition transform hover:scale-105 overflow-hidden border border-gray-100">
            <img src="{{ $item->primaryImage ? Storage::url($item->primaryImage->image_path) : asset('images/noimage.jpg') }}"
                class="w-full h-40 object-cover">

            <div class="p-5">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-tree text-[#00ADEF]"></i>
                    {{ $item->name }}
                </h3>
                <p class="text-gray-500 text-sm mt-1">
                    {{ $item->address ?? 'Alamat tidak tersedia' }}
                </p>
                @php
                    $avgRating = round(
                        $item->reviews->avg(function ($r) {
                            return ($r->rating_pelayanan +
                                $r->rating_fasilitas +
                                $r->rating_aksesibilitas +
                                $r->rating_kebersihan +
                                $r->rating_keamanan) /
                                5;
                        }),
                        1,
                    );

                    $totalReview = $item->reviews->count();
                @endphp

                <div class="mt-3 flex items-center gap-2">
                    <i class="fa-solid fa-star text-yellow-400"></i>
                    <span class="text-sm font-semibold text-gray-700">
                        {{ $avgRating ?: '0.0' }} / 5
                    </span>
                    <span class="text-xs text-gray-500">({{ $totalReview }} ulasan)</span>
                </div>

                <div class="flex justify-between items-center mt-4">
                    <span class="text-[#00ADEF] font-bold">
                        Rp {{ number_format($item->ticket_price ?? 0, 0, ',', '.') }}
                    </span>
                    <a href="{{ route('frontend.wisata.show', $item->slug) }}"
                        class="text-sm text-orange-500 font-semibold hover:underline">
                        <i class="fa-solid fa-circle-info"></i> Detail
                    </a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-8">
    <div>
        {{ $pariwisatas->links('pagination::tailwind') }}
    </div>
</div>
