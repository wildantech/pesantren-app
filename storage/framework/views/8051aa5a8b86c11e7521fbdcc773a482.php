

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Detail Asrama: <?php echo e($asrama->nama_asrama); ?></h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Nama Asrama:</strong> <?php echo e($asrama->nama_asrama); ?></p>
            <p><strong>Jenis Asrama:</strong> <?php echo e($asrama->jenis_asrama); ?></p>
            <p><strong>Kapasitas:</strong> <?php echo e($asrama->kapasitas); ?></p>
            <p><strong>Lokasi:</strong> <?php echo e($asrama->lokasi ?? '-'); ?></p>
            
            
        </div>
    </div>

    <a href="<?php echo e(route('admin.asrama.edit', $asrama->id)); ?>" class="btn btn-warning">Edit</a>
    <form action="<?php echo e(route('admin.asrama.destroy', $asrama->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus asrama ini?');">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="<?php echo e(route('admin.asrama.index')); ?>" class="btn btn-secondary">Kembali ke Daftar Asrama</a>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/asrama/show.blade.php ENDPATH**/ ?>