@extends('layouts.admin')

@section('title', 'Tambah Hotel')
@section('page-title', 'Tambah Hotel')

@section('content')
    <form action="{{ route('admin.hotels.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Informasi Dasar</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Hotel *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi *</label>
                    <textarea name="description" rows="5" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap *</label>
                    <textarea name="address" rows="3" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('address') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Latitude</label>
                        <input type="text" name="latitude" value="{{ old('latitude') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Contoh: -7.025259">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Longitude</label>
                        <input type="text" name="longitude" value="{{ old('longitude') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Contoh: 110.438744">
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Kontak</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Media Sosial & Website</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Website</label>
                    <input type="url" name="website" value="{{ old('website') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Facebook</label>
                    <input type="url" name="facebook" value="{{ old('facebook') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Instagram</label>
                    <input type="url" name="instagram" value="{{ old('instagram') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Twitter</label>
                    <input type="url" name="twitter" value="{{ old('twitter') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Gambar Hotel</h3>
            <input type="file" name="images[]" multiple accept="image/*"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            <p class="text-sm text-gray-500 mt-2">* Gambar pertama akan menjadi gambar utama</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Tipe Kamar & Harga</h3>
            <div id="room-types-container" class="space-y-4">
                <div class="room-type-item border border-gray-200 rounded-lg p-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Tipe Kamar</label>
                            <input type="text" name="room_types[0][name]"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                            <input type="number" name="room_types[0][price]"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <input type="text" name="room_types[0][description]"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" onclick="addRoomType()"
                class="mt-4 text-blue-600 hover:text-blue-700 text-sm font-medium">+ Tambah Tipe Kamar</button>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Fasilitas</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fasilitas Umum</label>
                    <div id="general-facilities-container" class="space-y-2">
                        <div class="flex items-center space-x-2">
                             <input type="text" name="general_facilities[]" placeholder="Contoh: Kolam Renang"
                                class="flex-1 px-3 py-2 border border-gray-300 rounded-lg">
                        </div>
                    </div>
                    <button type="button" onclick="addFacility('general')"
                        class="mt-2 text-blue-600 hover:text-blue-700 text-sm font-medium">+ Tambah Fasilitas Umum</button>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fasilitas Kamar</label>
                    <div id="room-facilities-container" class="space-y-2">
                        <div class="flex items-center space-x-2">
                            <input type="text" name="room_facilities[]" placeholder="Contoh: AC"
                                class="flex-1 px-3 py-2 border border-gray-300 rounded-lg">
                        </div>
                    </div>
                    <button type="button" onclick="addFacility('room')"
                        class="mt-2 text-blue-600 hover:text-blue-700 text-sm font-medium">+ Tambah Fasilitas Kamar</button>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center mb-4">
                <input type="checkbox" name="create_admin" id="create_admin" value="1" class="mr-2">
                <label for="create_admin" class="text-sm font-medium text-gray-700">Buat Akun Admin untuk Hotel ini</label>
            </div>

            <div id="admin-fields" class="space-y-4 hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Username Admin</label>
                        <input type="text" name="admin_username"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Admin</label>
                        <input type="text" name="admin_name"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Admin</label>
                        <input type="email" name="admin_email"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password Admin</label>
                        <input type="password" name="admin_password"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No. HP Admin</label>
                        <input type="text" name="admin_phone"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.hotels.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Simpan Hotel
            </button>
        </div>
    </form>

    <script>
        // Variabel Global
        let roomTypeIndex = 1;

        // Fungsi Tambah Tipe Kamar
        function addRoomType() {
            const container = document.getElementById('room-types-container');
            const html = `
            <div class="room-type-item border border-gray-200 rounded-lg p-4 mt-4 relative">
                <button type="button" onclick="this.closest('.room-type-item').remove()" class="absolute top-2 right-2 text-red-600 hover:text-red-800 text-sm">Hapus</button>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Tipe Kamar</label>
                        <input type="text" name="room_types[${roomTypeIndex}][name]" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="room_types[${roomTypeIndex}][price]" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <input type="text" name="room_types[${roomTypeIndex}][description]" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
            </div>`;
            container.insertAdjacentHTML('beforeend', html);
            roomTypeIndex++;
        }

        // Fungsi Tambah Fasilitas (DIPERBAIKI)
        function addFacility(type) {
            console.log('addFacility called with type:', type); // Debug log
            
            const containerId = type + '-facilities-container';
            const container = document.getElementById(containerId);

            if (!container) {
                console.error('Container tidak ditemukan:', containerId);
                alert('Error: Container tidak ditemukan!');
                return;
            }

            console.log('Container ditemukan:', container); // Debug log

            const html = `
            <div class="flex items-center space-x-2 mt-2">
                <input type="text" name="${type}_facilities[]" placeholder="Nama fasilitas"
                    class="flex-1 px-3 py-2 border border-gray-300 rounded-lg">
                <button type="button" onclick="removeFacility(this)" class="text-red-600 hover:text-red-700 p-2 border border-red-200 rounded bg-red-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>`;
            
            container.insertAdjacentHTML('beforeend', html);
            console.log('Fasilitas berhasil ditambahkan'); // Debug log
        }

        // Fungsi untuk menghapus fasilitas
        function removeFacility(button) {
            button.closest('.flex').remove();
        }

        // Logic Checkbox Admin (Setelah DOM Ready)
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM Content Loaded'); // Debug log
            
            const createAdminCheckbox = document.getElementById('create_admin');
            const adminFields = document.getElementById('admin-fields');
            
            if(createAdminCheckbox && adminFields){
                adminFields.classList.toggle('hidden', !createAdminCheckbox.checked);

                createAdminCheckbox.addEventListener('change', function() {
                    adminFields.classList.toggle('hidden', !this.checked);
                });
            }

            // Test fungsi addFacility
            console.log('Testing facility containers...');
            console.log('General container:', document.getElementById('general-facilities-container'));
            console.log('Room container:', document.getElementById('room-facilities-container'));
        });
    </script>
@endsection