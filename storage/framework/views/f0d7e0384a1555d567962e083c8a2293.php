

<?php $__env->startSection('title', 'Dashboard Santri'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Selamat Datang, Santri <?php echo e($santri->nama_lengkap); ?>!</h1>
        <p class="lead">Ini adalah halaman dashboard khusus untuk Anda.</p>
    </div>
</div>

<div class="row mt-5">
    <div class="col-12">
        <h3 class="mb-3">Jadwal Pelajaran Hari Ini</h3>
        <?php if(isset($jadwalHariIni)): ?>
            <?php if($jadwalHariIni->isEmpty()): ?>
                <div class="alert alert-info">Tidak ada jadwal pelajaran untuk hari ini.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Jam</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $jadwalHariIni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jadwal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($jadwal->jam_mulai); ?> - <?php echo e($jadwal->jam_selesai); ?></td>
                                    <td><?php echo e($jadwal->kelas->nama_kelas ?? '-'); ?></td>
                                    <td><?php echo e($jadwal->mataPelajaran->nama_mapel ?? '-'); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-warning">Data jadwal belum tersedia atau belum dikirim dari controller.</div>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4 mt-5">
    
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">
                <i class="fas fa-chart-bar fa-3x text-indigo-600 mb-3"></i> 
                <h5 class="card-title">Progress Hafalan Saya</h5>
                <p class="card-text">Lihat kemajuan hafalan kitab Anda dalam bentuk diagram.</p>
                <a href="<?php echo e(route('santri.hafalan.progress.index')); ?>" class="btn btn-primary mt-auto">Lihat Progress</a>
            </div>
        </div>
    </div>

    
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">
                <i class="fas fa-file-alt fa-3x text-primary mb-3"></i>
                <h5 class="card-title">Lihat Nilai</h5>
                <p class="card-text">Periksa nilai-nilai mata pelajaran Anda.</p>
                <a href="<?php echo e(route('santri.nilai')); ?>" class="btn btn-primary mt-auto">Lihat Nilai</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">
                <i class="fas fa-user-check fa-3x text-success mb-3"></i>
                <h5 class="card-title">Lihat Kehadiran</h5>
                <p class="card-text">Periksa riwayat kehadiran Anda di kelas.</p>
                <a href="<?php echo e(route('santri.kehadiran')); ?>" class="btn btn-success mt-auto">Lihat Kehadiran</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">
                <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                <h5 class="card-title">Lihat Pelanggaran</h5>
                <p class="card-text">Lihat catatan pelanggaran disiplin Anda.</p>
                <a href="<?php echo e(route('santri.pelanggaran')); ?>" class="btn btn-danger mt-auto">Lihat Pelanggaran</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">
                <i class="fas fa-calendar-alt fa-3x text-info mb-3"></i>
                <h5 class="card-title">Lihat Jadwal</h5>
                <p class="card-text">Lihat jadwal pelajaran Anda.</p>
                <a href="<?php echo e(route('santri.jadwal')); ?>" class="btn btn-info mt-auto">Lihat Jadwal</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">
                <i class="fas fa-hand-paper fa-3x text-warning mb-3"></i>
                <h5 class="card-title">Ajukan Perizinan</h5>
                <p class="card-text">Ajukan permohonan izin tidak masuk sekolah/kelas.</p>
                <a href="<?php echo e(route('santri.perizinan.create')); ?>" class="btn btn-warning mt-auto">Ajukan Izin</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/dashboard/santri.blade.php ENDPATH**/ ?>