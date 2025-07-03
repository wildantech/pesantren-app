 

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Manajemen Data Santri</h1>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <a href="<?php echo e(route('admin.santri.create')); ?>" class="btn btn-primary mb-3">Tambah Santri Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>NISN</th>
                <th>Nama Lengkap</th>
                <th>Kelas</th>
                <th>Asrama</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $santri; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($s->nisn); ?></td>
                <td><?php echo e($s->nama_lengkap); ?></td>
                <td><?php echo e($s->kelas->nama_kelas ?? '-'); ?></td> 
                <td><?php echo e($s->asrama->nama_asrama ?? '-'); ?></td> 
                <td><?php echo e($s->status_aktif); ?></td>
                <td>
                    <a href="<?php echo e(route('admin.santri.show', $s->id)); ?>" class="btn btn-info btn-sm">Detail</a>
                    <a href="<?php echo e(route('admin.santri.edit', $s->id)); ?>" class="btn btn-warning btn-sm">Edit</a>
                    <form action="<?php echo e(route('admin.santri.destroy', $s->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus santri ini?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7">Tidak ada data santri.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php echo e($santri->links()); ?> 
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/santri/index.blade.php ENDPATH**/ ?>