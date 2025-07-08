

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Edit Data Perizinan Santri</h1>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.perizinan.update', $perizinan->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-3">
            <label for="santri_id" class="form-label">Santri</label>
            <select class="form-control" id="santri_id" name="santri_id" required>
                <option value="">Pilih Santri</option>
                <?php $__currentLoopData = $santri; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s->id); ?>" <?php echo e(old('santri_id', $perizinan->santri_id) == $s->id ? 'selected' : ''); ?>><?php echo e($s->nama_lengkap); ?> (NISN: <?php echo e($s->nisn); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="jenis_izin" class="form-label">Jenis Izin</label>
            <select class="form-control" id="jenis_izin" name="jenis_izin" required>
                <option value="">Pilih Jenis Izin</option>
                <?php $__currentLoopData = $jenis_izin_options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($jenis); ?>" <?php echo e(old('jenis_izin', $perizinan->jenis_izin) == $jenis ? 'selected' : ''); ?>><?php echo e($jenis); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="alasan_izin" class="form-label">Alasan Izin</label>
            <textarea class="form-control" id="alasan_izin" name="alasan_izin" rows="4" required><?php echo e(old('alasan_izin', $perizinan->alasan_izin)); ?></textarea>
        </div>
        <div class="mb-3">
            <label for="tanggal_mulai_izin" class="form-label">Tanggal Mulai Izin</label>
            <input type="date" class="form-control" id="tanggal_mulai_izin" name="tanggal_mulai_izin" value="<?php echo e(old('tanggal_mulai_izin', $perizinan->tanggal_mulai_izin)); ?>" required>
        </div>
        <div class="mb-3">
            <label for="tanggal_selesai_izin" class="form-label">Tanggal Selesai Izin</label>
            <input type="date" class="form-control" id="tanggal_selesai_izin" name="tanggal_selesai_izin" value="<?php echo e(old('tanggal_selesai_izin', $perizinan->tanggal_selesai_izin)); ?>" required>
        </div>
        <div class="mb-3">
            <label for="status_persetujuan" class="form-label">Status Persetujuan</label>
            <select class="form-control" id="status_persetujuan" name="status_persetujuan" required>
                <?php $__currentLoopData = $status_persetujuan_options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($status); ?>" <?php echo e(old('status_persetujuan', $perizinan->status_persetujuan) == $status ? 'selected' : ''); ?>><?php echo e($status); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="catatan_penyetuju" class="form-label">Catatan Penyetuju (Opsional)</label>
            <textarea class="form-control" id="catatan_penyetuju" name="catatan_penyetuju" rows="3"><?php echo e(old('catatan_penyetuju', $perizinan->catatan_penyetuju)); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update Perizinan</button>
        <a href="<?php echo e(route('admin.perizinan.index')); ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/perizinan/edit.blade.php ENDPATH**/ ?>