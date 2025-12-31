<div id="indikator" class="w-full bg-[#E5F6FD]  rounded-3xl mt-10" x-data="indikatorApp()">

    <!-- Top Bar: Header & Filters -->
    <div class="bg-[#00ADEF] rounded-2xl p-6 shadow-xl text-white">
        <div class="flex flex-col xl:flex-row items-start xl:items-center justify-between gap-6">
            <!-- Title -->
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-chart-line text-4xl"></i>
                <h2 class="text-3xl font-bold italic tracking-tight">Indikator Pariwisata</h2>
            </div>

            <!-- Filters & Controls -->
            <div class="flex flex-col gap-4 w-full xl:w-auto">
                <div class="flex flex-wrap gap-3 items-stretch justify-end">

                    <!-- Wilayah -->
                    <div class="relative min-w-[100px] flex-grow md:flex-grow-0">
                        <select
                            class="appearance-none w-full h-full bg-white text-gray-700 text-sm rounded-xl border-none shadow-sm focus:ring-2 focus:ring-white/50 block p-3 pr-10 cursor-pointer font-semibold transition-all hover:bg-gray-50">
                            <option selected>Kabupaten Brebes</option>
                        </select>
                        <div
                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Periode -->
                    <div class="relative min-w-[100px] flex-grow md:flex-grow-0">
                        <select x-model="filter.period"
                            class="appearance-none w-full h-full bg-white text-gray-700 text-sm rounded-xl border-none shadow-sm focus:ring-2 focus:ring-white/50 block p-3 pr-10 cursor-pointer font-semibold transition-all hover:bg-gray-50">
                            <option value="1-3">Januari - Maret</option>
                            <option value="4-6">April - Juni</option>
                            <option value="7-9">Juli - September</option>
                            <option value="10-12">Oktober - Desember</option>
                            <option value="1-12">Januari - Desember</option>
                        </select>
                        <div
                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Tahun -->
                    <div class="relative min-w-[100px] flex-grow md:flex-grow-0">
                        <select x-model="filter.year"
                            class="appearance-none w-full h-full bg-white text-gray-700 text-sm rounded-xl border-none shadow-sm focus:ring-2 focus:ring-white/50 block p-3 pr-10 cursor-pointer font-semibold transition-all hover:bg-gray-50">
                            @php $currentYear = date('Y'); @endphp
                            @for ($i = $currentYear; $i >= 2024; $i--)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                        <div
                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Button Tampilkan -->
                    <button @click="fetchData()"
                        class="bg-white text-[#00ADEF] hover:bg-gray-50 font-bold rounded-xl text-sm px-6 transition shadow-sm h-[46px] flex items-center justify-center transform active:scale-95 border-none">
                        Tampilkan
                    </button>
                </div>

                <!-- Checkboxes inside a white card -->
                <div
                    class="bg-white/90 backdrop-blur-sm p-3 px-6 rounded-xl shadow-sm flex flex-wrap gap-x-4 gap-y-2 justify-center xl:justify-end text-sm font-bold text-gray-700">
                    <label class="inline-flex items-center cursor-pointer group">
                        <input type="checkbox" value="TPK" x-model="visibleCharts"
                            class="form-checkbox h-4 w-4 text-[#00ADEF] border-gray-300 rounded focus:ring-[#00ADEF]">
                        <span class="ml-2 group-hover:text-[#00ADEF] transition-colors">TPK</span>
                    </label>
                    <label class="inline-flex items-center cursor-pointer group">
                        <input type="checkbox" value="RLM" x-model="visibleCharts"
                            class="form-checkbox h-4 w-4 text-[#00ADEF] border-gray-300 rounded focus:ring-[#00ADEF]">
                        <span class="ml-2 group-hover:text-[#00ADEF] transition-colors">RLM</span>
                    </label>
                    <label class="inline-flex items-center cursor-pointer group">
                        <input type="checkbox" value="TPGK" x-model="visibleCharts"
                            class="form-checkbox h-4 w-4 text-[#00ADEF] border-gray-300 rounded focus:ring-[#00ADEF]">
                        <span class="ml-2 group-hover:text-[#00ADEF] transition-colors">TPGK</span>
                    </label>
                    <label class="inline-flex items-center cursor-pointer group">
                        <input type="checkbox" value="TPTT" x-model="visibleCharts"
                            class="form-checkbox h-4 w-4 text-[#00ADEF] border-gray-300 rounded focus:ring-[#00ADEF]">
                        <span class="ml-2 group-hover:text-[#00ADEF] transition-colors">TPTT</span>
                    </label>
                    <label class="inline-flex items-center cursor-pointer group">
                        <input type="checkbox" value="Wisnus Asal" x-model="visibleCharts"
                            class="form-checkbox h-4 w-4 text-[#00ADEF] border-gray-300 rounded focus:ring-[#00ADEF]">
                        <span class="ml-2 group-hover:text-[#00ADEF] transition-colors">Wisnus Asal</span>
                    </label>
                    <label class="inline-flex items-center cursor-pointer group">
                        <input type="checkbox" value="Wisnus Tujuan" x-model="visibleCharts"
                            class="form-checkbox h-4 w-4 text-[#00ADEF] border-gray-300 rounded focus:ring-[#00ADEF]">
                        <span class="ml-2 group-hover:text-[#00ADEF] transition-colors">Wisnus Tujuan</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Container -->
    <div class="space-y-8 mt-10">

        @php
            $charts = [
                'TPK' => [
                    'color' => 'blue',
                    'icon' => 'fa-hotel',
                    'title' => 'Tingkat Penghunian Kamar Hotel (TPK)',
                    'desc' =>
                        'Jumlah kamar yang telah disewakan/dihuni dibandingkan dengan jumlah kamar yang tersedia di hotel tersebut.',
                    'source' => 'Survei Tingkat Hunian Kamar Hotel BPS, diolah',
                ],
                'RLM' => [
                    'color' => 'green',
                    'icon' => 'fa-bed',
                    'title' => 'Rata-rata Lamanya Tamu Menginap',
                    'desc' =>
                        'Banyaknya malam tempat tidur yang dipakai dibagi dengan banyaknya tamu yang datang menginap.',
                    'source' => 'Survei Tingkat Hunian Kamar Hotel BPS, diolah',
                ],
                'TPGK' => [
                    'color' => 'orange',
                    'icon' => 'fa-umbrella-beach',
                    'title' => 'Tingkat Penggunaan Ganda Kamar (TPGK)',
                    'desc' => 'Indikasi penggunaan kamar ganda pada hotel berbintang dan non bintang.',
                    'source' => 'Survei Hotel BPS, diolah',
                ],
                'TPTT' => [
                    'color' => 'purple',
                    'icon' => 'fa-box-archive',
                    'title' => 'Tingkat Penghunian Tempat Tidur (TPTT)',
                    'desc' => 'Persentase penggunaan tempat tidur yang tersedia di akomodasi.',
                    'source' => 'Survei Hotel BPS, diolah',
                ],
                'Wisnus Asal' => [
                    'color' => 'teal',
                    'icon' => 'fa-map-location-dot',
                    'title' => 'Wisata Nusantara Asal',
                    'desc' => 'Banyaknya wisatawan nusantara berdasarkan kota asal perjalanan.',
                    'source' => 'MPD (Mobile Positioning Data)',
                ],
                'Wisnus Tujuan' => [
                    'color' => 'indigo',
                    'icon' => 'fa-map-marked-alt',
                    'title' => 'Wisata Nusantara Tujuan',
                    'desc' => 'Banyaknya wisatawan nusantara berdasarkan kota tujuan perjalanan.',
                    'source' => 'MPD (Mobile Positioning Data)',
                ],
            ];
            $colorMap = [
                'blue' => ['bg' => 'bg-blue-50', 'text' => 'text-[#00ADEF]', 'border' => 'border-l-[#00ADEF]'],
                'green' => ['bg' => 'bg-green-50', 'text' => 'text-green-600', 'border' => 'border-l-green-500'],
                'orange' => ['bg' => 'bg-orange-50', 'text' => 'text-orange-600', 'border' => 'border-l-orange-500'],
                'purple' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'border' => 'border-l-purple-500'],
                'teal' => ['bg' => 'bg-teal-50', 'text' => 'text-teal-600', 'border' => 'border-l-teal-500'],
                'indigo' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'border' => 'border-l-indigo-500'],
            ];
        @endphp

        @foreach ($charts as $key => $meta)
            @php $c = $colorMap[$meta['color']]; @endphp
            <!-- Row: {{ $key }} -->
            <div x-show="visibleCharts.includes('{{ $key }}')" x-transition class="grid lg:grid-cols-3 gap-6">
                <!-- Info Card -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border {{ $c['border'] }} flex flex-col justify-center">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="p-3 {{ $c['bg'] }} rounded-lg {{ $c['text'] }}">
                            <i class="fa-solid {{ $meta['icon'] }} text-2xl"></i>
                        </div>
                        <h3 class="font-bold text-lg leading-tight text-gray-800">{{ $meta['title'] }}</h3>
                    </div>
                    <p class="text-gray-600 text-sm mb-4 italic">
                        {{ $meta['desc'] }}
                    </p>
                    <div class="mt-auto text-xs {{ $c['text'] }} flex items-center gap-1">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>Sumber : {{ $meta['source'] }}</span>
                    </div>
                </div>

                <!-- Chart/Table Card -->
                <div
                    class="lg:col-span-2 bg-white rounded-2xl p-4 shadow-sm border border-gray-100 relative min-h-[400px] flex flex-col">
                    <!-- Tabs -->
                    <div class="flex items-center gap-2">
                        <button @click="viewModes['{{ $key }}'] = 'chart'"
                            :class="viewModes['{{ $key }}'] === 'chart' ?
                                'text-[#00ADEF] border-b-2 border-[#00ADEF]' : 'text-gray-500 hover:text-gray-700'"
                            class="px-4 py-1.5 text-sm font-bold transition-all flex items-center gap-2">
                            <i class="fa-solid fa-chart-line"></i> Grafik
                        </button>
                        <button @click="viewModes['{{ $key }}'] = 'table'"
                            :class="viewModes['{{ $key }}'] === 'table' ?
                                'text-[#00ADEF] border-b-2 border-[#00ADEF]' : 'text-gray-500 hover:text-gray-700'"
                            class="px-4 py-1.5 text-sm font-bold transition-all flex items-center gap-2">
                            <i class="fa-solid fa-table"></i> Tabel
                        </button>

                        <div class="flex space-x-2 ml-auto">
                            <button @click="downloadExcel('{{ $key }}')"
                                class="text-green-600 hover:text-green-800 text-sm font-bold flex items-center gap-2 px-3 py-1.5 rounded transition bg-green-50 hover:bg-green-100 border-none cursor-pointer">
                                <i class="fa-solid fa-file-excel"></i> Excel
                            </button>
                        </div>
                    </div>

                    <!-- Graph View -->
                    <div x-show="viewModes['{{ $key }}'] === 'chart'" class="flex-grow relative h-[300px]">
                        <canvas id="chart-{{ $key }}"></canvas>
                    </div>

                    <!-- Table View -->
                    <div x-show="viewModes['{{ $key }}'] === 'table'" class="flex-grow overflow-x-auto"
                        style="display: none;">
                        <template x-if="chartData['{{ $key }}']">
                            <table class="w-full text-xs text-center border-collapse">
                                <thead class="bg-gray-100 text-gray-700 font-bold uppercase">
                                    <tr>
                                        <th class="px-3 py-2 border text-left min-w-[100px]">Kategori</th>
                                        <template x-for="(label, idx) in chartData['{{ $key }}'].labels"
                                            :key="idx">
                                            <th class="px-2 py-2 border" x-text="label.split(' ')[0]"></th>
                                        </template>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-600">
                                    @if (in_array($key, ['Wisnus Asal', 'Wisnus Tujuan']))
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-3 py-2 border text-left font-semibold">Jumlah Wisnus</td>
                                            <template
                                                x-for="(val, idx) in chartData['{{ $key }}'].datasets.gabungan"
                                                :key="idx">
                                                <td class="px-2 py-2 border" x-text="formatNumber(val, 3)"></td>
                                            </template>
                                        </tr>
                                    @else
                                        <!-- Bintang -->
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-3 py-2 border text-left font-semibold text-rose-600">Bintang
                                            </td>
                                            <template
                                                x-for="(val, idx) in chartData['{{ $key }}'].datasets.bintang"
                                                :key="idx">
                                                <td class="px-2 py-2 border" x-text="formatNumber(val, 2)"></td>
                                            </template>
                                        </tr>
                                        <!-- Non Bintang -->
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-3 py-2 border text-left font-semibold text-blue-600">Non
                                                Bintang</td>
                                            <template
                                                x-for="(val, idx) in chartData['{{ $key }}'].datasets.non_bintang"
                                                :key="idx">
                                                <td class="px-2 py-2 border" x-text="formatNumber(val, 2)"></td>
                                            </template>
                                        </tr>
                                        <!-- Gabungan -->
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-3 py-2 border text-left font-semibold text-green-600">
                                                Gabungan</td>
                                            <template
                                                x-for="(val, idx) in chartData['{{ $key }}'].datasets.gabungan"
                                                :key="idx">
                                                <td class="px-2 py-2 border" x-text="formatNumber(val, 2)"></td>
                                            </template>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </template>
                        <template x-if="!chartData['{{ $key }}']">
                            <p class="text-center text-gray-400 py-10">Memuat data...</p>
                        </template>
                    </div>

                </div>
            </div>
        @endforeach

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function indikatorApp() {
        return {
            filter: {
                period: '1-3',
                year: '{{ date('Y') }}'
            },
            visibleCharts: ['TPK', 'RLM', 'TPGK', 'TPTT', 'Wisnus Asal', 'Wisnus Tujuan'],
            viewModes: {
                'TPK': 'chart',
                'RLM': 'chart',
                'TPGK': 'chart',
                'TPTT': 'chart',
                'Wisnus Asal': 'chart',
                'Wisnus Tujuan': 'chart'
            },
            chartInstances: {},
            chartData: {}, // Store fetched data for Table View

            init() {
                this.fetchData();
            },

            fetchData() {
                const [start, end] = this.filter.period.split('-');
                const url =
                    `{{ route('frontend.indikator.chart-data') }}?tahun=${this.filter.year}&start_month=${start}&end_month=${end}`;

                fetch(url)
                    .then(res => res.json())
                    .then(data => {
                        this.chartData = data; // Save data
                        this.renderCharts(data);
                    });
            },

            downloadExcel(type) {
                const [start, end] = this.filter.period.split('-');
                let url =
                    `{{ route('frontend.indikator.export-excel') }}?tahun=${this.filter.year}&start_month=${start}&end_month=${end}`;
                if (type) {
                    url += `&type=${encodeURIComponent(type)}`;
                }
                window.location.href = url;
            },

            formatNumber(val, decimals = 2) {
                if (val === null || val === undefined) return '-';
                return val.toLocaleString('id-ID', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals
                });
            },

            renderCharts(data) {
                const types = ['TPK', 'RLM', 'TPGK', 'TPTT', 'Wisnus Asal', 'Wisnus Tujuan'];

                types.forEach(type => {
                    const ctx = document.getElementById(`chart-${type}`);
                    if (!ctx) return;

                    if (this.chartInstances[type]) {
                        this.chartInstances[type].destroy();
                    }

                    const labels = data[type].labels;
                    const datasets = [];

                    // Config Colors
                    // Hotel: Bintang (Red), Non Bintang (Blue), Gabungan (Green)
                    // Wisnus: Gabungan (Main Color)

                    if (type === 'Wisnus Asal' || type === 'Wisnus Tujuan') {
                        // Single Series
                        const color = type === 'Wisnus Asal' ? '#14B8A6' : '#6366F1';
                        datasets.push({
                            label: 'Jumlah Wisnus',
                            data: data[type].datasets.gabungan,
                            borderColor: color,
                            backgroundColor: color,
                            borderWidth: 3,
                            pointRadius: 4,
                            tension: 0.3
                        });
                    } else {
                        // Multi Series
                        // 1. Bintang (Red/Rose)
                        datasets.push({
                            label: 'Bintang',
                            data: data[type].datasets.bintang,
                            borderColor: '#E11D48', // Rose 600
                            backgroundColor: '#E11D48',
                            borderWidth: 3,
                            pointRadius: 4,
                            tension: 0.3
                        });
                        // 2. Non Bintang (Blue)
                        datasets.push({
                            label: 'Non Bintang',
                            data: data[type].datasets.non_bintang,
                            borderColor: '#2563EB', // Blue 600
                            backgroundColor: '#2563EB',
                            borderWidth: 3,
                            pointRadius: 4,
                            tension: 0.3
                        });
                        // 3. Gabungan (Green)
                        datasets.push({
                            label: 'Gabungan',
                            data: data[type].datasets.gabungan,
                            borderColor: '#16A34A', // Green 600
                            backgroundColor: '#16A34A',
                            borderWidth: 3,
                            pointRadius: 4,
                            tension: 0.3
                        });
                    }

                    this.chartInstances[type] = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: datasets
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: {
                                intersect: false,
                                mode: 'index'
                            },
                            plugins: {
                                legend: {
                                    display: true, // Show legend for multi-series
                                    position: 'bottom',
                                    labels: {
                                        usePointStyle: true,
                                        boxWidth: 8
                                    }
                                },
                                title: {
                                    display: false
                                },
                                tooltip: {
                                    backgroundColor: 'rgba(0,0,0,0.8)',
                                    callbacks: {
                                        label: function(context) {
                                            let val = context.parsed.y;
                                            const isWisnus = type.includes('Wisnus');
                                            return ` ${context.dataset.label}: ${val ? val.toLocaleString('id-ID', { 
                                                minimumFractionDigits: isWisnus ? 3 : 2, 
                                                maximumFractionDigits: isWisnus ? 3 : 2 
                                            }) : '-'}`;
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    ticks: {
                                        font: {
                                            size: 11
                                        }
                                    },
                                    grid: {
                                        color: '#f3f4f6'
                                    }
                                },
                                x: {
                                    ticks: {
                                        font: {
                                            size: 11
                                        }
                                    },
                                    grid: {
                                        display: false
                                    }
                                }
                            }
                        }
                    });
                });
            }
        }
    }
</script>
