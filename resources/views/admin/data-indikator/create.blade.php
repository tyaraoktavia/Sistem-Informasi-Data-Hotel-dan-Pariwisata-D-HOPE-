@extends('layouts.admin')

@section('page-title', 'Input Data Indikator (Batch)')

@section('content')
<div class="space-y-8 pb-12">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="prose">
             <h2 class="text-xl font-bold text-gray-800">Input Data Bulanan</h2>
             <p class="text-sm text-gray-500">Pilih periode global di bawah ini, lalu isi data untuk setiap indikator.</p>
        </div>
        <div class="flex items-center gap-4 bg-white p-3 rounded-lg shadow-sm border border-gray-200">
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Periode Bulan</label>
                <select id="global-bulan" class="w-40 text-sm rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-1.5">
                    @php
                        $bulans = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                        $currentMonth = old('bulan', date('n'));
                    @endphp
                    @foreach($bulans as $index => $nama)
                        <option value="{{ $index + 1 }}" {{ $currentMonth == ($index + 1) ? 'selected' : '' }}>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Periode Tahun</label>
                <select id="global-tahun" class="w-28 text-sm rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-1.5">
                    @php $currentYear = old('tahun', date('Y')); @endphp
                    @for($i = date('Y'); $i >= 2024; $i--)
                        <option value="{{ $i }}" {{ $currentYear == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
        </div>
        <a href="{{ route('admin.data-indikator.index') }}" class="text-gray-500 hover:text-gray-700">
            &larr; Lihat Semua Data
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- 1. TPK --}}
        @include('admin.data-indikator.partials.form-card', [
            'title' => 'TPK (Tingkat Penghunian Kamar)',
            'jenis' => 'TPK',
            'icon' => 'bed',
            'type' => 'hotel'
        ])

        {{-- 2. RLM --}}
        @include('admin.data-indikator.partials.form-card', [
            'title' => 'RLM (Rata-rata Lama Menginap)',
            'jenis' => 'RLM',
            'icon' => 'clock',
            'type' => 'hotel'
        ])

        {{-- 3. TPGK --}}
        @include('admin.data-indikator.partials.form-card', [
            'title' => 'TPGK (Tingkat Penggunaan Ganda Kamar)',
            'jenis' => 'TPGK',
            'icon' => 'users',
            'type' => 'hotel'
        ])

        {{-- 4. TPTT --}}
        @include('admin.data-indikator.partials.form-card', [
            'title' => 'TPTT (Tingkat Penghunian Tempat Tidur)',
            'jenis' => 'TPTT',
            'icon' => 'archive',
            'type' => 'hotel'
        ])

        {{-- 5. Wisnus Asal --}}
        @include('admin.data-indikator.partials.form-card', [
            'title' => 'Wisnus Asal',
            'jenis' => 'Wisnus Asal',
            'icon' => 'map-pin',
            'type' => 'wisnus'
        ])

        {{-- 6. Wisnus Tujuan --}}
        @include('admin.data-indikator.partials.form-card', [
            'title' => 'Wisnus Tujuan',
            'jenis' => 'Wisnus Tujuan',
            'icon' => 'flag',
            'type' => 'wisnus'
        ])

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const globalBulan = document.getElementById('global-bulan');
        const globalTahun = document.getElementById('global-tahun');
        
        // Select all individual form inputs for month and year
        const formBulans = document.querySelectorAll('select.form-bulan');
        const formTahuns = document.querySelectorAll('select.form-tahun');

        // Function to sync global values to individual forms
        function syncPeriode() {
            const bulanVal = globalBulan.value;
            const tahunVal = globalTahun.value;

            formBulans.forEach(el => el.value = bulanVal);
            formTahuns.forEach(el => el.value = tahunVal);

            // Save to localStorage so it persists after refresh/submit
            localStorage.setItem('global_bulan', bulanVal);
            localStorage.setItem('global_tahun', tahunVal);
        }

        // Initialize from localStorage if exists
        const savedBulan = localStorage.getItem('global_bulan');
        const savedTahun = localStorage.getItem('global_tahun');

        if(savedBulan) globalBulan.value = savedBulan;
        if(savedTahun) globalTahun.value = savedTahun;

        // Sync initially
        syncPeriode();

        // Listen for changes
        globalBulan.addEventListener('change', syncPeriode);
        globalTahun.addEventListener('change', syncPeriode);

        // --- Logic to Persist Form Data (bintang, non_bintang, gabungan, etc) ---
        // We will use localStorage to store values on change, and clear them only when *that specific* form is submitted successfully.
        // However, standard form submission reloads the page.
        // A simple approach: save all inputs to localStorage on change.
        
        const allDataInputs = document.querySelectorAll('input[type="number"]');

        allDataInputs.forEach(input => {
            const key = 'draft_' + input.getAttribute('name') + '_' + input.closest('form').querySelector('input[name="jenis"]').value;
            
            // Restore from storage if value is empty (and not just submitted)
            if (!input.value && localStorage.getItem(key)) {
                input.value = localStorage.getItem(key);
            }

            // Save on change
            input.addEventListener('input', function() {
                localStorage.setItem(key, this.value);
            });
        });

        // Clear storage for the specific form on submit
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function() {
                const inputs = this.querySelectorAll('input[type="number"]');
                inputs.forEach(input => {
                    const key = 'draft_' + input.getAttribute('name') + '_' + this.querySelector('input[name="jenis"]').value;
                    localStorage.removeItem(key);
                });
            });
        });
    });
</script>
@endsection
