@extends('layouts.admin')

@section('title', 'Edit Hotel')
@section('page-title', 'Edit Hotel: ' . $hotel->name)

@section('content')
    <div class="space-y-6">
        <!-- Form Edit Hotel -->
        <form action="{{ route('admin.hotels.update', $hotel) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Informasi Dasar -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Informasi Dasar</h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Hotel *</label>
                        <input type="text" name="name" value="{{ old('name', $hotel->name) }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi *</label>
                        <textarea name="description" rows="5" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('description', $hotel->description) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap *</label>
                        <textarea name="address" rows="3" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('address', $hotel->address) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Latitude</label>
                            <input type="text" name="latitude" value="{{ old('latitude', $hotel->latitude) }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Contoh: -7.025259">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Longitude</label>
                            <input type="text" name="longitude" value="{{ old('longitude', $hotel->longitude) }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Contoh: 110.438744">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kontak -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Kontak</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $hotel->phone) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $hotel->email) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
            </div>

            <!-- Media Sosial -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Media Sosial & Website</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Website</label>
                        <input type="url" name="website" value="{{ old('website', $hotel->website) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Facebook</label>
                        <input type="url" name="facebook" value="{{ old('facebook', $hotel->facebook) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Instagram</label>
                        <input type="url" name="instagram" value="{{ old('instagram', $hotel->instagram) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Twitter</label>
                        <input type="url" name="twitter" value="{{ old('twitter', $hotel->twitter) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
            </div>

            <!-- Status -->
            @if (auth()->user()->isSuperAdmin())
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-4">Status</h3>

                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                            {{ old('is_active', $hotel->is_active) ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <label for="is_active" class="ml-2 text-sm text-gray-700">Hotel Aktif</label>
                    </div>
                </div>
            @endif

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.hotels.index') }}"
                    class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Update Hotel
                </button>
            </div>
        </form>

        <!-- Galeri Gambar -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Galeri Gambar</h3>
                <button onclick="document.getElementById('upload-images-form').classList.toggle('hidden')"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                    + Upload Gambar
                </button>
            </div>

            <!-- Upload Form -->
            <form id="upload-images-form" action="{{ route('admin.hotels.images.upload', $hotel) }}" method="POST"
                enctype="multipart/form-data" class="hidden mb-6 p-4 bg-gray-50 rounded-lg">
                @csrf
                <input type="file" name="images[]" multiple accept="image/*" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 mb-3">
                <div class="flex space-x-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                        Upload
                    </button>
                    <button type="button" onclick="document.getElementById('upload-images-form').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 text-sm">
                        Batal
                    </button>
                </div>
            </form>

            <!-- Image Gallery -->
            @if ($hotel->images->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach ($hotel->images as $image)
                        <div class="relative group">
                            <img src="{{ $image->image_url }}" alt="{{ $hotel->name }}"
                                class="w-full h-48 object-cover rounded-lg">

                            @if ($image->is_primary)
                                <span class="absolute top-2 left-2 bg-blue-600 text-white text-xs px-2 py-1 rounded">
                                    Gambar Utama
                                </span>
                            @endif

                            <div
                                class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity rounded-lg flex items-center justify-center space-x-2">
                                @if (!$image->is_primary)
                                    <form action="{{ route('admin.hotels.images.set-primary', $hotel) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="image_id" value="{{ $image->id }}">
                                        <button type="submit"
                                            class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                            Jadikan Utama
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.hotels.images.delete', [$hotel, $image]) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus gambar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">Belum ada gambar. Klik "Upload Gambar" untuk menambahkan.</p>
            @endif
        </div>

        <!-- Tipe Kamar -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Tipe Kamar & Harga</h3>

            <!-- Form Tambah Tipe Kamar -->
            <div id="add-room-type-form" class="hidden mb-6 p-4 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                <form action="{{ route('admin.hotels.room-types.store', $hotel) }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @csrf
                    <input type="text" name="name" placeholder="Nama Tipe Kamar" required
                        class="px-3 py-2 border rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <input type="number" name="price" placeholder="Harga" required
                        class="px-3 py-2 border rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <input type="text" name="description" placeholder="Deskripsi (opsional)"
                        class="px-3 py-2 border rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <div class="flex space-x-2">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">Simpan</button>
                        <button type="button" onclick="document.getElementById('add-room-type-form').classList.add('hidden')"
                            class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 text-sm">Batal</button>
                    </div>
                </form>
            </div>

            <button onclick="document.getElementById('add-room-type-form').classList.remove('hidden')"
                class="mb-4 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                + Tambah Tipe Kamar
            </button>

            @if ($hotel->roomTypes->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deskripsi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($hotel->roomTypes as $roomType)
                                <tr>
                                    <td class="px-6 py-4">{{ $roomType->name }}</td>
                                    <td class="px-6 py-4">{{ $roomType->formatted_price }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $roomType->description ?? '-' }}</td>
                                    <td class="px-6 py-4">
                                        <form action="{{ route('admin.hotels.room-types.delete', [$hotel, $roomType]) }}"
                                            method="POST" onsubmit="return confirm('Yakin ingin menghapus tipe kamar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center py-8">Belum ada tipe kamar.</p>
            @endif
        </div>

        <!-- Fasilitas Umum -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Fasilitas Umum</h3>

            <!-- Form Tambah Fasilitas Umum -->
            <form action="{{ route('admin.hotels.general-facilities.store', $hotel) }}" method="POST" class="mb-4">
                @csrf
                <div class="flex gap-2">
                    <input type="text" name="name" placeholder="Contoh: Kolam Renang" required
                        class="flex-1 px-3 py-2 border rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                        + Tambah
                    </button>
                </div>
            </form>

            @if ($hotel->generalFacilities->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                    @foreach ($hotel->generalFacilities as $facility)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm">{{ $facility->name }}</span>
                            <form action="{{ route('admin.hotels.general-facilities.delete', [$hotel, $facility]) }}"
                                method="POST" onsubmit="return confirm('Yakin ingin menghapus fasilitas umum ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">Belum ada fasilitas umum.</p>
            @endif
        </div>

        <!-- Fasilitas Kamar -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Fasilitas Kamar</h3>

            <!-- Form Tambah Fasilitas Kamar -->
            <form action="{{ route('admin.hotels.room-facilities.store', $hotel) }}" method="POST" class="mb-4">
                @csrf
                <div class="flex gap-2">
                    <input type="text" name="name" placeholder="Contoh: AC" required
                        class="flex-1 px-3 py-2 border rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                        + Tambah
                    </button>
                </div>
            </form>

            @if ($hotel->roomFacilities->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                    @foreach ($hotel->roomFacilities as $facility)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm">{{ $facility->name }}</span>
                            <form action="{{ route('admin.hotels.room-facilities.delete', [$hotel, $facility]) }}"
                                method="POST" onsubmit="return confirm('Yakin ingin menghapus fasilitas kamar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">Belum ada fasilitas kamar.</p>
            @endif
        </div>
    </div>
@endsection