

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Manajemen Data Ustadz</h1>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <a href="<?php echo e(route('admin.ustadz.create')); ?>" class="btn btn-primary mb-3">Tambah Ustadz Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Spesialisasi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $ustadz; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($u->nip); ?></td>
                <td><?php echo e($u->nama_lengkap); ?></td>
                <td><?php echo e($u->email ?? '-'); ?></td>
                <td><?php echo e($u->spesialisasi ?? '-'); ?></td>
                <td><?php echo e($u->status_aktif); ?></td>
                <td>
                    <a href="<?php echo e(route('admin.ustadz.show', $u->id)); ?>" class="btn btn-info btn-sm">Detail</a>
                    <a href="<?php echo e(route('admin.ustadz.edit', $u->id)); ?>" class="btn btn-warning btn-sm">Edit</a>
                    <form action="<?php echo e(route('admin.ustadz.destroy', $u->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ustadz ini?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7">Tidak ada data ustadz.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php echo e($ustadz->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/ustadz/index.blade.php ENDPATH**/ ?>