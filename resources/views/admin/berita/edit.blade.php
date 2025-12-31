@extends('layouts.admin')

@section('page-title', 'Edit Berita Statistik')

@section('content')
    <div class="max-w-4xl bg-white rounded-lg shadow-md p-8">

        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">Edit Berita Statistik</h2>
            <a href="{{ route('admin.berita.index') }}" class="text-gray-500 hover:text-gray-700">
                &larr; Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Judul Berita</label>
                <input type="text" name="judul" value="{{ old('judul', $berita->judul) }}"
                    placeholder="Contoh: Perkembangan Pariwisata Kabupaten Brebes"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border"
                    required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bulan Periode</label>
                    <select name="bulan"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border"
                        required>
                        <option value="">Pilih Bulan</option>
                        @php
                            $bulans = [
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
                        @foreach ($bulans as $index => $nama)
                            <option value="{{ $index + 1 }}"
                                {{ old('bulan', $berita->bulan) == $index + 1 ? 'selected' : '' }}>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Periode</label>
                    <select name="tahun"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border"
                        required>
                        @php $currentYear = date('Y'); @endphp
                        @for ($i = $currentYear; $i >= $currentYear - 10; $i--)
                            <option value="{{ $i }}" {{ old('tahun', $berita->tahun) == $i ? 'selected' : '' }}>
                                {{ $i }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Link Download BRS (PDF/Dokumen)</label>
                <input type="url" name="link_download" value="{{ old('link_download', $berita->link_download) }}"
                    placeholder="https://brebeskab.bps.go.id/..."
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border"
                    required>
                <p class="text-xs text-gray-500 mt-1">Pastikan link diawali dengan http:// atau https://</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Singkat / Ringkasan</label>
                <textarea name="deskripsi" rows="4"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" required
                    placeholder="Masukkan ringkasan data statistik...">{{ old('deskripsi', $berita->deskripsi) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Upload Banner / Cover</label>

                @if ($berita->image_path)
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-2">Banner Saat Ini:</p>
                        <img src="{{ asset('storage/' . $berita->image_path) }}" alt="Current Banner"
                            class="h-40 rounded border shadow-sm">
                        <p class="text-xs text-gray-500 mt-1">Upload gambar baru untuk menggantinya (opsional)</p>
                    </div>
                @endif

                <div class="flex items-center justify-center w-full">
                    <label for="dropzone-file"
                        class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 20 16">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                            </svg>
                            <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Klik untuk upload gambar
                                    baru</span></p>
                            <p class="text-xs text-gray-500">JPG, PNG, atau JPEG (Max. 2MB)</p>
                        </div>
                        <input id="dropzone-file" type="file" name="image" class="hidden" accept="image/*" />
                    </label>
                </div>
                <div id="preview-container" class="mt-4 hidden">
                    <p class="text-sm text-gray-600 mb-2">Preview Gambar Baru:</p>
                    <img id="image-preview" src="#" alt="Preview" class="h-40 rounded border shadow-sm">
                </div>
            </div>

            <div class="pt-4 flex gap-3">
                <button type="submit"
                    class="flex-1 bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 transition shadow-md">
                    💾 Update Berita
                </button>
                <a href="{{ route('admin.berita.index') }}"
                    class="flex-1 bg-gray-300 text-gray-700 font-bold py-3 px-4 rounded-lg hover:bg-gray-400 transition shadow-md text-center">
                    ✖ Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        const imageInput = document.getElementById('dropzone-file');
        const previewContainer = document.getElementById('preview-container');
        const imagePreview = document.getElementById('image-preview');

        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                // Validasi ukuran file (max 2MB)
                if (file.size > 2048000) {
                    alert('Ukuran file terlalu besar! Maksimal 2MB');
                    this.value = '';
                    return;
                }

                // Validasi tipe file
                const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Format file tidak didukung! Gunakan JPG, PNG, atau JPEG');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection
