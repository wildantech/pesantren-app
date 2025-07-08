

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Detail Wali Santri: <?php echo e($wali->nama_lengkap); ?></h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Nama Lengkap:</strong> <?php echo e($wali->nama_lengkap); ?></p>
            <p><strong>Nomor HP:</strong> <?php echo e($wali->no_hp_wali); ?></p>
            <p><strong>Email:</strong> <?php echo e($wali->email_wali ?? '-'); ?></p>
            <p><strong>Alamat:</strong> <?php echo e($wali->alamat_wali); ?></p>
            <p><strong>Hubungan dengan Santri:</strong> <?php echo e($wali->hubungan_dengan_santri); ?></p>
           
           <p><strong>Santri yang Diasuh:</strong><br>
    <?php $__empty_1 = true; $__currentLoopData = $wali->santri; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $santri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        • <?php echo e($santri->nama_lengkap); ?> (NISN: <?php echo e($santri->nisn); ?>)<br>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <em>Tidak ada santri terkait</em>
    <?php endif; ?>
</p>
        </div>
    </div>

    <a href="<?php echo e(route('admin.walis.edit', $wali->id)); ?>" class="btn btn-warning">Edit</a>
    <form action="<?php echo e(route('admin.walis.destroy', $wali->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus wali ini?');">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="<?php echo e(route('admin.walis.index')); ?>" class="btn btn-secondary">Kembali ke Daftar Wali Santri</a>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/walis/show.blade.php ENDPATH**/ ?>