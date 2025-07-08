

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Detail Kategori Konten: <?php echo e($kategoriKonten->nama_kategori); ?></h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Nama Kategori:</strong> <?php echo e($kategoriKonten->nama_kategori); ?></p>
            <p><strong>Deskripsi:</strong> <?php echo e($kategoriKonten->deskripsi ?? '-'); ?></p>
        </div>
    </div>

    <a href="<?php echo e(route('admin.kategori-konten.edit', $kategoriKonten->id)); ?>" class="btn btn-warning">Edit</a>
    <form action="<?php echo e(route('admin.kategori-konten.destroy', $kategoriKonten->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="<?php echo e(route('admin.kategori-konten.index')); ?>" class="btn btn-secondary">Kembali ke Daftar Kategori Konten</a>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/kategori_konten/show.blade.php ENDPATH**/ ?>