@extends('layouts.app')

@section('content')
<div class="bg-[#F1F8FF] min-h-screen py-10">
    <div class="max-w-6xl mx-auto px-6">

        <!-- Header -->
        <div
            class="bg-gradient-to-r from-[#0077C0] to-[#00ADEF] text-white rounded-2xl p-6 shadow-lg flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold mb-1">{{ $hotel->name }}</h1>
                <p class="text-white/90">
                    <i class="fa-solid fa-location-dot mr-2"></i>{{ $hotel->address }}
                </p>
            </div>

            <a href="{{ route('frontend.hotel.index') }}"
                class="bg-white text-[#0077C0] font-semibold px-5 py-2 rounded-lg shadow hover:bg-gray-100">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-6">

            <!-- KIRI -->
            <div class="md:col-span-2 flex flex-col gap-6">

                <!-- Deskripsi -->
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <h2 class="text-lg font-semibold text-[#004A99] mb-3">
                        <i class="fa-solid fa-info-circle mr-2 text-[#00ADEF]"></i>Deskripsi
                    </h2>
                    <p class="text-gray-700 leading-relaxed">
                        {{ $hotel->description ?? 'Tidak ada deskripsi.' }}
                    </p>
                </div>

                <!-- Galeri -->
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <h2 class="text-lg font-semibold text-[#004A99] mb-4">
                        <i class="fa-solid fa-images mr-2 text-[#00ADEF]"></i>Galeri
                    </h2>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @forelse ($hotel->images as $img)
                        <img src="{{ asset('storage/' . $img->image_path) }}"
                            class="rounded-lg object-cover h-32 w-full"
                            alt="Foto {{ $hotel->name }}">
                        @empty
                        <p class="text-gray-500 col-span-full">Belum ada gambar.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Harga -->
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <h2 class="text-lg font-semibold text-[#004A99] mb-3">
                        <i class="fa-solid fa-money-bill-wave mr-2 text-[#00ADEF]"></i>Kisaran Harga
                    </h2>

                    @php
                    $min = $hotel->roomTypes->min('price');
                    $max = $hotel->roomTypes->max('price');
                    @endphp

                    @if($min)
                    <p class="text-2xl font-bold text-[#00ADEF]">
                        Rp {{ number_format($min, 0, ',', '.') }} -
                        Rp {{ number_format($max, 0, ',', '.') }} / malam
                    </p>
                    @else
                    <p class="text-gray-500">Belum ada data harga kamar.</p>
                    @endif
                </div>

                <!-- Fasilitas Umum -->
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <h2 class="text-lg font-semibold text-[#004A99] mb-4">
                        <i class="fa-solid fa-couch mr-2 text-[#00ADEF]"></i>Fasilitas Umum
                    </h2>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($hotel->generalFacilities as $f)
                        <span class="bg-[#00ADEF]/10 text-[#004A99] px-3 py-1 rounded-full text-sm font-medium">
                            {{ $f->name }}
                        </span>
                        @empty
                        <p class="text-gray-500">Belum ada fasilitas umum.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Fasilitas Kamar -->
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <h2 class="text-lg font-semibold text-[#004A99] mb-4">
                        <i class="fa-solid fa-bed mr-2 text-[#00ADEF]"></i>Fasilitas Kamar
                    </h2>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($hotel->roomFacilities as $f)
                        <span class="bg-[#00ADEF]/10 text-[#004A99] px-3 py-1 rounded-full text-sm font-medium">
                            {{ $f->name }}
                        </span>
                        @empty
                        <p class="text-gray-500">Belum ada fasilitas kamar.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Ulasan -->
                <!-- ULASAN PREMIUM STYLE -->
                <div class="bg-white rounded-xl shadow p-6 border border-gray-100">

                    {{-- SUMMARY RATING --}}
                    <h2 class="text-lg font-semibold text-[#004A99] mb-5 flex items-center">
                        <i class="fa-solid fa-star text-[#FFD700] mr-2 text-xl"></i>
                        Penilaian & Ulasan
                    </h2>

                    @php
                    $count = $hotel->reviews->count();
                    $avg = $count ? round(
                    ($hotel->reviews->avg('rating_pelayanan') +
                    $hotel->reviews->avg('rating_fasilitas') +
                    $hotel->reviews->avg('rating_aksesibilitas') +
                    $hotel->reviews->avg('rating_kebersihan') +
                    $hotel->reviews->avg('rating_keamanan')) / 5, 1
                    ) : 0;
                    @endphp

                    <!-- SUMMARY BOX -->
                    <div class="flex gap-6 mb-6 flex-wrap">

                        <!-- LEFT: Skor Besar -->
                        <div class="bg-[#0077C0] text-white px-6 py-4 rounded-xl flex flex-col items-center shadow-md w-32">
                            <span class="text-4xl font-bold">{{ $avg }}</span>
                            <span class="text-white/80 text-sm">{{ $count }} ulasan</span>
                        </div>

                        <!-- RIGHT: Breakdown -->
                        <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-3">

                            <!-- ITEM -->
                            @foreach ([
                            'rating_pelayanan' => 'Pelayanan',
                            'rating_fasilitas' => 'Fasilitas',
                            'rating_aksesibilitas' => 'Aksesibilitas',
                            'rating_kebersihan' => 'Kebersihan',
                            'rating_keamanan' => 'Keamanan'
                            ] as $field => $label)
                            @php $value = round($hotel->reviews->avg($field), 1); @endphp

                            <div>
                                <div class="flex justify-between text-sm font-medium">
                                    <span>{{ $label }}</span>
                                    <span>{{ $value ?: 0 }}/5</span>
                                </div>
                                <div class="w-full bg-gray-200 h-2 rounded mt-1 overflow-hidden">
                                    <div
                                        class="h-full bg-[#00ADEF] rounded"
                                        style="width: {{ ($value / 5) * 100 }}%">
                                    </div>
                                </div>
                            </div>
                            @endforeach

                        </div>
                    </div>

                    <!-- ALERT -->
                    @if(session('success'))
                    <div class="p-3 mb-4 bg-green-100 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                    @endif

                    <!-- LIST ULASAN -->
                    <div class="space-y-4">
                        @forelse($reviews as $review)
                        <div class="border rounded-xl p-4 shadow-sm hover:shadow-md transition bg-white">

                            <!-- Header -->
                            <div class="flex justify-between items-center mb-1">
                                <p class="font-semibold text-[#004A99]">{{ $review->name }}</p>
                                <span class="text-xs text-gray-500">
                                    {{ $review->created_at->format('d M Y') }}
                                </span>
                            </div>

                            <!-- Rating Mix -->
                            <div class="text-xs text-gray-600 mb-2 flex flex-wrap gap-2">
                                <span>Pelayanan ⭐ {{ $review->rating_pelayanan }}</span>
                                <span>Fasilitas ⭐ {{ $review->rating_fasilitas }}</span>
                                <span>Akses ⭐ {{ $review->rating_aksesibilitas }}</span>
                                <span>Kebersihan ⭐ {{ $review->rating_kebersihan }}</span>
                                <span>Keamanan ⭐ {{ $review->rating_keamanan }}</span>
                            </div>

                            <!-- Message -->
                            <p class="text-gray-700 leading-relaxed">
                                {{ $review->message }}
                            </p>
                        </div>

                        @empty
                        <p class="text-gray-500 italic mb-4">Belum ada ulasan untuk hotel ini.</p>
                        @endforelse
                    </div>

                    <!-- PAGINATION -->
                    <div class="mt-4">
                        {{ $reviews->links() }}
                    </div>

                    <!-- FORM ULASAN -->
                    <h3 class="font-semibold text-[#004A99] mt-6 mb-3">Tulis Ulasan</h3>

                    <form action="{{ route('frontend.hotel.review.store', $hotel->slug) }}"
                        method="POST"
                        class="space-y-3">
                        @csrf

                        <div>
                            <label class="block mb-1 font-medium">Nama</label>
                            <input type="text" name="name"
                                class="w-full border rounded-lg p-2 focus:ring-[#00ADEF] focus:border-[#00ADEF]"
                                required>
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">Nomor Telepon</label>
                            <input type="text" name="phone"
                                class="w-full border rounded-lg p-2 focus:ring-[#00ADEF] focus:border-[#00ADEF]"
                                required>
                        </div>

                        <!-- Rating -->
                        <div class="grid grid-cols-2 gap-3">
                            @foreach ([
                            'rating_pelayanan' => 'Rating Pelayanan',
                            'rating_fasilitas' => 'Rating Fasilitas',
                            'rating_aksesibilitas' => 'Rating Aksesibilitas',
                            'rating_kebersihan' => 'Rating Kebersihan',
                            'rating_keamanan' => 'Rating Keamanan'
                            ] as $field => $label)
                            <div>
                                <label class="block font-medium">{{ $label }}</label>
                                <select name="{{ $field }}"
                                    class="w-full border rounded-lg p-2 focus:ring-[#00ADEF] focus:border-[#00ADEF]"
                                    required>
                                    <option value="">Pilih...</option>
                                    @for ($i=1; $i<=5; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                </select>
                            </div>
                            @endforeach
                        </div>

                        <!-- FEEDBACK -->
                        <div>
                            <label class="block font-medium">Jenis Masukan</label>
                            <select name="feedback_type"
                                class="w-full border rounded-lg p-2 focus:ring-[#00ADEF] focus:border-[#00ADEF]">
                                <option value="tidak_ada">Tidak Ada</option>
                                <option value="keluhan">Keluhan</option>
                                <option value="saran">Saran</option>
                                <option value="apresiasi">Apresiasi</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-medium">Pesan</label>
                            <textarea name="message" rows="3"
                                class="w-full border rounded-lg p-2 focus:ring-[#00ADEF] focus:border-[#00ADEF]"></textarea>
                        </div>

                        <button class="px-5 py-2 bg-[#00ADEF] text-white rounded-lg shadow hover:bg-[#0098cb] transition">
                            <i class="fa-solid fa-paper-plane mr-1"></i> Kirim Ulasan
                        </button>
                    </form>

                </div>


            </div>

            <!-- KANAN -->
            <div class="flex flex-col gap-6">

                <!-- Lokasi -->
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <h2 class="text-lg font-semibold text-[#004A99] mb-3">
                        <i class="fa-solid fa-map-location-dot mr-2 text-[#00ADEF]"></i>Lokasi
                    </h2>

                    <div class="rounded-lg overflow-hidden mb-3">
                        <iframe src="https://www.google.com/maps?q={{ urlencode($hotel->address) }}&output=embed"
                            class="w-full h-48 border-none" allowfullscreen loading="lazy">
                        </iframe>
                    </div>

                    <p class="text-gray-600 text-sm">{{ $hotel->address }}</p>
                </div>

                <!-- Kontak -->
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <h2 class="text-lg font-semibold text-[#004A99] mb-3">
                        <i class="fa-solid fa-phone mr-2 text-[#00ADEF]"></i>Kontak
                    </h2>

                    <ul class="text-gray-600 text-sm space-y-1">
                        <li><i class="fa-solid fa-phone text-[#00ADEF] mr-2"></i> {{ $hotel->phone ?? '-' }}</li>
                        <li><i class="fa-solid fa-envelope text-[#00ADEF] mr-2"></i> {{ $hotel->email ?? '-' }}</li>
                        <li><i class="fa-solid fa-globe text-[#00ADEF] mr-2"></i> {{ $hotel->website ?? '-' }}</li>
                    </ul>

                    <div class="flex gap-3 mt-3 text-[#00ADEF] text-lg">
                        <i class="fa-brands fa-facebook cursor-pointer hover:text-[#0077C0]"></i>
                        <i class="fa-brands fa-instagram cursor-pointer hover:text-[#0077C0]"></i>
                        <i class="fa-brands fa-x-twitter cursor-pointer hover:text-[#0077C0]"></i>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection