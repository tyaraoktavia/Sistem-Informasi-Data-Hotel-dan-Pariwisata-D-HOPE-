@extends('layouts.admin')

@section('title', 'Detail Hotel')
@section('page-title', 'Detail Hotel: ' . $hotel->name)

@section('content')
    <div class="space-y-6">
        {{-- Back Button --}}
        <div>
            <a href="{{ route('admin.hotels.index') }}"
                class="text-blue-600 hover:text-blue-800 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar Hotel
            </a>
        </div>

        {{-- Hotel Header --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $hotel->name }}</h2>
                        <p class="text-gray-600 mt-1">{{ $hotel->slug }}</p>
                        <div class="mt-2">
                            @if ($hotel->is_active)
                                <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span class="px-3 py-1 text-sm rounded-full bg-red-100 text-red-800">Nonaktif</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.hotels.edit', $hotel) }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit Hotel
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Galeri Gambar --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Galeri Gambar</h3>
                
                @if ($hotel->images->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach ($hotel->images as $image)
                            <div class="relative group">
                                <img src="{{ $image->image_url }}" 
                                     alt="{{ $hotel->name }}"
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
                        <p class="text-gray-900">{{ $hotel->address }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Koordinat</label>
                        <p class="text-gray-900">
                            @if ($hotel->latitude && $hotel->longitude)
                                {{ $hotel->latitude }}, {{ $hotel->longitude }}
                            @else
                                <span class="text-gray-500">Belum diset</span>
                            @endif
                        </p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Telepon</label>
                        <p class="text-gray-900">{{ $hotel->phone ?? '-' }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <p class="text-gray-900">{{ $hotel->email ?? '-' }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Website</label>
                        @if ($hotel->website)
                            <a href="{{ $hotel->website }}" target="_blank"
                                class="text-blue-600 hover:underline">{{ $hotel->website }}</a>
                        @else
                            <p class="text-gray-900">-</p>
                        @endif
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Dibuat Oleh</label>
                        <p class="text-gray-900">{{ $hotel->creator->name ?? '-' }}</p>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                    <p class="text-gray-900 leading-relaxed">{{ $hotel->description }}</p>
                </div>
            </div>
        </div>

        {{-- Social Media --}}
        @if ($hotel->facebook || $hotel->instagram || $hotel->twitter || $hotel->youtube)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Social Media</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if ($hotel->facebook)
                            <div class="flex items-center">
                                <span class="font-medium text-gray-700 w-24">Facebook:</span>
                                <a href="{{ $hotel->facebook }}" target="_blank"
                                    class="text-blue-600 hover:underline truncate">{{ $hotel->facebook }}</a>
                            </div>
                        @endif
                        
                        @if ($hotel->instagram)
                            <div class="flex items-center">
                                <span class="font-medium text-gray-700 w-24">Instagram:</span>
                                <a href="{{ $hotel->instagram }}" target="_blank"
                                    class="text-blue-600 hover:underline truncate">{{ $hotel->instagram }}</a>
                            </div>
                        @endif
                        
                        @if ($hotel->twitter)
                            <div class="flex items-center">
                                <span class="font-medium text-gray-700 w-24">Twitter:</span>
                                <a href="{{ $hotel->twitter }}" target="_blank"
                                    class="text-blue-600 hover:underline truncate">{{ $hotel->twitter }}</a>
                            </div>
                        @endif
                        
                        @if ($hotel->youtube)
                            <div class="flex items-center">
                                <span class="font-medium text-gray-700 w-24">YouTube:</span>
                                <a href="{{ $hotel->youtube }}" target="_blank"
                                    class="text-blue-600 hover:underline truncate">{{ $hotel->youtube }}</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Tipe Kamar --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Tipe Kamar</h3>
                
                @if ($hotel->roomTypes->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Deskripsi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($hotel->roomTypes as $roomType)
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $roomType->name }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $roomType->description ?? '-' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">Rp
                                            {{ number_format($roomType->price, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Belum ada tipe kamar</p>
                @endif
            </div>
        </div>

        {{-- Fasilitas --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Fasilitas Umum --}}
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Fasilitas Umum</h3>
                    
                    @if ($hotel->generalFacilities->count() > 0)
                        <ul class="space-y-2">
                            @foreach ($hotel->generalFacilities as $facility)
                                <li class="flex items-center text-gray-700">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    {{ $facility->name }}
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500 text-center py-4">Belum ada fasilitas umum</p>
                    @endif
                </div>
            </div>

            {{-- Fasilitas Kamar --}}
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Fasilitas Kamar</h3>
                    
                    @if ($hotel->roomFacilities->count() > 0)
                        <ul class="space-y-2">
                            @foreach ($hotel->roomFacilities as $facility)
                                <li class="flex items-center text-gray-700">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    {{ $facility->name }}
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500 text-center py-4">Belum ada fasilitas kamar</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Ulasan Terakhir --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-semibold text-gray-900">Ulasan Terbaru</h3>
                    <span class="text-sm text-gray-500">Total: {{ $hotel->reviews->count() }} ulasan</span>
                </div>
                
                @if ($hotel->reviews->count() > 0)
                    <div class="space-y-4">
                        @foreach ($hotel->reviews as $review)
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
                                    <span
                                        class="text-sm text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-gray-700">{{ $review->review }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Belum ada ulasan</p>
                @endif
            </div>
        </div>
    </div>
@endsection