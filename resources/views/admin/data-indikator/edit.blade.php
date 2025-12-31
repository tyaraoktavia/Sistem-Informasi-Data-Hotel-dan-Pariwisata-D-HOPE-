@extends('layouts.admin')

@section('page-title', 'Edit Data Indikator')

@section('content')
<div class="max-w-4xl bg-white rounded-lg shadow-md p-8">
    
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-xl font-bold text-gray-800">Edit Data Indikator</h2>
        <a href="{{ route('admin.data-indikator.index') }}" class="text-gray-500 hover:text-gray-700">
            &larr; Kembali
        </a>
    </div>

    <form action="{{ route('admin.data-indikator.update', $dataIndikator->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Indikator</label>
                <select name="jenis" id="jenis" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" required>
                    <option value="TPK" {{ old('jenis', $dataIndikator->jenis) == 'TPK' ? 'selected' : '' }}>TPK (Tingkat Penghunian Kamar)</option>
                    <option value="RLM" {{ old('jenis', $dataIndikator->jenis) == 'RLM' ? 'selected' : '' }}>RLM (Rata-rata Lama Menginap)</option>
                    <option value="TPGK" {{ old('jenis', $dataIndikator->jenis) == 'TPGK' ? 'selected' : '' }}>TPGK (Tingkat Penggunaan Ganda Kamar)</option>
                    <option value="TPTT" {{ old('jenis', $dataIndikator->jenis) == 'TPTT' ? 'selected' : '' }}>TPTT (Tingkat Penghunian Tempat Tidur)</option>
                    <option value="Wisnus Asal" {{ old('jenis', $dataIndikator->jenis) == 'Wisnus Asal' ? 'selected' : '' }}>Wisnus Asal</option>
                    <option value="Wisnus Tujuan" {{ old('jenis', $dataIndikator->jenis) == 'Wisnus Tujuan' ? 'selected' : '' }}>Wisnus Tujuan</option>
                </select>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                 <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bulan</label>
                    <select name="bulan" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" required>
                        @php
                            $bulans = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                        @endphp
                        @foreach($bulans as $index => $nama)
                            <option value="{{ $index + 1 }}" {{ old('bulan', $dataIndikator->bulan) == ($index + 1) ? 'selected' : '' }}>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                    <select name="tahun" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" required>
                        @php $currentYear = date('Y'); @endphp
                        @for($i = $currentYear; $i >= 2024; $i--)
                            <option value="{{ $i }}" {{ old('tahun', $dataIndikator->tahun) == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
            </div>
        </div>

        @php
            $isWisnus = in_array($dataIndikator->jenis, ['Wisnus Asal', 'Wisnus Tujuan']);
            $step = $isWisnus ? '0.001' : '0.01';
            $placeholder = $isWisnus ? '0.000' : '0.00';
        @endphp

        <!-- Input Group: Hotel/Akomodasi (TPK, RLM, etc) -->
        <div id="group-hotel" class="{{ $isWisnus ? 'hidden' : '' }} space-y-4 border p-4 rounded bg-gray-50">
            <h3 class="font-semibold text-gray-700">Data Akomodasi</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bintang</label>
                    <input type="number" step="{{ $step }}" name="bintang" value="{{ old('bintang', $dataIndikator->bintang) }}" 
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="{{ $placeholder }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Non Bintang</label>
                    <input type="number" step="{{ $step }}" name="non_bintang" value="{{ old('non_bintang', $dataIndikator->non_bintang) }}" 
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="{{ $placeholder }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gabungan</label>
                    <input type="number" step="{{ $step }}" name="gabungan" value="{{ old('gabungan', $dataIndikator->gabungan) }}" 
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="{{ $placeholder }}">
                </div>
            </div>
        </div>

        <!-- Input Group: Wisnus -->
        <div id="group-wisnus" class="hidden space-y-4 border p-4 rounded bg-gray-50">
            <h3 class="font-semibold text-gray-700">Data Wisnus</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Wisnus</label>
                <input type="number" step="0.001" name="jumlah_wisnus" value="{{ old('jumlah_wisnus', $dataIndikator->jumlah_wisnus) }}" 
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2.5 border" placeholder="0.000">
            </div>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 transition shadow-md">
                Update Data
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jenisSelect = document.getElementById('jenis');
        const groupHotel = document.getElementById('group-hotel');
        const groupWisnus = document.getElementById('group-wisnus');

        function toggleInputs() {
            const val = jenisSelect.value;
            // Hide all first
            groupHotel.classList.add('hidden');
            groupWisnus.classList.add('hidden');

            if (['TPK', 'RLM', 'TPGK', 'TPTT'].includes(val)) {
                groupHotel.classList.remove('hidden');
            } else if (['Wisnus Asal', 'Wisnus Tujuan'].includes(val)) {
                groupWisnus.classList.remove('hidden');
            }
        }

        jenisSelect.addEventListener('change', toggleInputs);
        toggleInputs(); // Run on load
    });
</script>
@endsection
