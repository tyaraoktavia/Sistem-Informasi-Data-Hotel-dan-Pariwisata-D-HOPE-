@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 space-y-10">

        <!-- Header -->
        <div
            class="bg-gradient-to-r from-[#004A99] to-[#00ADEF] p-6 rounded-2xl shadow-lg text-white flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center space-x-3">
                <i class="fa-solid fa-hotel text-3xl"></i>
                <div>
                    <h2 class="text-2xl font-bold">Daftar Hotel di Kabupaten Brebes</h2>
                    <p class="text-white/80 text-sm">Temukan hotel terbaik di Kabupaten Brebes.</p>
                </div>
            </div>

            <div class="bg-white/20 px-5 py-2 rounded-xl flex items-center space-x-2 shadow-md border border-white/30">
                <i class="fa-solid fa-building text-white text-lg"></i>
                <span class="text-white font-semibold text-lg">Total: 
                    <span class="text-yellow-300" id="totalCount">{{ $hotels->total() }} Hotel</span>
                </span>
            </div>
        </div>

        <!-- Search -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 flex items-center gap-3">
            <i class="fa-solid fa-magnifying-glass text-gray-400 text-lg"></i>
            <input id="searchHotel" 
                type="text" 
                placeholder="Cari hotel atau lokasi..."
                class="w-full bg-transparent focus:outline-none text-gray-700 placeholder-gray-400">
        </div>

        <!-- Grid + Pagination Wrapper -->
        <div id="hotelWrapper">
            @include('frontend.hotel.partials.hotel_list')
        </div>

    </div>
</div>

<!-- AJAX Live Search -->
<script>
const input = document.getElementById('searchHotel');
const wrapper = document.getElementById('hotelWrapper');

function debounce(func, delay) {
    let t;
    return (...args) => {
        clearTimeout(t);
        t = setTimeout(() => func(...args), delay);
    }
}

const runSearch = debounce(() => {
    let keyword = input.value;

    fetch(`?search=${keyword}`, {
        headers: { "X-Requested-With": "XMLHttpRequest" }
    })
    .then(res => res.text())
    .then(html => wrapper.innerHTML = html);
}, 300);

input.addEventListener('input', runSearch);
</script>

@endsection
