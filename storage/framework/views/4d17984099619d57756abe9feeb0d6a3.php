

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Edit Data Asrama: <?php echo e($asrama->nama_asrama); ?></h1>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.asrama.update', $asrama->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-3">
            <label for="nama_asrama" class="form-label">Nama Asrama</label>
            <input type="text" class="form-control" id="nama_asrama" name="nama_asrama" value="<?php echo e(old('nama_asrama', $asrama->nama_asrama)); ?>" required>
        </div>
        <div class="mb-3">
            <label for="jenis_asrama" class="form-label">Jenis Asrama</label>
            <select class="form-control" id="jenis_asrama" name="jenis_asrama" required>
                <option value="Putra" <?php echo e(old('jenis_asrama', $asrama->jenis_asrama) == 'Putra' ? 'selected' : ''); ?>>Putra</option>
                <option value="Putri" <?php echo e(old('jenis_asrama', $asrama->jenis_asrama) == 'Putri' ? 'selected' : ''); ?>>Putri</option>
            </select>
        </div>
        <div class="mb-3 d-none">
    <label for="kapasitas" class="form-label">Kapasitas</label>
    <input type="number" class="form-control" id="kapasitas" name="kapasitas" value="30" min="1">
</div>
        <div class="mb-3">
            <label for="lokasi" class="form-label">Lokasi</label>
            <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?php echo e(old('lokasi', $asrama->lokasi)); ?>">
        </div>
       
        
        <button type="submit" class="btn btn-primary">Update Asrama</button>
        <a href="<?php echo e(route('admin.asrama.index')); ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/asrama/edit.blade.php ENDPATH**/ ?>