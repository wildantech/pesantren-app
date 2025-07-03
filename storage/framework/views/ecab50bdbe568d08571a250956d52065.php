

<?php $__env->startSection('title', 'Dashboard Wali Santri'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Dashboard Wali Santri</h1>

    <div class="row">

        
        <div class="col-12 mb-4">
            <div class="card shadow h-100 py-3 px-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="text-primary">Selamat Datang, <?php echo e(Auth::user()->name); ?>!</h5>
                        <p class="text-muted mb-0">Pantau informasi perkembangan putra/putri Anda di sini.</p>
                    </div>
                    <i class="fas fa-restroom fa-3x text-gray-300"></i>
                </div>
            </div>
        </div>

        
        <?php
            $cards = [
                ['title' => 'Informasi Anak', 'desc' => 'Lihat Profil', 'icon' => 'fa-child', 'color' => 'primary', 'route' => 'wali.info', 'btn' => 'Lihat Info'],
                ['title' => 'Pembayaran', 'desc' => 'Status Pembayaran', 'icon' => 'fa-dollar-sign', 'color' => 'success', 'route' => 'wali.pembayaran.index', 'btn' => 'Cek Pembayaran'],
                ['title' => 'Nilai Anak', 'desc' => 'Perkembangan Akademik', 'icon' => 'fa-chart-line', 'color' => 'info', 'route' => 'wali.nilai.index', 'btn' => 'Lihat Nilai'],
                ['title' => 'Kehadiran', 'desc' => 'Presensi Anak', 'icon' => 'fa-user-clock', 'color' => 'warning', 'route' => 'wali.kehadiran.index', 'btn' => 'Lihat Detail'],
                ['title' => 'Perizinan', 'desc' => 'Ajukan Izin', 'icon' => 'fa-file-signature', 'color' => 'danger', 'route' => 'wali.perizinan.index', 'btn' => 'Lihat Perizinan'],
            ];
        ?>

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

        
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-info">
                    <h6 class="m-0 font-weight-bold text-white">Perkembangan Nilai Anak</h6>
                </div>
                <div class="card-body">
                    <canvas id="nilaiChart" height="120"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>


<?php
    $labels = ['Semester 1', 'Semester 2', 'Semester 1', 'Semester 2'];
    $nilaiHafalan = [85, 90, 88, 92];
    $nilaiPemahaman = [80, 85, 82, 89];
?>

<script>
    const ctx = document.getElementById('nilaiChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($labels, 15, 512) ?>,
            datasets: [
                {
                    label: 'Nilai Hafalan',
                    data: <?php echo json_encode($nilaiHafalan, 15, 512) ?>,
                    borderColor: '#4e73df',
                    backgroundColor: 'rgba(78, 115, 223, 0.1)',
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Nilai Pemahaman',
                    data: <?php echo json_encode($nilaiPemahaman, 15, 512) ?>,
                    borderColor: '#1cc88a',
                    backgroundColor: 'rgba(28, 200, 138, 0.1)',
                    fill: true,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/dashboard/wali.blade.php ENDPATH**/ ?>