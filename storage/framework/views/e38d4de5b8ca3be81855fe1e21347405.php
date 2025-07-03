

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Manajemen Data Perizinan Santri</h1>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <a href="<?php echo e(route('admin.perizinan.create')); ?>" class="btn btn-primary mb-3">Ajukan Perizinan Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Santri</th>
                <th>Jenis Izin</th>
                <th>Alasan Izin</th>
                <th>Tanggal Pengajuan</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Status Persetujuan</th>
                <th>Catatan Penyetuju</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $perizinan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $izin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($izin->santri->nama_lengkap ?? '-'); ?></td>
                <td><?php echo e($izin->jenis_izin); ?></td>
                <td><?php echo e($izin->alasan_izin); ?></td>
                <td><?php echo e(\Carbon\Carbon::parse($izin->tanggal_pengajuan)->format('d-m-Y')); ?></td>
                <td><?php echo e(\Carbon\Carbon::parse($izin->tanggal_mulai_izin)->format('d-m-Y')); ?></td>
                <td><?php echo e(\Carbon\Carbon::parse($izin->tanggal_selesai_izin)->format('d-m-Y')); ?></td>
                <td><?php echo e($izin->status_persetujuan); ?></td>
                <td><?php echo e($izin->catatan_penyetuju ?? '-'); ?></td>
                <td>
                    <a href="<?php echo e(route('admin.perizinan.show', $izin->id)); ?>" class="btn btn-info btn-sm">Detail</a>
                    <a href="<?php echo e(route('admin.perizinan.edit', $izin->id)); ?>" class="btn btn-warning btn-sm">Edit</a>
                    <form action="<?php echo e(route('admin.perizinan.destroy', $izin->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus data ini?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="10">Tidak ada data perizinan.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php echo e($perizinan->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/perizinan/index.blade.php ENDPATH**/ ?>