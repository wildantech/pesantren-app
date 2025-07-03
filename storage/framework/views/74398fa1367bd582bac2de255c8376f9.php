
<?php $__env->startSection('title', 'Nilai Anak'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Lihat Nilai Anak</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <?php if($nilai->count()): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th>Hafalan</th>
                            <th>Pembacaan</th>
                            <th>Pemahaman</th>
                            <th>Catatan</th>
                            <th>Semester</th>
                            <th>Tahun Ajaran</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $nilai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($item->mataPelajaran->nama_mapel ?? '-'); ?></td>
                            <td>
                                <span class="badge bg-<?php echo e($item->nilai_hafalan >= 85 ? 'success' : ($item->nilai_hafalan >= 70 ? 'warning' : 'danger')); ?>">
                                    <?php echo e($item->nilai_hafalan); ?>

                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo e($item->nilai_pembacaan >= 85 ? 'success' : ($item->nilai_pembacaan >= 70 ? 'warning' : 'danger')); ?>">
                                    <?php echo e($item->nilai_pembacaan); ?>

                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo e($item->nilai_pemahaman >= 85 ? 'success' : ($item->nilai_pemahaman >= 70 ? 'warning' : 'danger')); ?>">
                                    <?php echo e($item->nilai_pemahaman); ?>

                                </span>
                            </td>
                            <td><?php echo e($item->catatan_ustadz ?? '-'); ?></td>
                            <td><?php echo e($item->semester); ?></td>
                            <td><?php echo e($item->tahun_ajaran); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($item->created_at)->format('d-m-Y')); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="alert alert-info text-center">Belum ada data nilai tersedia.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/wali/nilai/index.blade.php ENDPATH**/ ?>