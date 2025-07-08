

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Edit Data Kelas: <?php echo e($kelas->nama_kelas); ?></h1>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.kelas.update', ['kelas' => $kelas->id])); ?>" method="POST">

        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-3">
            <label for="nama_kelas" class="form-label">Nama Kelas</label>
            <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" value="<?php echo e(old('nama_kelas', $kelas->nama_kelas)); ?>" required>
        </div>

       

        <div class="mb-3">
            <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
            <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" value="<?php echo e(old('tahun_ajaran', $kelas->tahun_ajaran)); ?>" required>
        </div>

        <div class="mb-3">
           <label for="mustahiq_id" class="form-label">Wali Kelas (Ustadz)</label>
<select class="form-control" id="mustahiq_id" name="mustahiq_id">

                <option value="">Pilih Wali Kelas</option>
                <?php $__currentLoopData = $ustadz; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($u->id); ?>" <?php echo e(old('mustahiq_id', $kelas->ustadz_id) == $u->id ? 'selected' : ''); ?>>
                        <?php echo e($u->nama_lengkap); ?> (NIP: <?php echo e($u->nip); ?>)
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        

        <button type="submit" class="btn btn-primary">Update Kelas</button>
        <a href="<?php echo e(route('admin.kelas.index')); ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/kelas/edit.blade.php ENDPATH**/ ?>