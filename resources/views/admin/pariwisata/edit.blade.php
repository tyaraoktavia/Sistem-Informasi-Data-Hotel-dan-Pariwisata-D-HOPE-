@extends('layouts.admin')

@section('title', 'Edit Pariwisata')
@section('page-title', 'Edit Pariwisata: ' . $pariwisata->name)

@section('content')
<div class="space-y-6">
    <!-- Form Edit Pariwisata -->
    <form id="update-pariwisata-form" action="{{ route('admin.pariwisata.update', $pariwisata->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Informasi Dasar -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Informasi Dasar</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pariwisata *</label>
                    <input type="text" name="name" value="{{ old('name', $pariwisata->name) }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi *</label>
                    <textarea name="description" rows="5" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('description', $pariwisata->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap *</label>
                    <textarea name="address" rows="3" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('address', $pariwisata->address) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Latitude</label>
                        <input type="text" name="latitude" value="{{ old('latitude', $pariwisata->latitude) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Contoh: -7.025259">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Longitude</label>
                        <input type="text" name="longitude" value="{{ old('longitude', $pariwisata->longitude) }}"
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
                    <input type="text" name="phone" value="{{ old('phone', $pariwisata->phone) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $pariwisata->email) }}"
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
                    <input type="url" name="website" value="{{ old('website', $pariwisata->website) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Facebook</label>
                    <input type="url" name="facebook" value="{{ old('facebook', $pariwisata->facebook) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Instagram</label>
                    <input type="url" name="instagram" value="{{ old('instagram', $pariwisata->instagram) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Twitter</label>
                    <input type="url" name="twitter" value="{{ old('twitter', $pariwisata->twitter) }}"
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
                    {{ old('is_active', $pariwisata->is_active) ? 'checked' : '' }}
                    class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <label for="is_active" class="ml-2 text-sm text-gray-700">Pariwisata Aktif</label>
            </div>
        </div>
        @endif

        <!-- Submit Buttons -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.pariwisata.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Update Pariwisata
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
        <form id="upload-images-form" action="{{ route('admin.pariwisata.images.upload', $pariwisata) }}"
            method="POST" enctype="multipart/form-data" class="hidden mb-6 p-4 bg-gray-50 rounded-lg">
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
        @if ($pariwisata->images->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach ($pariwisata->images as $image)
            <div class="relative group">
                <img src="{{ $image->image_url }}" alt="{{ $pariwisata->name }}"
                    class="w-full h-48 object-cover rounded-lg">

                <!-- Primary Badge -->
                @if ($image->is_primary)
                <span class="absolute top-2 left-2 bg-blue-600 text-white text-xs px-2 py-1 rounded">
                    Gambar Utama
                </span>
                @endif

                <!-- Actions Overlay -->
                <div
                    class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity rounded-lg flex items-center justify-center space-x-2">
                    @if (!$image->is_primary)
                    <form action="{{ route('admin.pariwisata.images.set-primary', $pariwisata) }}"
                        method="POST">
                        @csrf
                        <input type="hidden" name="image_id" value="{{ $image->id }}">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                            Jadikan Utama
                        </button>
                    </form>
                    @endif

                    <form action="{{ route('admin.pariwisata.images.delete', [$pariwisata, $image]) }}"
                        method="POST" onsubmit="return confirm('Yakin ingin menghapus gambar ini?')">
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

    <!-- Harga Tiket Masuk -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Harga Tiket Masuk</h3>
            <button type="button" onclick="toggleTicketPriceForm()"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                Ubah Harga
            </button>
        </div>

        <!-- Display Current Price -->
        <div id="ticket-price-display">
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-600">Harga Tiket Saat Ini:</p>
                <p class="text-2xl font-bold text-gray-900">
                    Rp {{ number_format($pariwisata->ticket_price ?? 0, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <!-- Edit Form (Hidden by default) -->
        <form id="ticket-price-form" action="{{ route('admin.pariwisata.update', $pariwisata->id) }}" method="POST"
            class="hidden p-4 bg-gray-50 rounded-lg">
            @csrf
            @method('PUT')

            <!-- Hidden fields untuk validasi -->
            <input type="hidden" name="name" value="{{ $pariwisata->name }}">
            <input type="hidden" name="description" value="{{ $pariwisata->description }}">
            <input type="hidden" name="address" value="{{ $pariwisata->address }}">
            <input type="hidden" name="update_type" value="ticket_price">

            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Tiket Baru (Rp)</label>
                <input type="number" name="ticket_price"
                    value="{{ old('ticket_price', $pariwisata->ticket_price) }}" min="0" step="1000"
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Masukkan harga tiket">
            </div>

            <div class="flex space-x-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                    Simpan Harga
                </button>
                <button type="button" onclick="toggleTicketPriceForm()"
                    class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 text-sm">
                    Batal
                </button>
            </div>
        </form>
    </div>

    <!-- Fasilitas Umum -->
    <div id="facilities-section" class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Fasilitas Umum</h3>
            <button type="button" onclick="openFacilityModal()"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                + Tambah Fasilitas
            </button>
        </div>

        @if ($pariwisata->facilities->count() > 0)
        <div id="facilities-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
            @foreach ($pariwisata->facilities as $facility)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg facility-item"
                data-facility-id="{{ $facility->id }}">
                <span class="text-sm">{{ $facility->name }}</span>
                <form action="{{ route('admin.pariwisata.facilities.delete', [$pariwisata, $facility]) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">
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
        <p id="no-facilities-msg" class="text-gray-500 text-center py-8">Belum ada fasilitas umum.</p>
        @endif
    </div>
</div>

<!-- Modal untuk Tambah Fasilitas -->
<div id="facility-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Tambah Fasilitas Umum</h3>
            <button type="button" onclick="closeFacilityModal()" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Fasilitas *</label>
            <input type="text" id="facility-name-input"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                placeholder="Contoh: Mushola, Parkir, Toilet, dll">
        </div>

        <div class="flex space-x-2">
            <button type="button" onclick="handleAddFacility()"
                class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                Tambah
            </button>
            <button type="button" onclick="closeFacilityModal()"
                class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                Batal
            </button>
        </div>
    </div>
</div>

<script>
    // Debug flag
    const DEBUG = true;

    function log(message, data = '') {
        if (DEBUG) {
            console.log('[DEBUG]', message, data);
        }
    }

    function toggleTicketPriceForm() {
        const form = document.getElementById('ticket-price-form');
        const display = document.getElementById('ticket-price-display');

        if (form.classList.contains('hidden')) {
            form.classList.remove('hidden');
            display.classList.add('hidden');
        } else {
            form.classList.add('hidden');
            display.classList.remove('hidden');
        }
    }

    function openFacilityModal() {
        log('Opening facility modal');
        const modal = document.getElementById('facility-modal');
        const input = document.getElementById('facility-name-input');

        if (modal) {
            modal.classList.remove('hidden');
            log('Modal opened');
        } else {
            log('ERROR: Modal not found');
        }

        if (input) {
            input.value = '';
            setTimeout(() => input.focus(), 100);
        }
    }

    function closeFacilityModal() {
        log('Closing facility modal');
        const modal = document.getElementById('facility-modal');
        if (modal) {
            modal.classList.add('hidden');
        }

        const input = document.getElementById('facility-name-input');
        if (input) {
            input.value = '';
        }
    }

    function handleAddFacility() {
        log('handleAddFacility called');

        const facilityNameInput = document.getElementById('facility-name-input');
        if (!facilityNameInput) {
            log('ERROR: Input not found');
            alert('Error: Input tidak ditemukan');
            return;
        }

        const facilityName = facilityNameInput.value.trim();
        log('Facility name:', facilityName);

        if (!facilityName) {
            alert('Nama fasilitas tidak boleh kosong');
            return;
        }

        // Cari form utama
        const mainForm = document.getElementById('update-pariwisata-form');
        if (!mainForm) {
            log('ERROR: Form utama tidak ditemukan');
            alert('Error: Form tidak ditemukan');
            return;
        }
        log('Main form found');

        // Tambahkan input hidden ke form utama
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'facilities_new[]';
        input.value = facilityName;
        mainForm.appendChild(input);
        log('Hidden input added to form');

        // Cari atau buat container fasilitas
        let facilitiesContainer = document.getElementById('facilities-grid');
        const facilitySection = document.getElementById('facilities-section');

        if (!facilitiesContainer) {
            log('Grid not found, creating new one');

            // Hapus pesan "Belum ada fasilitas"
            const noFacilitiesMsg = document.getElementById('no-facilities-msg');
            if (noFacilitiesMsg) {
                noFacilitiesMsg.remove();
                log('No facilities message removed');
            }

            // Buat grid baru
            facilitiesContainer = document.createElement('div');
            facilitiesContainer.id = 'facilities-grid';
            facilitiesContainer.className = 'grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 mt-4';

            // Insert setelah heading
            if (facilitySection) {
                const headingDiv = facilitySection.querySelector('.flex.justify-between.items-center.mb-4');
                if (headingDiv) {
                    headingDiv.parentNode.insertBefore(facilitiesContainer, headingDiv.nextSibling);
                    log('Grid created and inserted');
                }
            }
        }

        // Tambahkan fasilitas ke grid
        const facilityDiv = document.createElement('div');
        facilityDiv.className =
            'flex items-center justify-between p-3 bg-blue-50 border-2 border-blue-200 rounded-lg facility-item-new';
        facilityDiv.innerHTML = `
            <span class="text-sm font-medium text-blue-900">${escapeHtml(facilityName)}</span>
            <button type="button" onclick="removeNewFacility(this, '${escapeHtml(facilityName)}')" class="text-red-600 hover:text-red-900 ml-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        `;
        facilitiesContainer.appendChild(facilityDiv);
        log('Facility added to grid:', facilityName);

        // Tutup modal
        closeFacilityModal();

        // Show success message
        showNotification('Fasilitas "' + facilityName + '" ditambahkan. Klik "Update Pariwisata" untuk menyimpan.',
            'success');
    }

    function removeNewFacility(button, facilityName) {
        log('Removing new facility:', facilityName);

        const facilityDiv = button.closest('.facility-item-new');
        if (!facilityDiv) {
            log('ERROR: Facility div not found');
            return;
        }

        // Hapus dari tampilan
        facilityDiv.remove();
        log('Facility removed from display');

        // Hapus dari input hidden
        const mainForm = document.getElementById('update-pariwisata-form');
        if (mainForm) {
            const inputs = mainForm.querySelectorAll('input[name="facilities_new[]"]');
            inputs.forEach(input => {
                if (input.value === facilityName) {
                    input.remove();
                    log('Hidden input removed');
                }
            });
        }

        // Cek apakah grid kosong
        const grid = document.getElementById('facilities-grid');
        if (grid && grid.children.length === 0) {
            grid.remove();

            const facilitySection = document.getElementById('facilities-section');
            const headingDiv = facilitySection.querySelector('.flex.justify-between.items-center.mb-4');

            const noMsg = document.createElement('p');
            noMsg.id = 'no-facilities-msg';
            noMsg.className = 'text-gray-500 text-center py-8';
            noMsg.textContent = 'Belum ada fasilitas umum.';
            headingDiv.parentNode.insertBefore(noMsg, headingDiv.nextSibling);
            log('No facilities message restored');
        }
    }



    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 ${
            type === 'success' ? 'bg-green-500' : 'bg-blue-500'
        } text-white`;
        notification.textContent = message;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    // Event listeners
    document.addEventListener('DOMContentLoaded', function() {
        log('DOM loaded');

        // Modal click outside
        const modal = document.getElementById('facility-modal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeFacilityModal();
                }
            });
            log('Modal event listener added');
        }

        // Enter key on input
        const input = document.getElementById('facility-name-input');
        if (input) {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    handleAddFacility();
                }
            });
            log('Input event listener added');
        }
    });
</script>
@endsection