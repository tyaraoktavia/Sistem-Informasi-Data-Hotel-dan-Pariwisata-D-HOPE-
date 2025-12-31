@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <div x-data="{
                current: 0,
                slides: [
                    '{{ asset('images/slider1.jpeg') }}',
                    '{{ asset('images/slider2.jpeg') }}',
                    '{{ asset('images/slider3.jpeg') }}'
                ],
                init() {
                    setInterval(() => {
                        this.current = (this.current + 1) % this.slides.length
                    }, 4000)
                }
            }" x-init="init()"
                class="relative w-full h-[500px] flex justify-center items-center">

                <!-- Background Slider (ada spasi kanan kiri, tidak full) -->
                <div class="relative w-[94%] h-full rounded-3xl overflow-hidden shadow-xl">
                    <template x-for="(slide, index) in slides" :key="index">
                        <div x-show="current === index" x-transition:enter="transition ease-out duration-700"
                            x-transition:enter-start="opacity-0 scale-105" x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-700"
                            x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-105"
                            class="absolute inset-0">
                            <img :src="slide" class="w-full h-full object-cover" alt="Slider Gambar">
                        </div>
                    </template>

                    <!-- Hero Content -->
                    <div class="absolute inset-0 flex items-center justify-center z-10 px-6">
                        <div
                            class="bg-white/20 bg-black/40 shadow-lg border border-white/30 rounded-2xl shadow-lg max-w-5xl w-full p-10 grid md:grid-cols-2 gap-8 text-white">

                            <!-- Kiri: Teks -->
                            <div class="space-y-4">
                                <div class="space-y-1">
                                    <br>
                                    <br>
                                    <br>
                                    <h2 class="leading-tight drop-shadow-lg">
                                        <span class="block text-3xl font-light italic text-white"
                                            style="font-family: 'Brush Script MT', cursive; letter-spacing: 2px;">Selamat
                                            Datang di</span>
                                        <span class="block text-6xl font-black italic text-[#FFB800] mt-2"
                                            style="font-family: 'Brush Script MT', cursive; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">D'HOPE</span>
                                    </h2>
                                </div>
                                <p class="text-lg font-medium text-white max-w-md leading-relaxed pt-2"
                                    style="text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">
                                    Data Hotel dan Pariwisata Brebes
                                </p>
                                <br>
                                <br>
                                <div class="flex flex-wrap gap-4">
                                    <a href="#indikator"
                                        class="flex items-center gap-2 px-6 py-3 bg-[#00ADEF] text-white font-semibold rounded-lg shadow-lg hover:bg-[#008bb3] transition transform hover:scale-105">
                                        <i class="fa-solid fa-chart-column"></i>
                                        Lihat Indikator
                                    </a>
                                    <a href="#berita"
                                        class="flex items-center gap-2 px-6 py-3 bg-orange-500 text-white font-semibold rounded-lg shadow-lg hover:bg-orange-600 transition transform hover:scale-105">
                                        <i class="fa-solid fa-newspaper"></i>
                                        Jelajahi Berita
                                    </a>
                                </div>
                            </div>

                            <!-- Kanan: Gambar Hero -->
                            <div class="hidden md:flex justify-center items-center">
                                <img src="{{ asset('images/hero.png') }}" alt="Hero Image"
                                    class="rounded-2xl shadow-xl w-4/5 ">
                            </div>
                        </div>
                    </div>

                    <!-- Dots Navigasi -->
                    <div class="absolute bottom-4 left-0 right-0 flex justify-center space-x-2 z-20">
                        <template x-for="(slide, index) in slides" :key="index">
                            <button class="w-3 h-3 rounded-full" :class="current === index ? 'bg-white' : 'bg-gray-400/70'"
                                @click="current = index">
                            </button>
                        </template>
                    </div>
                </div>
            </div>


            <!-- Konten Lainnya -->
            <div class="relative z-0 mt-10 max-w-7xl mx-auto px-6 lg:px-12">

                @php
                    $monthNames = [
                        '',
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
                        'Desember',
                    ];
                @endphp

                <!-- Statistik Section -->
                <div id="indikator" class="mt-16">
                    <div class="bg-white shadow-lg rounded-2xl p-8 border-t-4 border-orange-500">
                        <h3 class="text-2xl font-bold text-orange-600 mb-8 text-center">Kabupaten Brebes</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">

                            <!-- TPK -->
                            <div
                                class="p-6 bg-orange-50 rounded-xl shadow-sm hover:shadow-lg transition transform hover:scale-[1.01] duration-300">
                                <p class="text-3xl font-extrabold text-orange-600">
                                    {{ $indikatorData['tpk'] ? number_format($indikatorData['tpk']->gabungan, 2, ',', '.') . '%' : '-' }}
                                </p>
                                <p class="text-sm text-gray-600">Tingkat Hunian</p>
                                <span class="block text-xs text-orange-500 mt-1">
                                    {{ $indikatorData['tpk'] ? $monthNames[$indikatorData['tpk']->bulan] . ' ' . $indikatorData['tpk']->tahun : '-' }}
                                </span>
                            </div>

                            <!-- RLM -->
                            <div
                                class="p-6 bg-orange-50 rounded-xl shadow-sm hover:shadow-lg transition transform hover:scale-[1.01] duration-300">
                                <p class="text-3xl font-extrabold text-orange-600">
                                    {{ $indikatorData['rlm'] ? number_format($indikatorData['rlm']->gabungan, 2, ',', '.') : '-' }}
                                </p>
                                <p class="text-sm italic text-gray-600">Malam</p>
                                <span class="block text-xs text-orange-500 mt-1">
                                    {{ $indikatorData['rlm'] ? $monthNames[$indikatorData['rlm']->bulan] . ' ' . $indikatorData['rlm']->tahun : '-' }}
                                </span>
                            </div>

                            <!-- Wisnus Asal -->
                            <div
                                class="p-6 bg-orange-50 rounded-xl shadow-sm hover:shadow-lg transition transform hover:scale-[1.01] duration-300">
                                <p class="text-3xl font-extrabold text-orange-600">
                                    {{ $indikatorData['wisnus_asal'] ? number_format($indikatorData['wisnus_asal']->jumlah_wisnus, 3, ',', '.') : '-' }}
                                </p>
                                <p class="text-sm text-gray-600">Wisata Asal</p>
                                <span class="block text-xs text-orange-500 mt-1">
                                    {{ $indikatorData['wisnus_asal'] ? $monthNames[$indikatorData['wisnus_asal']->bulan] . ' ' . $indikatorData['wisnus_asal']->tahun : '-' }}
                                </span>
                            </div>

                            <!-- Wisnus Tujuan -->
                            <div
                                class="p-6 bg-orange-50 rounded-xl shadow-sm hover:shadow-lg transition transform hover:scale-[1.01] duration-300">
                                <p class="text-3xl font-extrabold text-orange-600">
                                    {{ $indikatorData['wisnus_tujuan'] ? number_format($indikatorData['wisnus_tujuan']->jumlah_wisnus, 3, ',', '.') : '-' }}
                                </p>
                                <p class="text-sm text-gray-600">Wisata Tujuan</p>
                                <span class="block text-xs text-orange-500 mt-1">
                                    {{ $indikatorData['wisnus_tujuan'] ? $monthNames[$indikatorData['wisnus_tujuan']->bulan] . ' ' . $indikatorData['wisnus_tujuan']->tahun : '-' }}
                                </span>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Three Card Grid Section -->
                <div class="mt-16 mb-16 grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">

                    <!-- Card 1 -->
                    <div
                        class="bg-white rounded-lg shadow-lg border border-gray-100 p-6 flex flex-col h-full transition duration-300 transform hover:scale-[1.01] cursor-pointer">
                        <div class="mb-4 text-4xl text-[#00ADEF]">
                            <i class="fa-solid fa-building text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Hotel & Penginapan</h3>
                        <p class="text-gray-600 text-sm mb-4 flex-grow">Temukan hotel & penginapan terbaik yang ada di
                            Kabupaten
                            Brebes.</p>
                        <div class="mt-auto pt-4 border-t-4 border-[#00ADEF]">
                            <a href="/hotel"
                                class="flex items-center text-[#00ADEF] font-semibold hover:text-[#008bb3] transition duration-150">
                                Lihat Semua
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div
                        class="bg-white rounded-lg shadow-lg border border-gray-100 p-6 flex flex-col h-full transition duration-300 transform hover:scale-[1.01] cursor-pointer">
                        <div class="mb-4 text-4xl text-green-600">
                            <i class="fa-solid fa-mountain-sun text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Objek Wisata</h3>
                        <p class="text-gray-600 text-sm mb-4 flex-grow">Jelajahi berbagai destinasi wisata menarik yang
                            tersebar di
                            Kabupaten Brebes.</p>
                        <div class="mt-auto pt-4 border-t-4 border-green-600">
                            <a href="/wisata"
                                class="flex items-center text-green-600 font-semibold hover:text-green-700 transition duration-150">
                                Lihat Semua
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div
                        class="bg-white rounded-lg shadow-lg border border-gray-100 p-6 flex flex-col h-full transition duration-300 transform hover:scale-[1.01] cursor-pointer">
                        <div class="mb-4 text-4xl text-orange-600">
                            <i class="fa-solid fa-chart-line text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Berita Resmi Statistik</h3>
                        <p class="text-gray-600 text-sm mb-4 flex-grow">Dapatkan informasi terkini tentang pariwisata
                            di
                            Kabupaten
                            Brebes.</p>
                        <div class="mt-auto pt-4 border-t-4 border-orange-600">
                            <a href="/berita-detail"
                                class="flex items-center text-orange-600 font-semibold hover:text-orange-700 transition duration-150">
                                Lihat Semua
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Panggil indikator & berita -->
                @include('frontend.partials.indikator')
                @include('frontend.partials.berita')
            </div>
        @endsection
