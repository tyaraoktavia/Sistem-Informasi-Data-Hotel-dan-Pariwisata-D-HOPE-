@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-teal-50">
        <div class="container mx-auto px-6 py-8">

            <!-- Welcome Section -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
                    <!-- Left Side -->
                    <div class="flex-1">
                        <h2 class="text-5xl font-script text-blue-600 mb-4" style="font-family: 'Brush Script MT', cursive;">
                            Selamat Datang
                        </h2>
                        <h3 class="text-6xl font-script text-orange-500 mb-6"
                            style="font-family: 'Brush Script MT', cursive;">
                            D'HOPE
                        </h3>
                        <p class="text-gray-600 mb-6">
                            Sistem Informasi Untuk Pengecekan<br>
                            Informasi Pariwisata Kabupaten Brebes
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <a href="mailto:info@bpsbrebes.go.id"
                                class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 flex items-center space-x-2 transition">
                                <i class="fas fa-envelope"></i>
                                <span>Email Hubungi</span>
                            </a>
                            <a href="{{ route('contact.index') }}"
                                class="bg-orange-500 text-white px-6 py-3 rounded-lg hover:bg-orange-600 flex items-center space-x-2 transition">
                                <i class="fas fa-comments"></i>
                                <span>Kirimkan Pesan</span>
                            </a>
                        </div>
                    </div>

                    <!-- Right Side - Data Cards -->
                    <div class="flex-1 space-y-4 w-full">
                        <!-- Provinsi Jawa Tengah -->
                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-6 border-l-4 border-blue-500">
                            <h4 class="text-blue-700 font-semibold mb-4">Provinsi Jawa Tengah</h4>
                            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-blue-600">
                                        {{ number_format($provincialSummary['hotel_rooms'], 0, ',', '.') }}
                                    </div>
                                    <div class="text-xs text-gray-600 mt-1">Tingkat penghunian kamar hotel</div>
                                    <div class="text-xs text-blue-500">{{ $provincialSummary['latest_month'] }}
                                        {{ $provincialSummary['year'] }}</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-blue-600">{{ $provincialSummary['average_stay'] }}
                                    </div>
                                    <div class="text-xs text-gray-600 mt-1">Rata-Rata Lama Menginap</div>
                                    <div class="text-xs text-blue-500">{{ $provincialSummary['latest_month'] }}
                                        {{ $provincialSummary['year'] }}</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-blue-600">
                                        {{ number_format($provincialSummary['domestic_tourists'], 0, ',', '.') }}
                                    </div>
                                    <div class="text-xs text-gray-600 mt-1">Wisata Nusantara Asal</div>
                                    <div class="text-xs text-blue-500">{{ $provincialSummary['latest_month'] }}
                                        {{ $provincialSummary['year'] }}</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-blue-600">
                                        {{ number_format($provincialSummary['foreign_tourists'], 0, ',', '.') }}
                                    </div>
                                    <div class="text-xs text-gray-600 mt-1">Wisata Nusantara Tujuan</div>
                                    <div class="text-xs text-blue-500">{{ $provincialSummary['latest_month'] }}
                                        {{ $provincialSummary['year'] }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Kabupaten Brebes -->
                        <div
                            class="bg-gradient-to-r from-orange-50 to-orange-100 rounded-xl p-6 border-l-4 border-orange-500">
                            <h4 class="text-orange-700 font-semibold mb-4">Kabupaten Brebes</h4>
                            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-orange-600">
                                        {{ number_format($regencySummary['hotel_rooms'], 0, ',', '.') }}
                                    </div>
                                    <div class="text-xs text-gray-600 mt-1">Tingkat penghunian kamar hotel</div>
                                    <div class="text-xs text-orange-500">{{ $regencySummary['latest_month'] }}
                                        {{ $regencySummary['year'] }}</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-orange-600">{{ $regencySummary['average_stay'] }}
                                    </div>
                                    <div class="text-xs text-gray-600 mt-1">Rata-Rata Lama Menginap</div>
                                    <div class="text-xs text-orange-500">{{ $regencySummary['latest_month'] }}
                                        {{ $regencySummary['year'] }}</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-orange-600">
                                        {{ number_format($regencySummary['domestic_tourists'], 0, ',', '.') }}
                                    </div>
                                    <div class="text-xs text-gray-600 mt-1">Wisata Nusantara Asal</div>
                                    <div class="text-xs text-orange-500">{{ $regencySummary['latest_month'] }}
                                        {{ $regencySummary['year'] }}</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-orange-600">
                                        {{ number_format($regencySummary['foreign_tourists'], 0, ',', '.') }}
                                    </div>
                                    <div class="text-xs text-gray-600 mt-1">Wisata Nusantara Tujuan</div>
                                    <div class="text-xs text-orange-500">{{ $regencySummary['latest_month'] }}
                                        {{ $regencySummary['year'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div
                    class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition cursor-pointer border-t-4 border-blue-500">
                    <div class="text-4xl mb-4">🏨</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Hotel & Penginapan</h3>
                    <p class="text-gray-600 text-sm mb-4">Temukan hotel & penginapan terbaik yang ada di Kabupaten Brebes
                    </p>
                    <a href="{{ route('frontend.hotel.index') }}"
                        class="text-blue-500 font-semibold text-sm hover:text-blue-700">
                        Lihat Semua →
                    </a>
                </div>

                <div
                    class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition cursor-pointer border-t-4 border-green-500">
                    <div class="text-4xl mb-4">🏖️</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Objek Wisata</h3>
                    <p class="text-gray-600 text-sm mb-4">Jelajahi berbagai destinasi wisata menarik yang ada di Kabupaten
                        Brebes</p>
                    <a href="{{ route('frontend.wisata.index') }}"
                        class="text-green-500 font-semibold text-sm hover:text-green-700">
                        Lihat Semua →
                    </a>
                </div>

                <div
                    class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition cursor-pointer border-t-4 border-orange-500">
                    <div class="text-4xl mb-4">📊</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Statistik Pariwisata</h3>
                    <p class="text-gray-600 text-sm mb-4">Data dan statistik lengkap pariwisata Kabupaten Brebes</p>
                    <a href="#indikator" class="text-orange-500 font-semibold text-sm hover:text-orange-700">
                        Lihat Data →
                    </a>
                </div>
            </div>

            <!-- Indikator Section -->
            <div id="indikator" class="bg-gradient-to-r from-[#00ADEF] to-[#FFA500] rounded-2xl shadow-xl p-6 mb-8">
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-6 gap-4">
                    <h2 class="text-2xl font-bold text-white flex items-center space-x-3">
                        <i class="fas fa-chart-line"></i>
                        <span>Indikator Pariwisata</span>
                    </h2>

                    <form method="GET" action="{{ route('home') }}" class="flex flex-wrap gap-4">
                        <select name="year"
                            class="bg-white rounded-lg px-4 py-2 text-gray-700 focus:ring-2 focus:ring-white">
                            <option value="">Pilih Tahun</option>
                            @foreach ($availableYears as $availYear)
                                <option value="{{ $availYear }}" {{ $year == $availYear ? 'selected' : '' }}>
                                    {{ $availYear }}
                                </option>
                            @endforeach
                        </select>

                        <select name="region"
                            class="bg-white rounded-lg px-4 py-2 text-gray-700 focus:ring-2 focus:ring-white">
                            <option value="regency" {{ $region == 'regency' ? 'selected' : '' }}>Kabupaten Brebes</option>
                            <option value="provincial" {{ $region == 'provincial' ? 'selected' : '' }}>Provinsi Jawa Tengah
                            </option>
                        </select>

                        <button type="submit"
                            class="bg-white text-blue-500 px-6 py-2 rounded-lg font-semibold hover:bg-blue-50 transition">
                            Tampilkan
                        </button>
                    </form>
                </div>

                <!-- Charts Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <!-- TPK Chart -->
                    <div class="bg-white rounded-xl p-6">
                        <div class="flex items-start mb-4">
                            <div class="text-3xl mr-4">📊</div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Tingkat Penghunian Kamar Hotel (TPK)</h3>
                                <p class="text-sm text-gray-600">Persentase kamar hotel yang terisi</p>
                            </div>
                        </div>
                        <div class="bg-blue-50 rounded-lg p-4" style="height: 300px;">
                            <canvas id="tpkChart"></canvas>
                        </div>
                    </div>

                    <!-- RLM Chart -->
                    <div class="bg-white rounded-xl p-6">
                        <div class="flex items-start mb-4">
                            <div class="text-3xl mr-4">🛏️</div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Rata-rata Lama Menginap</h3>
                                <p class="text-sm text-gray-600">Rata-rata durasi menginap tamu</p>
                            </div>
                        </div>
                        <div class="bg-green-50 rounded-lg p-4" style="height: 300px;">
                            <canvas id="rlmChart"></canvas>
                        </div>
                    </div>

                    <!-- Visitor Chart -->
                    <div class="bg-white rounded-xl p-6">
                        <div class="flex items-start mb-4">
                            <div class="text-3xl mr-4">👥</div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Jumlah Pengunjung Objek Wisata</h3>
                                <p class="text-sm text-gray-600">Total kunjungan wisatawan</p>
                            </div>
                        </div>
                        <div class="bg-orange-50 rounded-lg p-4" style="height: 300px;">
                            <canvas id="visitorChart"></canvas>
                        </div>
                    </div>

                    <!-- Tourist Origin Chart -->
                    <div class="bg-white rounded-xl p-6">
                        <div class="flex items-start mb-4">
                            <div class="text-3xl mr-4">✈️</div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Wisata Nusantara Asal</h3>
                                <p class="text-sm text-gray-600">Wisatawan dari daerah asal</p>
                            </div>
                        </div>
                        <div class="bg-green-50 rounded-lg p-4" style="height: 300px;">
                            <canvas id="originChart"></canvas>
                        </div>
                    </div>

                    <!-- Tourist Destination Chart -->
                    <div class="bg-white rounded-xl p-6 lg:col-span-2">
                        <div class="flex items-start mb-4">
                            <div class="text-3xl mr-4">🎯</div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Wisata Nusantara Tujuan</h3>
                                <p class="text-sm text-gray-600">Wisatawan ke daerah tujuan</p>
                            </div>
                        </div>
                        <div class="bg-blue-50 rounded-lg p-4" style="height: 300px;">
                            <canvas id="destinationChart"></canvas>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // TPK Chart
        const tpkCtx = document.getElementById('tpkChart').getContext('2d');
        new Chart(tpkCtx, {
            type: 'line',
            data: {
                labels: @json($chartData['tpk']['labels']),
                datasets: [{
                    label: 'TPK (%)',
                    data: @json($chartData['tpk']['values']),
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // RLM Chart
        const rlmCtx = document.getElementById('rlmChart').getContext('2d');
        new Chart(rlmCtx, {
            type: 'line',
            data: {
                labels: @json($chartData['rlm_domestic']['labels']),
                datasets: [{
                    label: 'Domestik',
                    data: @json($chartData['rlm_domestic']['values']),
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true
                    }
                }
            }
        });

        // Visitor Chart
        const visitorCtx = document.getElementById('visitorChart').getContext('2d');
        new Chart(visitorCtx, {
            type: 'bar',
            data: {
                labels: @json($chartData['visitor']['labels']),
                datasets: [{
                    label: 'Pengunjung',
                    data: @json($chartData['visitor']['values']),
                    backgroundColor: '#F97316'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Origin Chart
        const originCtx = document.getElementById('originChart').getContext('2d');
        new Chart(originCtx, {
            type: 'bar',
            data: {
                labels: @json($chartData['tourist_origin']['labels']),
                datasets: [{
                    label: 'Wisatawan Asal',
                    data: @json($chartData['tourist_origin']['values']),
                    backgroundColor: '#10B981'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        // Destination Chart
        const destCtx = document.getElementById('destinationChart').getContext('2d');
        new Chart(destCtx, {
            type: 'bar',
            data: {
                labels: @json($chartData['tourist_destination']['labels']),
                datasets: [{
                    label: 'Wisatawan Tujuan',
                    data: @json($chartData['tourist_destination']['values']),
                    backgroundColor: '#3B82F6'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>
@endsection
