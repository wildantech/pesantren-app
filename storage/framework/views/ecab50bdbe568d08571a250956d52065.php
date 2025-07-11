 

<?php $__env->startSection('title', 'Dashboard Wali Santri'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">

    
    <div class="mb-6">
        <div class="bg-white shadow-md rounded-lg p-6 flex justify-between items-center">
            <div>
                <h5 class="text-xl font-semibold text-indigo-700 mb-1">Selamat Datang, <?php echo e(Auth::user()->name); ?>!</h5>
                <p class="text-gray-600 mb-0">Pantau informasi perkembangan putra/putri Anda di sini.</p>
                
                <?php if(isset($pesan_error_santri)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mt-2" role="alert">
                        <?php echo e($pesan_error_santri); ?>

                    </div>
                <?php endif; ?>
            </div>
            <i class="fas fa-restroom text-gray-300 text-4xl"></i>
        </div>
    </div>

    
    <div class="mb-6">
        <div class="bg-white shadow-md rounded-lg">
            <div class="bg-indigo-600 text-white py-3 px-4 rounded-t-lg flex justify-between items-center">
                <h6 class="font-bold">Perkembangan Nilai Anak</h6>
                
                <?php if(isset($santriAnak) && !empty($santriAnak)): ?>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-white text-indigo-700">Santri: <?php echo e($santriAnak->nama_lengkap); ?></span>
                <?php endif; ?>
            </div>
            <div class="p-4">
                
                <?php if(isset($nilaiChartData) && !empty($nilaiChartData['labels']) && count($nilaiChartData['labels']) > 1): ?>
                    <div class="relative h-64"> 
                        <canvas id="nilaiChart"></canvas>
                    </div>
                <?php else: ?>
                    
                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
                        <strong class="font-bold">Informasi!</strong>
                        <span class="block sm:inline">Belum ada data nilai yang cukup untuk menampilkan grafik perkembangan.</span>
                        
                        <?php if(!isset($santriAnak) || empty($santriAnak)): ?>
                            <br><span class="block sm:inline">Pastikan santri anak Anda sudah terdaftar dan terhubung.</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <?php
        // Definisi data untuk kartu-kartu navigasi
        $cards = [
            ['title' => 'Informasi Anak', 'desc' => 'Lihat Profil', 'icon' => 'fa-child', 'color' => 'indigo', 'route' => 'wali.info', 'btn' => 'Lihat Info'],
            ['title' => 'Pembayaran', 'desc' => 'Status Pembayaran', 'icon' => 'fa-dollar-sign', 'color' => 'green', 'route' => 'wali.pembayaran.index', 'btn' => 'Cek Pembayaran'],
            ['title' => 'Nilai Anak', 'desc' => 'Perkembangan Akademik', 'icon' => 'fa-chart-line', 'color' => 'blue', 'route' => 'wali.nilai.index', 'btn' => 'Lihat Nilai'],
            ['title' => 'Kehadiran', 'desc' => 'Presensi Anak', 'icon' => 'fa-user-clock', 'color' => 'yellow', 'route' => 'wali.kehadiran.index', 'btn' => 'Lihat Detail'],
            ['title' => 'Perizinan', 'desc' => 'Ajukan Izin', 'icon' => 'fa-file-signature', 'color' => 'red', 'route' => 'wali.perizinan.index', 'btn' => 'Lihat Perizinan'],
        ];
    ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white border-l-4 border-<?php echo e($card['color']); ?>-500 shadow-md rounded-lg p-6 flex flex-col justify-between h-full">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <div class="text-sm font-bold text-<?php echo e($card['color']); ?>-600 uppercase mb-1"><?php echo e($card['title']); ?></div>
                    <div class="text-lg font-semibold text-gray-800"><?php echo e($card['desc']); ?></div>
                </div>
                <i class="fas <?php echo e($card['icon']); ?> text-gray-300 text-3xl"></i>
            </div>
            <div class="text-right">
                <a href="<?php echo e(route($card['route'])); ?>" class="inline-block px-4 py-2 bg-<?php echo e($card['color']); ?>-600 text-white text-sm font-semibold rounded-lg hover:bg-<?php echo e($card['color']); ?>-700 transition duration-150 ease-in-out"><?php echo e($card['btn']); ?></a>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mengambil data chart dari PHP, menggunakan null coalescing operator untuk fallback ke array kosong
        // Ini memastikan nilaiChartData selalu terdefinisi di JavaScript
        const nilaiChartData = <?php echo json_encode($nilaiChartData ?? [], 15, 512) ?>;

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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/dashboard/wali.blade.php ENDPATH**/ ?>