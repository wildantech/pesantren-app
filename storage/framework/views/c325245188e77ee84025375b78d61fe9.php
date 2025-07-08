

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Edit Data Wali Santri: <?php echo e($wali->nama_lengkap); ?></h1>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.walis.update', $wali->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-3">
            <label for="nama_wali" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama_wali" name="nama_wali" value="<?php echo e(old('nama_wali', $wali->nama_wali)); ?>" required>
        </div>
        <div class="mb-3">
            <label for="no_hp_wali" class="form-label">Nomor HP</label>
            <input type="text" class="form-control" id="no_hp_wali" name="no_hp_wali" value="<?php echo e(old('no_hp_wali', $wali->no_hp_wali)); ?>" required>
        </div>
        <div class="mb-3">
            <label for="email_wali" class="form-label">Email</label>
            <input type="email_wali" class="form-control" id="emaila_wali" name="email_wali" value="<?php echo e(old('email_wali', $wali->email_wali)); ?>">
        </div>
        <div class="mb-3">
            <label for="alamat_wali" class="form-label">Alamat</label>
            <textarea class="form-control" id="alamat_wali" name="alamat_wali" required><?php echo e(old('alamat_wali', $wali->alamat_wali ?? '')); ?></textarea>
        </div>
        <div class="mb-3">
            <label for="hubungan_dengan_santri" class="form-label">Hubungan dengan Santri</label>
            <input type="text" class="form-control" id="hubungan_dengan_santri" name="hubungan_dengan_santri" value="<?php echo e(old('hubungan_dengan_santri', $wali->hubungan_dengan_santri)); ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="santri_id" class="form-label">Santri yang Diasuh</label>
            <select class="form-control" id="santri_id" name="santri_id" required>
                <option value="">Pilih Santri</option>
                <?php $__currentLoopData = $santri; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s->id); ?>" <?php echo e(old('santri_id', $wali->santri_id) == $s->id ? 'selected' : ''); ?>><?php echo e($s->nama_lengkap); ?> (NISN: <?php echo e($s->nisn); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
       
        <button type="submit" class="btn btn-primary">Update Wali</button>
        <a href="<?php echo e(route('admin.walis.index')); ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/walis/edit.blade.php ENDPATH**/ ?>