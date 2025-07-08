

<?php $__env->startSection('title', 'Form Presensi Ustadz'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1 class="mb-4">Form Kehadiran Santri</h1>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <form action="<?php echo e(route('ustadz.kehadiran.simpan', ['jadwal_id' => $jadwal->id])); ?>" method="POST">
        <?php echo csrf_field(); ?>

        
        <input type="hidden" name="jadwal_id" value="<?php echo e($jadwal->id); ?>">
        <input type="hidden" name="mata_pelajaran_id" value="<?php echo e($jadwal->mata_pelajaran_id); ?>">
        <input type="hidden" name="kelas_id" value="<?php echo e($jadwal->kelas_id); ?>">
        <input type="hidden" name="jam_ke" value="<?php echo e($jadwal->jam_ke); ?>">
        <input type="hidden" name="tanggal" value="<?php echo e(now()->format('Y-m-d')); ?>">

        
        <div class="mb-3 p-3 rounded border bg-light">
            <strong>Mata Pelajaran:</strong> <?php echo e($jadwal->mataPelajaran->nama_mapel ?? '-'); ?><br>
            <strong>Kelas:</strong> <?php echo e($jadwal->kelas->nama_kelas ?? '-'); ?><br>
            <strong>Jam:</strong> <?php echo e($jadwal->jam_mulai); ?> - <?php echo e($jadwal->jam_selesai); ?><br>
            <strong>Tanggal:</strong> <?php echo e(now()->format('d-m-Y')); ?>

        </div>

        
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Nama Santri</th>
                        <th class="text-center">H</th>
                        <th class="text-center">I</th>
                        <th class="text-center">S</th>
                        <th class="text-center">A</th>
                        <th class="text-center">T</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $santris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $santri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($santri->nama_lengkap); ?></td>
                            <?php $__currentLoopData = ['H' => 'Hadir', 'I' => 'Izin', 'S' => 'Sakit', 'A' => 'Alpa', 'T' => 'Telat']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="text-center">
                                    <input type="radio" name="presensi[<?php echo e($santri->id); ?>]" value="<?php echo e($key); ?>" required>
                                </td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada santri dalam kelas ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan Presensi
            </button>
            <a href="<?php echo e(route('ustadz.dashboard')); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/ustadz/kehadiran/form.blade.php ENDPATH**/ ?>