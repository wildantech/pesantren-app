

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Detail Kelas: <?php echo e($kelas->nama_kelas); ?></h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Nama Kelas:</strong> <?php echo e($kelas->nama_kelas); ?></p>
           
            <p><strong>Tahun Ajaran:</strong> <?php echo e($kelas->tahun_ajaran); ?></p>
            <p><strong>Wali Kelas:</strong> <?php echo e($kelas->ustadz->nama_lengkap ?? 'Belum Ditentukan'); ?> (NIP: <?php echo e($kelas->ustadz->nip ?? '-'); ?>)</p>
        
            
            
        </div>
    </div>

    <a href="<?php echo e(route('admin.kelas.edit', $kelas->id)); ?>" class="btn btn-warning">Edit</a>
    <form action="<?php echo e(route('admin.kelas.destroy', $kelas->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?');">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="<?php echo e(route('admin.kelas.index')); ?>" class="btn btn-secondary">Kembali ke Daftar Kelas</a>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/kelas/show.blade.php ENDPATH**/ ?>