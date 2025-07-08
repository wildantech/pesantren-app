

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Detail Mata Pelajaran: <?php echo e($mapel->nama_mapel); ?></h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Nama Mata Pelajaran:</strong> <?php echo e($mapel->nama_mapel); ?></p>
            <p><strong>Deskripsi:</strong> <?php echo e($mapel->deskripsi ?? '-'); ?></p>
        </div>
    </div>

    <a href="<?php echo e(route('admin.mapel.edit', $mapel->id)); ?>" class="btn btn-warning">Edit</a>
    <form action="<?php echo e(route('admin.mapel.destroy', $mapel->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mata pelajaran ini?');">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="<?php echo e(route('admin.mapel.index')); ?>" class="btn btn-secondary">Kembali ke Daftar Mata Pelajaran</a>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/mapel/show.blade.php ENDPATH**/ ?>