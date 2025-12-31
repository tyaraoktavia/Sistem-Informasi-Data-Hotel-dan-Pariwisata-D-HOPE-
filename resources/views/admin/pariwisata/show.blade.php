@extends('layouts.admin')

@section('title', 'Detail Pariwisata')
@section('page-title', 'Detail Pariwisata: ' . $pariwisata->name)

@section('content')
    <div class="space-y-6">
        {{-- Back Button --}}
        <div>
            <a href="{{ route('admin.pariwisata.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar Pariwisata
            </a>
        </div>

        {{-- Pariwisata Header --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $pariwisata->name }}</h2>
                        <p class="text-gray-600 mt-1">{{ $pariwisata->slug }}</p>
                        <div class="mt-2 flex items-center space-x-3">
                            @if ($pariwisata->is_active)
                                <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span class="px-3 py-1 text-sm rounded-full bg-red-100 text-red-800">Nonaktif</span>
                            @endif

                            @if ($pariwisata->ticket_price)
                                <span class="px-3 py-1 text-sm rounded-full bg-blue-100 text-blue-800">
                                    Tiket: Rp {{ number_format($pariwisata->ticket_price, 0, ',', '.') }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.pariwisata.edit', $pariwisata) }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit Pariwisata
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Galeri Gambar --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Galeri Gambar</h3>

                @if ($pariwisata->images->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach ($pariwisata->images as $image)
                            <div class="relative group">
                                <img src="{{ $image->image_url }}" alt="{{ $pariwisata->name }}"
                                    class="w-full h-48 object-cover rounded-lg">
                                @if ($image->is_primary)
                                    <div class="absolute top-2 right-2">
                                        <span class="bg-blue-600 text-white text-xs px-2 py-1 rounded">
                                            Utama
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p>Belum ada gambar</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Informasi Umum --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Informasi Umum</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                        <p class="text-gray-900">{{ $pariwisata->address }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Koordinat</label>
                        <p class="text-gray-900">
                            @if ($pariwisata->latitude && $pariwisata->longitude)
                                {{ $pariwisata->latitude }}, {{ $pariwisata->longitude }}
                            @else
                                <span class="text-gray-500">Belum diset</span>
                            @endif
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Telepon</label>
                        <p class="text-gray-900">{{ $pariwisata->phone ?? '-' }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <p class="text-gray-900">{{ $pariwisata->email ?? '-' }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Website</label>
                        @if ($pariwisata->website)
                            <a href="{{ $pariwisata->website }}" target="_blank"
                                class="text-blue-600 hover:underline">{{ $pariwisata->website }}</a>
                        @else
                            <p class="text-gray-900">-</p>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Harga Tiket</label>
                        <p class="text-gray-900">
                            @if ($pariwisata->ticket_price)
                                Rp {{ number_format($pariwisata->ticket_price, 0, ',', '.') }}
                            @else
                                <span class="text-gray-500">Gratis / Belum diset</span>
                            @endif
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Dibuat Oleh</label>
                        <p class="text-gray-900">{{ $pariwisata->creator->name ?? '-' }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Dibuat</label>
                        <p class="text-gray-900">{{ $pariwisata->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                    <p class="text-gray-900 leading-relaxed whitespace-pre-line">{{ $pariwisata->description }}</p>
                </div>
            </div>
        </div>

        {{-- Social Media --}}
        @if ($pariwisata->facebook || $pariwisata->instagram || $pariwisata->twitter || $pariwisata->youtube)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Social Media</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if ($pariwisata->facebook)
                            <div class="flex items-center">
                                <span class="font-medium text-gray-700 w-24">Facebook:</span>
                                <a href="{{ $pariwisata->facebook }}" target="_blank"
                                    class="text-blue-600 hover:underline truncate">{{ $pariwisata->facebook }}</a>
                            </div>
                        @endif

                        @if ($pariwisata->instagram)
                            <div class="flex items-center">
                                <span class="font-medium text-gray-700 w-24">Instagram:</span>
                                <a href="{{ $pariwisata->instagram }}" target="_blank"
                                    class="text-blue-600 hover:underline truncate">{{ $pariwisata->instagram }}</a>
                            </div>
                        @endif

                        @if ($pariwisata->twitter)
                            <div class="flex items-center">
                                <span class="font-medium text-gray-700 w-24">Twitter:</span>
                                <a href="{{ $pariwisata->twitter }}" target="_blank"
                                    class="text-blue-600 hover:underline truncate">{{ $pariwisata->twitter }}</a>
                            </div>
                        @endif

                        @if ($pariwisata->youtube)
                            <div class="flex items-center">
                                <span class="font-medium text-gray-700 w-24">YouTube:</span>
                                <a href="{{ $pariwisata->youtube }}" target="_blank"
                                    class="text-blue-600 hover:underline truncate">{{ $pariwisata->youtube }}</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Fasilitas --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Fasilitas</h3>

                @if ($pariwisata->facilities->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach ($pariwisata->facilities as $facility)
                            <div class="flex items-center text-gray-700 bg-gray-50 px-4 py-2 rounded-lg">
                                <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <span>{{ $facility->name }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Belum ada fasilitas</p>
                @endif
            </div>
        </div>

        {{-- Ulasan Terakhir --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-semibold text-gray-900">Ulasan Terbaru</h3>
                    <span class="text-sm text-gray-500">Total: {{ $pariwisata->reviews->count() }} ulasan</span>
                </div>

                @if ($pariwisata->reviews->count() > 0)
                    <div class="space-y-4">
                        @foreach ($pariwisata->reviews as $review)
                            <div class="border-b border-gray-200 pb-4 last:border-b-0">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $review->user->name ?? 'User' }}</p>
                                        <div class="flex items-center mt-1">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"
                                                    fill="currentColor" viewBox="0 0 20 20">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @endfor
                                            <span class="ml-2 text-sm text-gray-600">{{ $review->rating }}/5</span>
                                        </div>
                                    </div>
                                    <span class="text-sm text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-gray-700">{{ $review->review }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <p>Belum ada ulasan</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Map (Optional - if you want to show location) --}}
        @if ($pariwisata->latitude && $pariwisata->longitude)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Lokasi</h3>
                    <div class="bg-gray-100 h-64 rounded-lg flex items-center justify-center">
                        <p class="text-gray-500">
                            <a href="https://www.google.com/maps?q={{ $pariwisata->latitude }},{{ $pariwisata->longitude }}"
                                target="_blank" class="text-blue-600 hover:underline">
                                Lihat di Google Maps
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
