

 

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Dashboard Santri</h1>
    <p>Selamat datang, <?php echo e(Auth::user()->name); ?>!</p>

    
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Jadwal Pelajaran</h5>
                    <p class="card-text">Lihat jadwal pelajaran harian Anda.</p>
                    <a href="<?php echo e(route('santri.jadwal')); ?>" class="btn btn-primary">Lihat Jadwal</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Nilai Akademik</h5>
                    <p class="card-text">Periksa nilai-nilai mata pelajaran Anda.</p>
                    <a href="<?php echo e(route('santri.nilai')); ?>" class="btn btn-primary">Lihat Nilai</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Riwayat Kehadiran</h5>
                    <p class="card-text">Pantau catatan kehadiran Anda di setiap pelajaran.</p>
                    
                    <a href="<?php echo e(route('santri.kehadiran')); ?>" class="btn btn-primary">Lihat Kehadiran</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mt-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Catatan Pelanggaran</h5>
                    <p class="card-text">Lihat catatan pelanggaran yang mungkin Anda miliki.</p>
                    <a href="<?php echo e(route('santri.pelanggaran')); ?>" class="btn btn-primary">Lihat Pelanggaran</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mt-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Pengajuan Perizinan</h5>
                    <p class="card-text">Ajukan perizinan atau lihat status perizinan Anda.</p>
                    <a href="<?php echo e(route('santri.perizinan')); ?>" class="btn btn-primary">Ajukan Perizinan</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/dashboard/santri.blade.php ENDPATH**/ ?>