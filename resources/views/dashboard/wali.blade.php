@extends('layouts.tailwind') {{-- Pastikan Anda menggunakan layout 'tailwind' --}}

@section('title', 'Dashboard Wali Santri')

@section('content')
<div class="container mx-auto px-4 py-8">

    {{-- Bagian Selamat Datang --}}
    <div class="mb-6">
        <div class="bg-white shadow-md rounded-lg p-6 flex justify-between items-center">
            <div>
                <h5 class="text-xl font-semibold text-indigo-700 mb-1">Selamat Datang, {{ Auth::user()->name }}!</h5>
                <p class="text-gray-600 mb-0">Pantau informasi perkembangan putra/putri Anda di sini.</p>
                {{-- Menampilkan pesan error jika ada, dari controller --}}
                @isset($pesan_error_santri)
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mt-2" role="alert">
                        {{ $pesan_error_santri }}
                    </div>
                @endisset
            </div>
            <i class="fas fa-restroom text-gray-300 text-4xl"></i>
        </div>
    </div>

    {{-- Bagian Grafik Perkembangan Nilai Anak --}}
    <div class="mb-6">
        <div class="bg-white shadow-md rounded-lg">
            <div class="bg-indigo-600 text-white py-3 px-4 rounded-t-lg flex justify-between items-center">
                <h6 class="font-bold">Perkembangan Nilai Anak</h6>
                {{-- Menampilkan nama santri jika $santriAnak ada dan tidak kosong --}}
                @if (isset($santriAnak) && !empty($santriAnak))
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-white text-indigo-700">Santri: {{ $santriAnak->nama_lengkap }}</span>
                @endif
            </div>
            <div class="p-4">
                {{-- Memeriksa apakah $nilaiChartData ada, tidak kosong, dan memiliki lebih dari satu label untuk grafik --}}
                @if (isset($nilaiChartData) && !empty($nilaiChartData['labels']) && count($nilaiChartData['labels']) > 1)
                    <div class="relative h-64"> {{-- Set a fixed height for the canvas container --}}
                        <canvas id="nilaiChart"></canvas>
                    </div>
                @else
                    {{-- Pesan jika data grafik tidak cukup atau tidak ada --}}
                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
                        <strong class="font-bold">Informasi!</strong>
                        <span class="block sm:inline">Belum ada data nilai yang cukup untuk menampilkan grafik perkembangan.</span>
                        {{-- Pesan tambahan jika santri anak belum terdaftar --}}
                        @if (!isset($santriAnak) || empty($santriAnak))
                            <br><span class="block sm:inline">Pastikan santri anak Anda sudah terdaftar dan terhubung.</span>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Bagian Kartu Navigasi Cepat --}}
    @php
        // Definisi data untuk kartu-kartu navigasi
        $cards = [
            ['title' => 'Informasi Anak', 'desc' => 'Lihat Profil', 'icon' => 'fa-child', 'color' => 'indigo', 'route' => 'wali.info', 'btn' => 'Lihat Info'],
            ['title' => 'Pembayaran', 'desc' => 'Status Pembayaran', 'icon' => 'fa-dollar-sign', 'color' => 'green', 'route' => 'wali.pembayaran.index', 'btn' => 'Cek Pembayaran'],
            ['title' => 'Nilai Anak', 'desc' => 'Perkembangan Akademik', 'icon' => 'fa-chart-line', 'color' => 'blue', 'route' => 'wali.nilai.index', 'btn' => 'Lihat Nilai'],
            ['title' => 'Kehadiran', 'desc' => 'Presensi Anak', 'icon' => 'fa-user-clock', 'color' => 'yellow', 'route' => 'wali.kehadiran.index', 'btn' => 'Lihat Detail'],
            ['title' => 'Perizinan', 'desc' => 'Ajukan Izin', 'icon' => 'fa-file-signature', 'color' => 'red', 'route' => 'wali.perizinan.index', 'btn' => 'Lihat Perizinan'],
        ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        {{-- Loop untuk menampilkan setiap kartu --}}
        @foreach ($cards as $card)
        <div class="bg-white border-l-4 border-{{ $card['color'] }}-500 shadow-md rounded-lg p-6 flex flex-col justify-between h-full">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <div class="text-sm font-bold text-{{ $card['color'] }}-600 uppercase mb-1">{{ $card['title'] }}</div>
                    <div class="text-lg font-semibold text-gray-800">{{ $card['desc'] }}</div>
                </div>
                <i class="fas {{ $card['icon'] }} text-gray-300 text-3xl"></i>
            </div>
            <div class="text-right">
                <a href="{{ route($card['route']) }}" class="inline-block px-4 py-2 bg-{{ $card['color'] }}-600 text-white text-sm font-semibold rounded-lg hover:bg-{{ $card['color'] }}-700 transition duration-150 ease-in-out">{{ $card['btn'] }}</a>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- Bagian Script Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mengambil data chart dari PHP, menggunakan null coalescing operator untuk fallback ke array kosong
        // Ini memastikan nilaiChartData selalu terdefinisi di JavaScript
        const nilaiChartData = @json($nilaiChartData ?? []);

        // Hanya inisialisasi grafik jika ada cukup data (lebih dari 1 titik data/label)
        if (nilaiChartData.labels && nilaiChartData.labels.length > 1) {
            const ctx = document.getElementById('nilaiChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: nilaiChartData.labels,
                    datasets: [
                        {
                            label: 'Nilai Hafalan',
                            data: nilaiChartData.nilaiHafalan,
                            borderColor: '#4e73df', // Biru
                            backgroundColor: 'rgba(78, 115, 223, 0.1)',
                            fill: true,
                            tension: 0.4 // Membuat garis lebih melengkung
                        },
                        {
                            label: 'Nilai Pemahaman',
                            data: nilaiChartData.nilaiPemahaman,
                            borderColor: '#1cc88a', // Hijau
                            backgroundColor: 'rgba(28, 200, 138, 0.1)',
                            fill: true,
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                font: {
                                    size: 14
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += context.parsed.y + ' Poin';
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false // Sembunyikan garis grid vertikal
                            },
                            title: {
                                display: true,
                                text: 'Mata Pelajaran / Periode',
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            max: 100, // Nilai maksimal 100
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)' // Warna garis grid horizontal lebih terang
                            },
                            title: {
                                display: true,
                                text: 'Nilai',
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endsection