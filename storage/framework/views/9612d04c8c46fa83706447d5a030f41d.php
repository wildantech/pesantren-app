

<?php $__env->startSection('content'); ?>
<div class="container">
    <h3 class="mb-4">Daftar Pengajuan Izin Santri</h3>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($perizinan->count()): ?>
        <table class="table table-bordered table-hover table-sm">
            <thead class="table-light">
                <tr>
                    <th>Nama Santri</th>
                    <th>Kelas</th>
                    <th>Tanggal</th>
                    <th>Alasan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $perizinan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($p->santri->nama_lengkap); ?></td>
                        <td><?php echo e($p->santri->kelas->nama_kelas ?? '-'); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($p->tanggal_pengajuan)->translatedFormat('d M Y')); ?></td>
                        <td><?php echo e($p->alasan_izin); ?></td>
                        <td>
                            <span class="badge bg-secondary"><?php echo e($p->status_persetujuan); ?></span>
                        </td>
                        <td>
                            <form action="<?php echo e(route('ustadz.perizinan.setujui', $p->id)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="status_persetujuan" value="Disetujui">
                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui izin ini?')">Setujui</button>
                            </form>

                            <form action="<?php echo e(route('ustadz.perizinan.setujui', $p->id)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="status_persetujuan" value="Ditolak">
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak izin ini?')">Tolak</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">
            Tidak ada pengajuan izin yang menunggu persetujuan hari ini.
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/ustadz/perizinan/index.blade.php ENDPATH**/ ?>