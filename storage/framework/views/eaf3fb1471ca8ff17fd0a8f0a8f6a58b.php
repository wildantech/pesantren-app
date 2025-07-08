

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Manajemen Data Nilai</h1>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <a href="<?php echo e(route('admin.nilai.create')); ?>" class="btn btn-primary mb-3">Tambah Nilai Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Santri</th>
                <th>Mata Pelajaran</th>
                <th>Hafalan</th>
                <th>Pembacaan</th>
                <th>Pemahaman</th>
                <th>Semester</th>
                <th>Tahun Ajaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $nilai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($nl->santri->nama_lengkap ?? 'N/A'); ?></td>
                <td><?php echo e($nl->mataPelajaran->nama_mapel ?? 'N/A'); ?></td>
                <td><?php echo e($nl->nilai_hafalan ?? '-'); ?></td>
                <td><?php echo e($nl->nilai_pembacaan ?? '-'); ?></td>
                <td><?php echo e($nl->nilai_pemahaman ?? '-'); ?></td>
                <td><?php echo e($nl->semester ?? '-'); ?></td>
                <td><?php echo e($nl->tahun_ajaran ?? '-'); ?></td>
                <td>
                    <a href="<?php echo e(route('admin.nilai.show', $nl->id)); ?>" class="btn btn-info btn-sm">Detail</a>
                    <a href="<?php echo e(route('admin.nilai.edit', $nl->id)); ?>" class="btn btn-warning btn-sm">Edit</a>
                    <form action="<?php echo e(route('admin.nilai.destroy', $nl->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data nilai ini?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="9">Tidak ada data nilai.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php echo e($nilai->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/nilai/index.blade.php ENDPATH**/ ?>