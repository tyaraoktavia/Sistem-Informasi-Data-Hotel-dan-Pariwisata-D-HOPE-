@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 md:px-10 space-y-6">

        {{-- Header --}}
        <div class="bg-sky-600 text-white p-6 rounded-xl flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/logobps.png') }}" alt="Logo BPS" class="h-14">
                <div>
                    <h1 class="text-2xl font-bold">Badan Pusat Statistik Kabupaten Brebes</h1>
                </div>
            </div>
            <a href="https://brebeskab.bps.go.id" target="_blank"
                class="flex items-center gap-2 bg-white text-sky-600 px-4 py-2 rounded-full hover:bg-yellow-400 hover:text-white transition transform hover:scale-105">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M18 13.5V6a1.5 1.5 0 00-1.5-1.5H6a1.5 1.5 0 00-1.5 1.5v10.5A1.5 1.5 0 006 18h7.5M15 3h6m0 0v6m0-6L10.5 13.5" />
                </svg>
                Kunjungi Website Resmi
            </a>
        </div>

        {{-- Main Content: Lokasi, Kontak, Media Sosial --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">

            {{-- Lokasi Kami (Kolom Kiri - 2/3 lebar) --}}
            <div class="lg:col-span-2 bg-white shadow-lg rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                    <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i> Lokasi Kami
                </h3>
                <div class="h-64 bg-gray-200 rounded-lg overflow-hidden relative">
                    {{-- Placeholder untuk Google Map --}}
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3130.7155768438515!2d109.0449227!3d-6.878253799999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6fba8779514cb3%3A0x72a7320399eceadf!2sBadan%20Pusat%20Statistik%20(BPS)%20Brebes!5e1!3m2!1sid!2sid!4v1760323697855!5m2!1sid!2sid"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>"

                </div>

                {{-- Informasi Kontak --}}
                <h3 class="text-lg font-semibold text-gray-700 mt-6 mb-4 flex items-center">
                    <i class="fas fa-address-book text-blue-500 mr-2"></i> Informasi Kontak
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Alamat --}}
                    <div class="bg-gray-50 p-3 rounded-lg flex items-center shadow-sm">
                        <i class="fas fa-home text-blue-500 text-xl mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Alamat</p>
                            <p class="text-gray-900">{{ $contactInfo['address'] }}</p>
                        </div>
                    </div>
                    {{-- Telp & Faks --}}
                    <div class="bg-gray-50 p-3 rounded-lg flex items-center shadow-sm">
                        <i class="fas fa-phone text-green-500 text-xl mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Telp & Faks</p>
                            <p class="text-gray-900">{{ $contactInfo['telp_faks'] }}</p>
                        </div>
                    </div>
                    {{-- Email --}}
                    <div class="bg-gray-50 p-3 rounded-lg flex items-center shadow-sm">
                        <i class="fas fa-envelope text-red-500 text-xl mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Email</p>
                            <p class="text-gray-900">{{ $contactInfo['email'] }}</p>
                        </div>
                    </div>
                    {{-- Whatsapp Layanan --}}
                    <div class="bg-gray-50 p-3 rounded-lg flex items-center shadow-sm">
                        <i class="fab fa-whatsapp text-green-500 text-xl mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Whatsapp Layanan</p>
                            <p class="text-gray-900">{{ $contactInfo['whatsapp'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Social Media (Kolom Kanan - 1/3 lebar) --}}
            <div class="bg-white shadow-lg rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                    <i class="fas fa-hashtag text-blue-500 mr-2"></i> Social Media
                </h3>
                <div class="space-y-3">
                    @foreach ($socialMedia as $media)
                        <a href="{{ $media['url'] }}" target="_blank"
                            class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-150">
                            <i class="{{ $media['icon_class'] }} text-xl w-6 text-center text-gray-600 mr-3"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">{{ $media['name'] }}</p>
                                <p class="text-xs text-blue-600 hover:underline truncate">{{ $media['handle'] }}</p>
                            </div>
                            <i class="fas fa-external-link-alt text-xs text-gray-400 ml-auto"></i>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        </script>
    @endsection
