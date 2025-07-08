

<?php $__env->startSection('title', 'Dashboard Ustaz'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="mb-5">
        <h1 class="mb-3">Selamat Datang, Ustaz!</h1>
        <p class="lead">Ini adalah halaman dashboard khusus untuk peran Ustaz. Anda dapat mengelola berbagai aktivitas santri.</p>
    </div>

    
    <div class="mb-4">
        <h3 class="mb-3">Jadwal Mengajar Hari Ini</h3>

        <?php if(isset($jadwalHariIni)): ?>
            <?php if($jadwalHariIni->isEmpty()): ?>
                <div class="alert alert-info">Tidak ada jadwal mengajar untuk hari ini.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Jam</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $jadwalHariIni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jadwal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($jadwal->jam_mulai); ?> - <?php echo e($jadwal->jam_selesai); ?></td>
                                    <td><?php echo e($jadwal->kelas->nama_kelas ?? '-'); ?></td>
                                    <td><?php echo e($jadwal->mataPelajaran->nama_mapel ?? '-'); ?></td>
                                    <td>
                                        <a href="<?php echo e(route('ustadz.presensi.form', ['jadwal' => $jadwal->id, 'mata_pelajaran_id' => $jadwal->mata_pelajaran_id])); ?>" class="btn btn-sm btn-primary">
                                            Isi Presensi
                                        </a>
                                    </td>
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

    
    <div class="row g-4 mb-4">
        
        <div class="col-md-6 col-lg-4">
            <div class="card border-left-primary shadow h-100">
                <div class="card-body text-center d-flex flex-column align-items-center">
                    <i class="fas fa-book-reader fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Input Setoran</h5>
                    <p class="card-text">Kelola progres hafalan santri sesuai mata pelajaran.</p>
                    <a href="<?php echo e(route('hafalan_santri.index')); ?>" class="btn btn-sm btn-primary mt-auto">
                        Input Setoran
                    </a>
                </div>
            </div>
        </div>

        
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center d-flex flex-column align-items-center">
                    <i class="fas fa-edit fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Input Nilai</h5>
                    <p class="card-text">Masukkan dan kelola nilai santri untuk sesi pembelajaran.</p>
                    <a href="<?php echo e(route('ustadz.nilai.index')); ?>" class="btn btn-primary mt-auto">Kelola Nilai</a>
                </div>
            </div>
        </div>

        
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center d-flex flex-column align-items-center">
                    <i class="fas fa-exclamation-circle fa-3x text-danger mb-3"></i>
                    <h5 class="card-title">Catat Pelanggaran</h5>
                    <p class="card-text">Laporkan pelanggaran yang dilakukan santri.</p>
                    <a href="<?php echo e(route('ustadz.pelanggaran.index')); ?>" class="btn btn-danger mt-auto">Catat Pelanggaran</a>
                </div>
            </div>
        </div>

        
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center d-flex flex-column align-items-center">
                    <i class="fas fa-user-check fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Input Kehadiran</h5>
                    <p class="card-text">Catat kehadiran santri setiap sesi.</p>
                    <a href="<?php echo e(route('ustadz.kehadiran.index')); ?>" class="btn btn-success mt-auto">Input Kehadiran</a>
                </div>
            </div>
        </div>

        
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center d-flex flex-column align-items-center">
                    <i class="fas fa-calendar-alt fa-3x text-info mb-3"></i>
                    <h5 class="card-title">Lihat Jadwal</h5>
                    <p class="card-text">Tinjau jadwal pelajaran hari ini dan mendatang.</p>
                    <a href="<?php echo e(route('ustadz.jadwal.index')); ?>" class="btn btn-info mt-auto">Lihat Jadwal</a>
                </div>
            </div>
        </div>

        
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center d-flex flex-column align-items-center">
                    <i class="fas fa-hand-holding fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Kelola Perizinan</h5>
                    <p class="card-text">Setujui atau tolak permohonan izin dari santri.</p>
                    <a href="<?php echo e(route('ustadz.perizinan.index')); ?>" class="btn btn-warning mt-auto">Kelola Perizinan</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/dashboard/ustadz.blade.php ENDPATH**/ ?>