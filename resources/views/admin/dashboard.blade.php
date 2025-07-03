@extends('layouts.app')

@section('content')
<style>
    /* Custom CSS untuk dashboard agar lebih modern */
    body {
        background-color: #f8f9fa; /* Light background for the whole page */
    }
    .card {
        border: none;
        border-radius: 1rem; /* Rounded corners for cards */
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08); /* Soft shadow */
        transition: all 0.3s ease;
    }
    .card:hover {
        transform: translateY(-5px); /* Slight lift on hover */
        box-shadow: 0 0.8rem 1.5rem rgba(0, 0, 0, 0.12); /* Enhanced shadow on hover */
    }
    .card-header {
        background-color: white;
        border-bottom: 1px solid #e9ecef;
        font-weight: 600;
        color: #343a40;
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
    }
    .card-footer {
        background-color: rgba(0,0,0,.03);
        border-top: 1px solid rgba(0,0,0,.125);
        border-bottom-left-radius: 1rem;
        border-bottom-right-radius: 1rem;
    }
    .text-uppercase {
        font-size: 0.8rem;
        letter-spacing: 0.05em;
        opacity: 0.8;
    }
    .h2 {
        font-weight: 700;
        font-size: 2.2rem;
    }
    .chart-container {
        position: relative;
        height: 40vh; /* Responsive height for charts */
        min-height: 300px;
        width: 100%;
    }
    /* Warna latar belakang untuk card statistik */
    .bg-primary { background-color: #007bff !important; }
    .bg-success { background-color: #28a745 !important; }
    .bg-warning { background-color: #ffc107 !important; }
    .bg-info { background-color: #17a2b8 !important; }
</style>

<div class="container-fluid mt-4"> {{-- Gunakan container-fluid untuk lebar penuh --}}
    

    

    <div class="row">
        {{-- Diagram Batang: Pelanggaran per Bulan --}}
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-1"></i>
                    Statistik Pelanggaran Bulanan
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="pelanggaranBulananChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Diagram Donat: Santri Berdasarkan Jenis Kelamin --}}
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    <i class="fas fa-chart-pie me-1"></i>
                    Santri Berdasarkan Jenis Kelamin
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="santriGenderChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Card Total Santri --}}
        <div class="col-md-3 mb-4">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase fw-bold">Total Santri</div>
                            <div class="h2 mb-0">{{ $totalSantri ?? 'N/A' }}</div>
                        </div>
                        <i class="fas fa-users fa-3x opacity-75"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link text-decoration-none" href="{{ route('admin.santri.index') }}">Lihat Detail</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        {{-- Card Total Ustadz --}}
        <div class="col-md-3 mb-4">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase fw-bold">Total Ustadz</div>
                            <div class="h2 mb-0">{{ $totalUstadz ?? 'N/A' }}</div>
                        </div>
                        <i class="fas fa-chalkboard-teacher fa-3x opacity-75"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link text-decoration-none" href="{{ route('admin.ustadz.index') }}">Lihat Detail</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        {{-- Card Perizinan Pending --}}
        <div class="col-md-3 mb-4">
            <div class="card bg-warning text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase fw-bold">Perizinan Pending</div>
                            <div class="h2 mb-0">{{ $perizinanPending ?? 'N/A' }}</div>
                        </div>
                        <i class="fas fa-exclamation-triangle fa-3x opacity-75"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link text-decoration-none" href="{{ route('admin.perizinan.index') }}">Lihat Detail</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        {{-- Card Total Kitab / Mata Pelajaran --}}
        <div class="col-md-3 mb-4">
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase fw-bold">Total Kitab</div>
                            <div class="h2 mb-0">{{ $totalKitab ?? 'N/A' }}</div>
                        </div>
                        <i class="fas fa-book fa-3x opacity-75"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link text-decoration-none" href="{{ route('admin.mapel.index') }}">Lihat Detail</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        {{-- Tabel Pelanggaran Terbaru --}}
        <div class="col-lg-12 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    <i class="fas fa-gavel me-1"></i>
                    Pelanggaran Terbaru
                </div>
                <div class="card-body">
                    <div class="table-responsive"> {{-- Membuat tabel responsif --}}
                        <table class="table table-striped table-hover table-bordered">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Santri</th>
                                    <th>Jenis Pelanggaran</th>
                                    <th>Deskripsi Singkat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pelanggaranTerbaru as $pelanggaran)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($pelanggaran->tanggal_pelanggaran)->format('d-m-Y') }}</td>
                                    <td>{{ $pelanggaran->santri->nama_lengkap ?? 'N/A' }}</td>
                                    <td>{{ Str::limit($pelanggaran->jenis_pelanggaran, 30) }}</td>
                                    <td>{{ Str::limit($pelanggaran->deskripsi_pelanggaran, 70) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada pelanggaran terbaru.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('admin.pelanggaran.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua Pelanggaran <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
{{-- Chart.js CDN (Diperbarui ke versi stabil 3.9.1) --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
{{-- Font Awesome (jika belum ada di layout) --}}
{{-- Ganti 'your-font-awesome-kit-id.js' dengan Kit ID Font Awesome Anda yang sebenarnya jika Anda menggunakannya --}}
{{-- <script src="https://kit.fontawesome.com/your-font-awesome-kit-id.js" crossorigin="anonymous"></script> --}}

<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log("DOM fully loaded and parsed. Starting Chart.js setup.");

        // --- Data untuk Chart (contoh data dari Controller Anda) ---
        // Pastikan variabel ini selalu ada dari controller, bahkan jika kosong
        // Jika tidak ada, kita akan menggunakan default di sini.

        // Data Santri Per Jenis Kelamin
        <?php
            $defaultSantriGender = ['Laki-laki' => 180, 'Perempuan' => 120];
            $santriGenderData = $santriPerJenisKelamin ?? $defaultSantriGender;
        ?>
        const santriPerJenisKelamin = @json($santriGenderData);
        console.log("Data Santri Per Jenis Kelamin:", santriPerJenisKelamin);

        // Data Pelanggaran Bulanan
        <?php
            $defaultPelanggaranBulanan = [
                'Jan' => 15, 'Feb' => 20, 'Mar' => 10, 'Apr' => 25,
                'Mei' => 18, 'Jun' => 22, 'Jul' => 14, 'Agu' => 19,
                'Sep' => 12, 'Okt' => 28, 'Nov' => 17, 'Des' => 23
            ];
            $pelanggaranBulananData = $pelanggaranBulanan ?? $defaultPelanggaranBulanan;
        ?>
        const pelanggaranBulanan = @json($pelanggaranBulananData);
        console.log("Data Pelanggaran Bulanan:", pelanggaranBulanan);


        // --- Chart: Santri Berdasarkan Jenis Kelamin (Doughnut Chart) ---
        const santriGenderCanvas = document.getElementById('santriGenderChart');
        if (santriGenderCanvas) {
            console.log("Canvas 'santriGenderChart' ditemukan.");
            const santriGenderCtx = santriGenderCanvas.getContext('2d');
            if (santriGenderCtx) {
                new Chart(santriGenderCtx, {
                    type: 'doughnut',
                    data: {
                        labels: Object.keys(santriPerJenisKelamin),
                        datasets: [{
                            data: Object.values(santriPerJenisKelamin),
                            backgroundColor: [
                                'rgba(0, 123, 255, 0.8)', // Biru untuk Laki-laki
                                'rgba(255, 99, 132, 0.8)'  // Merah/Pink untuk Perempuan
                            ],
                            borderColor: [
                                '#ffffff',
                                '#ffffff'
                            ],
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom', // Posisi legend di bawah
                                labels: {
                                    color: '#333' // Warna teks legend
                                }
                            },
                            title: {
                                display: false,
                                text: 'Santri Berdasarkan Jenis Kelamin'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(tooltipItem) {
                                        let total = tooltipItem.dataset.data.reduce((acc, current) => acc + current, 0);
                                        let percentage = ((tooltipItem.raw / total) * 100).toFixed(1) + '%';
                                        return tooltipItem.label + ': ' + tooltipItem.raw + ' (' + percentage + ')';
                                    }
                                }
                            }
                        }
                    }
                });
                console.log("Doughnut Chart berhasil diinisialisasi.");
            } else {
                console.error("Gagal mendapatkan konteks 2D untuk 'santriGenderChart'.");
            }
        } else {
            console.error("Elemen canvas dengan ID 'santriGenderChart' tidak ditemukan.");
        }


        // --- Chart: Statistik Pelanggaran Bulanan (Bar Chart) ---
        const pelanggaranBulananCanvas = document.getElementById('pelanggaranBulananChart');
        if (pelanggaranBulananCanvas) {
            console.log("Canvas 'pelanggaranBulananChart' ditemukan.");
            const pelanggaranBulananCtx = pelanggaranBulananCanvas.getContext('2d');
            if (pelanggaranBulananCtx) {
                new Chart(pelanggaranBulananCtx, {
                    type: 'bar',
                    data: {
                        labels: Object.keys(pelanggaranBulanan),
                        datasets: [{
                            label: 'Jumlah Pelanggaran',
                            data: Object.values(pelanggaranBulanan),
                            backgroundColor: 'rgba(75, 192, 192, 0.8)', // Warna biru kehijauan
                            borderColor: 'rgba(75, 192, 192, 1)',
                            borderWidth: 1,
                            barThickness: 30 // Lebar bar
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false // Sembunyikan legend jika hanya 1 dataset
                            },
                            title: {
                                display: true,
                                text: 'Jumlah Pelanggaran per Bulan',
                                color: '#333'
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false // Sembunyikan garis grid vertikal
                                },
                                ticks: {
                                    color: '#333'
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)' // Warna garis grid horizontal yang lebih transparan
                                },
                                ticks: {
                                    color: '#333'
                                }
                            }
                        }
                    }
                });
                console.log("Bar Chart berhasil diinisialisasi.");
            } else {
                console.error("Gagal mendapatkan konteks 2D untuk 'pelanggaranBulananChart'.");
            }
        } else {
            console.error("Elemen canvas dengan ID 'pelanggaranBulananChart' tidak ditemukan.");
        }

        // Cek apakah Chart objek tersedia (menandakan Chart.js berhasil dimuat)
        if (typeof Chart === 'undefined') {
            console.error("Chart.js library tidak ditemukan. Pastikan CDN dimuat dengan benar.");
        } else {
            console.log("Chart.js library berhasil dimuat.");
        }
    });
</script>
@endpush
