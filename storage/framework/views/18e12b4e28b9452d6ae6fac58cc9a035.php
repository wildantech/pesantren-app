

<?php $__env->startSection('title', 'Dashboard Ustadz'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="mb-4">Jadwal Hari Ini</h1>

    <?php if($jadwalHariIni->isEmpty()): ?>
        <div class="alert alert-info">Tidak ada jadwal pelajaran hari ini.</div>
    <?php else: ?>
        <div class="card shadow">
            <div class="card-body">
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
                                    <a href="<?php echo e(route('ustadz.presensi.form', $jadwal->id)); ?>" class="btn btn-success btn-sm">
                                        Isi Presensi
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/ustadz/kehadiran/index.blade.php ENDPATH**/ ?>