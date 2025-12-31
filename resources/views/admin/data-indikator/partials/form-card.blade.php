<div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-100">
    <div class="bg-blue-50 px-6 py-3 border-b border-blue-100 flex items-center justify-between">
        <h3 class="font-bold text-blue-800 flex items-center gap-2">
            {{-- Icon placeholder logic --}}
            @if($icon == 'bed') <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            @elseif($icon == 'clock') <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            @elseif($icon == 'users') <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            @elseif($icon == 'archive') <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
            @else <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
            @endif
            {{ $title }}
        </h3>
    </div>
    
    <div class="p-6">
        <form action="{{ route('admin.data-indikator.store') }}" method="POST">
            @csrf
            <input type="hidden" name="jenis" value="{{ $jenis }}">
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Bulan</label>
                    <select name="bulan" class="form-bulan w-full text-sm rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-1.5" required>
                        @php
                            $bulans = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                            $currentMonth = date('n');
                        @endphp
                        @foreach($bulans as $idx => $nama)
                            <option value="{{ $idx + 1 }}" {{ $currentMonth == ($idx + 1) ? 'selected' : '' }}>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Tahun</label>
                    <select name="tahun" class="form-tahun w-full text-sm rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-1.5" required>
                        @php $currentYear = date('Y'); @endphp
                        @for($i = $currentYear; $i >= 2024; $i--)
                            <option value="{{ $i }}" {{ $currentYear == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            @if($type == 'hotel')
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <label class="w-24 text-sm font-medium text-gray-600">Bintang</label>
                        <input type="number" step="0.01" name="bintang" class="flex-1 rounded border-gray-300 text-sm py-1.5 focus:border-blue-500 focus:ring-blue-500" placeholder="0.00">
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="w-24 text-sm font-medium text-gray-600">Non Bintang</label>
                        <input type="number" step="0.01" name="non_bintang" class="flex-1 rounded border-gray-300 text-sm py-1.5 focus:border-blue-500 focus:ring-blue-500" placeholder="0.00">
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="w-24 text-sm font-medium text-gray-600">Gabungan</label>
                        <input type="number" step="0.01" name="gabungan" class="flex-1 rounded border-gray-300 text-sm py-1.5 focus:border-blue-500 focus:ring-blue-500" placeholder="0.00">
                    </div>
                </div>
            @else
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <label class="w-28 text-sm font-medium text-gray-600">Jumlah Wisnus</label>
                        <input type="number" step="0.001" name="jumlah_wisnus" class="flex-1 rounded border-gray-300 text-sm py-1.5 focus:border-blue-500 focus:ring-blue-500" placeholder="0.000">
                    </div>
                </div>
            @endif

            <div class="mt-6">
                <button type="submit" class="w-full bg-blue-600 text-white text-sm font-semibold py-2 px-4 rounded hover:bg-blue-700 transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Simpan {{ $jenis }}
                </button>
            </div>
        </form>
    </div>
</div>