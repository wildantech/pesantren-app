

<?php $__env->startSection('title', 'Dashboard Admin'); ?> 

<?php $__env->startPush('styles'); ?>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6; /* Sesuai dengan kode patokan */
        }
        /* Custom styles for cards to match the overall theme */
        .card-tailwind {
            border-radius: 0.5rem; /* Slightly less rounded than original .card for consistency with patokan */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); /* Tailwind-like shadow */
            transition: all 0.2s ease-in-out;
            background-color: #ffffff;
        }
        .card-tailwind:hover {
            transform: translateY(-3px); /* Subtle lift on hover */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        .card-header-tailwind {
            background-color: #edf2f7; /* Warna abu-abu terang dari patokan */
            padding: 1rem 1.5rem;
            font-weight: 600;
            color: #4a5568; /* Warna teks abu-abu gelap */
            border-bottom: 1px solid #e2e8f0; /* Garis bawah dari patokan */
            border-top-left-radius: 0.5rem;
            border-top-right-radius: 0.5rem;
            display: flex;
            align-items: center;
        }
        .card-footer-tailwind {
            background-color: #f7fafc; /* Warna abu-abu sangat terang */
            padding: 0.75rem 1.5rem;
            border-top: 1px solid #e2e8f0;
            border-bottom-left-radius: 0.5rem;
            border-bottom-right-radius: 0.5rem;
        }
        .chart-container {
            position: relative;
            height: 40vh; /* Responsive height for charts */
            min-height: 300px;
            width: 100%;
        }
        /* Warna latar belakang untuk card statistik (disesuaikan dengan skema warna Tailwind) */
        .bg-primary-tailwind { background-color: #4c51bf !important; } /* Indigo-700 */
        .bg-success-tailwind { background-color: #38a169 !important; } /* Green-700 */
        .bg-warning-tailwind { background-color: #ecc94b !important; } /* Yellow-500 */
        .bg-info-tailwind { background-color: #3182ce !important; } /* Blue-600 */

        /* CSS untuk tabel agar sesuai dengan tema patokan */
        .table-tailwind {
            border-collapse: collapse;
            width: 100%;
        }
        .table-tailwind th, .table-tailwind td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-tailwind th {
            background-color: #edf2f7;
            font-size: 0.75rem; /* text-xs */
            font-weight: 500; /* font-medium */
            color: #4a5568; /* text-gray-600 */
            text-transform: uppercase; /* uppercase */
            letter-spacing: 0.05em; /* tracking-wider */
        }
        .table-tailwind tbody tr:hover {
            background-color: #f7fafc; /* hover:bg-gray-50 */
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6"> 
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Dashboard Administrasi</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        
        <div class="col-span-1">
            <div class="card-tailwind">
                <div class="card-header-tailwind">
                    <i class="fas fa-chart-bar mr-2"></i>
                    Statistik Pelanggaran Bulanan
                </div>
                <div class="p-4">
                    <div class="chart-container">
                        <canvas id="pelanggaranBulananChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-span-1">
            <div class="card-tailwind">
                <div class="card-header-tailwind">
                    <i class="fas fa-chart-pie mr-2"></i>
                    Santri Berdasarkan Jenis Kelamin
                </div>
                <div class="p-4">
                    <div class="chart-container">
                        <canvas id="santriGenderChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        
        <div class="col-span-1">
            <div class="card-tailwind bg-primary-tailwind text-white h-full flex flex-col">
                <div class="p-4 flex-grow">
                    <div class="flex justify-between items-center">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wider opacity-90">Total Santri</div>
                            <div class="text-4xl font-bold mt-1"><?php echo e($totalSantri ?? 'N/A'); ?></div>
                        </div>
                        <i class="fas fa-users text-5xl opacity-70"></i>
                    </div>
                </div>
                <div class="card-footer-tailwind flex items-center justify-between text-white text-opacity-90 hover:text-opacity-100 bg-black bg-opacity-20 hover:bg-opacity-30 rounded-b-lg">
                    <a class="text-sm font-medium transition-all" href="<?php echo e(route('admin.santri.index')); ?>">Lihat Detail</a>
                    <div class="text-sm"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        
        <div class="col-span-1">
            <div class="card-tailwind bg-success-tailwind text-white h-full flex flex-col">
                <div class="p-4 flex-grow">
                    <div class="flex justify-between items-center">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wider opacity-90">Total Ustadz</div>
                            <div class="text-4xl font-bold mt-1"><?php echo e($totalUstadz ?? 'N/A'); ?></div>
                        </div>
                        <i class="fas fa-chalkboard-teacher text-5xl opacity-70"></i>
                    </div>
                </div>
                <div class="card-footer-tailwind flex items-center justify-between text-white text-opacity-90 hover:text-opacity-100 bg-black bg-opacity-20 hover:bg-opacity-30 rounded-b-lg">
                    <a class="text-sm font-medium transition-all" href="<?php echo e(route('admin.ustadz.index')); ?>">Lihat Detail</a>
                    <div class="text-sm"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        
        <div class="col-span-1">
            <div class="card-tailwind bg-warning-tailwind text-white h-full flex flex-col">
                <div class="p-4 flex-grow">
                    <div class="flex justify-between items-center">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wider opacity-90">Perizinan Pending</div>
                            <div class="text-4xl font-bold mt-1"><?php echo e($perizinanPending ?? '0'); ?></div>
                        </div>
                        <i class="fas fa-exclamation-triangle text-5xl opacity-70"></i>
                    </div>
                </div>
                <div class="card-footer-tailwind flex items-center justify-between text-white text-opacity-90 hover:text-opacity-100 bg-black bg-opacity-20 hover:bg-opacity-30 rounded-b-lg">
                    <a class="text-sm font-medium transition-all" href="<?php echo e(route('admin.perizinan.index')); ?>">Lihat Detail</a>
                    <div class="text-sm"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        
        <div class="col-span-1">
            <div class="card-tailwind bg-info-tailwind text-white h-full flex flex-col">
                <div class="p-4 flex-grow">
                    <div class="flex justify-between items-center">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wider opacity-90">Total Kitab</div>
                            <div class="text-4xl font-bold mt-1"><?php echo e($totalKitab ?? 'N/A'); ?></div>
                        </div>
                        <i class="fas fa-book text-5xl opacity-70"></i>
                    </div>
                </div>
                <div class="card-footer-tailwind flex items-center justify-between text-white text-opacity-90 hover:text-opacity-100 bg-black bg-opacity-20 hover:bg-opacity-30 rounded-b-lg">
                    <a class="text-sm font-medium transition-all" href="<?php echo e(route('admin.mapel.index')); ?>">Lihat Detail</a>
                    <div class="text-sm"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="mb-6">
        <div class="card-tailwind">
            <div class="card-header-tailwind">
                <i class="fas fa-gavel mr-2"></i>
                Pelanggaran Terbaru
            </div>
            <div class="p-4 overflow-x-auto rounded-b-lg">
                <table class="table-tailwind min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">Santri</th>
                            <th class="px-6 py-3">Jenis Pelanggaran</th>
                            <th class="px-6 py-3">Deskripsi Singkat</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <?php $__empty_1 = true; $__currentLoopData = $pelanggaranTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pelanggaran): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-800"><?php echo e(\Carbon\Carbon::parse($pelanggaran->tanggal_pelanggaran)->format('d-m-Y')); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?php echo e($pelanggaran->santri->nama_lengkap ?? 'N/A'); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?php echo e(Str::limit($pelanggaran->jenis_pelanggaran, 30)); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?php echo e(Str::limit($pelanggaran->deskripsi_pelanggaran, 70)); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-sm text-center text-gray-600">Tidak ada pelanggaran terbaru.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer-tailwind flex justify-end">
                <a href="<?php echo e(route('admin.pelanggaran.index')); ?>" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700 transition">
                    Lihat Semua Pelanggaran <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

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
        const santriPerJenisKelamin = <?php echo json_encode($santriGenderData, 15, 512) ?>;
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
        const pelanggaranBulanan = <?php echo json_encode($pelanggaranBulananData, 15, 512) ?>;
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
                                'rgba(76, 81, 191, 0.8)', // Indigo-700 untuk Laki-laki
                                'rgba(239, 68, 68, 0.8)'  // Red-600 untuk Perempuan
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
                                    color: '#4a5568' // Warna teks legend (text-gray-700)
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
                            backgroundColor: 'rgba(52, 211, 153, 0.8)', // Warna hijau muda (Green-400)
                            borderColor: 'rgba(16, 185, 129, 1)', // Green-600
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
                                color: '#4a5568' // text-gray-700
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false // Sembunyikan garis grid vertikal
                                },
                                ticks: {
                                    color: '#4a5568' // text-gray-700
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(226, 232, 240, 0.8)' // Warna garis grid horizontal yang lebih transparan (border-gray-200)
                                },
                                ticks: {
                                    color: '#4a5568' // text-gray-700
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
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>