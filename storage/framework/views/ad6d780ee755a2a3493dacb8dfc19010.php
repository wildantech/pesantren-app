

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Manajemen Data Kategori Konten</h1>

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

    <a href="<?php echo e(route('admin.kategori-konten.create')); ?>" class="btn btn-primary mb-3">Tambah Kategori Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $kategoriKonten; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($kk->nama_kategori); ?></td>
                <td><?php echo e($kk->deskripsi ?? '-'); ?></td>
                <td>
                    <a href="<?php echo e(route('admin.kategori-konten.show', $kk->id)); ?>" class="btn btn-info btn-sm">Detail</a>
                    <a href="<?php echo e(route('admin.kategori-konten.edit', $kk->id)); ?>" class="btn btn-warning btn-sm">Edit</a>
                    <form action="<?php echo e(route('admin.kategori-konten.destroy', $kk->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="4">Tidak ada data kategori konten.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php echo e($kategoriKonten->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/kategori_konten/index.blade.php ENDPATH**/ ?>