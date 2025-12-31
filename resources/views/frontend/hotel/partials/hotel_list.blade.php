<div id="hotelContainer" class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

    @foreach ($hotels as $hotel)
        @php
            $image = $hotel->images->first()
                ? Storage::url($hotel->images->first()->image_path)
                : asset('images/noimage.jpg');

            $avgRating = $hotel->average_rating;
            $totalReview = $hotel->review_count;
        @endphp

        <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition transform hover:scale-105 overflow-hidden border border-gray-100">
            
            <img src="{{ $image }}" class="w-full h-40 object-cover">

            <div class="p-5">
                
                <!-- Nama -->
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-bed text-[#00ADEF]"></i>
                    {{ $hotel->name }}
                </h3>

                <!-- Alamat -->
                <p class="text-gray-500 text-sm mt-1">
                    {{ $hotel->address ?? 'Alamat tidak tersedia' }}
                </p>

                <!-- ⭐ Rating -->
                <div class="mt-3 flex items-center gap-2">
                    <i class="fa-solid fa-star text-yellow-400"></i>
                    <span class="text-sm font-semibold text-gray-700">
                        {{ $avgRating ?: '0.0' }} / 5
                    </span>
                    <span class="text-xs text-gray-500">
                        ({{ $totalReview }} ulasan)
                    </span>
                </div>

                <!-- Harga / Info -->
                <div class="flex justify-between items-center mt-4">
                <span class="text-[#00ADEF] font-bold">
                <!-- Rp {{ number_format($hotel->min_price, 0, ',', '.') }} -->
                Rp {{ number_format($hotel->min_price, 0, ',', '.') }}
        - 
        Rp {{ number_format($hotel->max_price, 0, ',', '.') }}/Malam

</span>


                    <a href="{{ route('frontend.hotel.show', $hotel->slug) }}"
                        class="text-sm text-orange-500 font-semibold hover:underline">
                        <i class="fa-solid fa-circle-info"></i> Detail
                    </a>
                </div>

            </div>
        </div>
    @endforeach

</div>

<div id="hotelPagination" class="mt-8">
    {{ $hotels->links('pagination::tailwind') }}
</div>
