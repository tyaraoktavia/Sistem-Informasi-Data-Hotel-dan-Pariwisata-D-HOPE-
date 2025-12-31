@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 space-y-10">

        <!-- Header -->
        <div class="bg-gradient-to-r from-[#004A99] to-[#00ADEF] p-6 rounded-2xl shadow-lg text-white flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center space-x-3">
                <i class="fa-solid fa-umbrella-beach text-3xl"></i>
                <div>
                    <h2 class="text-2xl font-bold">Daftar Objek Wisata di Kabupaten Brebes</h2>
                    <p class="text-white/80 text-sm">Temukan tempat wisata terbaik untuk berlibur bersama keluarga.</p>
                </div>
            </div>

            <div class="bg-white/20 backdrop-blur-sm px-5 py-2 rounded-xl flex items-center space-x-2 shadow-md border border-white/30">
                <i class="fa-solid fa-map-location-dot text-white text-lg"></i>
                <span class="text-white font-semibold text-lg">
                    Total:
                    <span class="text-yellow-300" id="total-count">{{ $total }} Tempat</span>
                </span>
            </div>
        </div>

        <!-- Search -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 flex items-center gap-3">
            <i class="fa-solid fa-magnifying-glass text-gray-400 text-lg"></i>
            <input
                id="searchInput"
                type="text"
                placeholder="Ketik untuk mencari nama wisata atau lokasi..."
                class="w-full bg-transparent focus:outline-none text-gray-700 placeholder-gray-400">
        </div>

        <!-- LIST WRAPPER -->
        <div id="list-wrapper">
            @include('frontend.wisata.partials.list')
        </div>

    </div>
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const listWrapper = document.getElementById('list-wrapper');

    function debounce(func, delay) {
        let timeout;
        return (...args) => {
            clearTimeout(timeout);
            timeout = setTimeout(() => func(...args), delay);
        };
    }

    const liveSearch = debounce(() => {
        const keyword = searchInput.value;

        fetch(`/wisata?search=${keyword}`, {
            headers: { "X-Requested-With": "XMLHttpRequest" }
        })
        .then(res => res.text())
        .then(html => {
            listWrapper.innerHTML = html;
        });
    }, 300);

    searchInput.addEventListener('input', liveSearch);
</script>
@endsection
