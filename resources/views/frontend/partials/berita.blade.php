<div id="berita" class="mt-20 space-y-10">
    <div class="flex items-center justify-between bg-gradient-to-r from-[#004A99] to-[#00ADEF] p-6 rounded-2xl shadow-lg text-white">
        <div class="flex items-center gap-3">
            <i class="fa-solid fa-newspaper text-3xl"></i>
            <h2 class="text-2xl font-bold">Berita Resmi Statistik Pariwisata</h2>
        </div>
        <a href="{{ route('frontend.berita.index') }}"
            class="flex items-center gap-2 bg-white text-sky-600 px-4 py-2 rounded-full hover:bg-yellow-400 hover:text-white transition transform hover:scale-105">
            Selengkapnya <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div class="bg-white p-5 rounded-xl shadow-md flex flex-col md:flex-row md:items-center md:justify-center gap-4 text-center">
        <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto justify-center">
            
            <select id="filter-periode" class="flex-1 md:w-64 rounded-lg border-gray-300 shadow-sm focus:ring-[#00ADEF] focus:border-[#00ADEF] cursor-pointer text-center">
                <option value="">-- Pilih Periode --</option>
                <option value="1">Januari - Maret</option>
                <option value="2">April - Juni</option>
                <option value="3">Juli - September</option>
                <option value="4">Oktober - Desember</option>
            </select>

            <select id="filter-tahun" class="flex-1 md:w-48 rounded-lg border-gray-300 shadow-sm focus:ring-[#00ADEF] focus:border-[#00ADEF] cursor-pointer text-center">
                @php $currentYear = date('Y'); @endphp
                @foreach(range($currentYear, $currentYear - 2) as $year)
                    <option value="{{ $year }}" {{ $year == 2025 ? 'selected' : '' }}>{{ $year }}</option>
                @endforeach
            </select>
        </div>

        <button id="btn-tampilkan" class="px-8 py-2 bg-[#00ADEF] text-white rounded-lg shadow-md font-semibold hover:bg-[#008bb3] transition flex items-center justify-center gap-2">
            <i class="fa-solid fa-magnifying-glass"></i> Tampilkan
        </button>
    </div>
    
    <div id="berita-grid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @include('frontend.partials.berita-cards', ['beritas' => $latestBeritas])
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#btn-tampilkan').on('click', function(e) {
            e.preventDefault();

            let periode = $('#filter-periode').val();
            let tahun = $('#filter-tahun').val();
            let btn = $(this);
            let originalText = btn.html();

            btn.html('<i class="fa-solid fa-spinner fa-spin"></i> Loading...').prop('disabled', true);

            $.ajax({
                url: "{{ route('frontend.berita.filter') }}",
                type: "GET",
                data: {
                    periode: periode,
                    tahun: tahun
                },
                success: function(response) {
                    $('#berita-grid').html(response);
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    alert('Gagal mengambil data.');
                },
                complete: function() {
                    btn.html(originalText).prop('disabled', false);
                }
            });
        });
    });
</script>