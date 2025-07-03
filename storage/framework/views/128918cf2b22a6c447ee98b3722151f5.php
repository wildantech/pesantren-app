

<?php $__env->startSection('content'); ?>
<div class="container">
    <h3 class="mb-4">Daftar Pengajuan Perizinan Santri</h3>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    
    <?php if(session('error')): ?>
        <div class="alert alert-danger">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead class="thead-light">
            <tr>
                <th>Santri</th>
                <th>Periode Izin</th>
                <th>Alasan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $perizinan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($p->santri->nama_lengkap ?? '-'); ?></td>
                    <td>
                        <?php echo e(\Carbon\Carbon::parse($p->tanggal_mulai_izin)->translatedFormat('d M Y')); ?>

                        -
                        <?php echo e(\Carbon\Carbon::parse($p->tanggal_selesai_izin)->translatedFormat('d M Y')); ?>

                    </td>
                    <td><?php echo e($p->alasan_izin); ?></td>
                    <td>
                        <span class="badge
                            <?php echo e($p->status_persetujuan === 'Disetujui' ? 'bg-success' :
                               ($p->status_persetujuan === 'Ditolak' ? 'bg-danger' : 'bg-warning text-dark')); ?>">
                            <?php echo e($p->status_persetujuan); ?>

                        </span>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="text-center text-muted">Belum ada pengajuan.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

   <a href="<?php echo e(route('wali.perizinan.ajukan')); ?>" class="btn btn-primary">Ajukan Izin</a>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/wali/perizinan/index.blade.php ENDPATH**/ ?>