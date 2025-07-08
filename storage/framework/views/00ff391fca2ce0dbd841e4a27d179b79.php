

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Manajemen Data Wali Santri</h1>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <a href="<?php echo e(route('admin.walis.create')); ?>" class="btn btn-primary mb-3">Tambah Wali Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Wali</th>
                <th>Nomor HP</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Santri Diasuh</th>
                <th>Hubungan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $walis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wali): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($wali->nama_wali); ?></td>
                <td><?php echo e($wali->no_hp_wali); ?></td>
                <td><?php echo e($wali->email_wali ?? '-'); ?></td>
                <td><?php echo e($wali->alamat_wali ?? '-'); ?></td>
                
                <td>
                    <?php $__empty_1 = true; $__currentLoopData = $wali->santri; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $santri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        • <?php echo e($santri->nama_lengkap); ?><br>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <em>- Tidak ada santri -</em>
                    <?php endif; ?>
                </td>

                <td><?php echo e($wali->hubungan_dengan_santri); ?></td>
                <td>
                    <a href="<?php echo e(route('admin.walis.show', $wali->id)); ?>" class="btn btn-info btn-sm">Detail</a>
                    <a href="<?php echo e(route('admin.walis.edit', $wali->id)); ?>" class="btn btn-warning btn-sm">Edit</a>
                    <form action="<?php echo e(route('admin.walis.destroy', $wali->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <?php echo e($walis->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/walis/index.blade.php ENDPATH**/ ?>