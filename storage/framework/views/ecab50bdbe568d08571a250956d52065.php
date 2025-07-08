

<?php $__env->startSection('title', 'Dashboard Wali Santri'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow h-100 py-3 px-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="text-primary">Selamat Datang, <?php echo e(Auth::user()->name); ?>!</h5>
                        <p class="text-muted mb-0">Pantau informasi perkembangan putra/putri Anda di sini.</p>
                        
                        <?php if(isset($pesan_error_santri)): ?>
                            <div class="alert alert-danger mt-2" role="alert">
                                <?php echo e($pesan_error_santri); ?>

                            </div>
                        <?php endif; ?>
                    </div>
                    <i class="fas fa-restroom fa-3x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 bg-info text-white d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold">Perkembangan Nilai Anak</h6>
                    
                    <?php if(isset($santriAnak) && !empty($santriAnak)): ?>
                        <span class="badge bg-light text-info">Santri: <?php echo e($santriAnak->nama_lengkap); ?></span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    
                    <?php if(isset($nilaiChartData) && !empty($nilaiChartData['labels']) && count($nilaiChartData['labels']) > 1): ?>
                        <canvas id="nilaiChart" height="100"></canvas>
                    <?php else: ?>
                        
                        <div class="alert alert-info text-center" role="alert">
                            Belum ada data nilai yang cukup untuk menampilkan grafik perkembangan.
                            
                            <?php if(!isset($santriAnak) || empty($santriAnak)): ?>
                                <br>Pastikan santri anak Anda sudah terdaftar dan terhubung.
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    
    <?php
        // Definisi data untuk kartu-kartu navigasi
        $cards = [
            ['title' => 'Informasi Anak', 'desc' => 'Lihat Profil', 'icon' => 'fa-child', 'color' => 'primary', 'route' => 'wali.info', 'btn' => 'Lihat Info'],
            ['title' => 'Pembayaran', 'desc' => 'Status Pembayaran', 'icon' => 'fa-dollar-sign', 'color' => 'success', 'route' => 'wali.pembayaran.index', 'btn' => 'Cek Pembayaran'],
            ['title' => 'Nilai Anak', 'desc' => 'Perkembangan Akademik', 'icon' => 'fa-chart-line', 'color' => 'info', 'route' => 'wali.nilai.index', 'btn' => 'Lihat Nilai'],
            ['title' => 'Kehadiran', 'desc' => 'Presensi Anak', 'icon' => 'fa-user-clock', 'color' => 'warning', 'route' => 'wali.kehadiran.index', 'btn' => 'Lihat Detail'],
            ['title' => 'Perizinan', 'desc' => 'Ajukan Izin', 'icon' => 'fa-file-signature', 'color' => 'danger', 'route' => 'wali.perizinan.index', 'btn' => 'Lihat Perizinan'],
        ];
    ?>

    <div class="row">
        
        <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-<?php echo e($card['color']); ?> shadow h-100 py-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-<?php echo e($card['color']); ?> text-uppercase mb-1"><?php echo e($card['title']); ?></div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800"><?php echo e($card['desc']); ?></div>
                        </div>
                        <i class="fas <?php echo e($card['icon']); ?> fa-2x text-gray-300"></i>
                    </div>
                    <div class="mt-3 text-end">
                        <a href="<?php echo e(route($card['route'])); ?>" class="btn btn-sm btn-<?php echo e($card['color']); ?>"><?php echo e($card['btn']); ?></a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>


<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/dashboard/wali.blade.php ENDPATH**/ ?>