

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Manajemen Data Jadwal Pelajaran</h1>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <a href="<?php echo e(route('admin.jadwal-pelajaran.create')); ?>" class="btn btn-primary mb-3">Tambah Jadwal Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Mata Pelajaran</th>
                <th>Guru</th>
                <th>Hari</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $jadwalPelajaran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($jp->mataPelajaran->nama_mapel ?? 'N/A'); ?></td>
                <td><?php echo e($jp->ustadz->nama_lengkap ?? 'N/A'); ?></td>
                <td><?php echo e($jp->hari); ?></td>
                <td><?php echo e(\Carbon\Carbon::parse($jp->jam_mulai)->format('H:i')); ?></td>
                <td><?php echo e(\Carbon\Carbon::parse($jp->jam_selesai)->format('H:i')); ?></td>
                
                <td><?php echo e($jp->kelas->nama_kelas ?? '-'); ?></td>
                <td>
                    <a href="<?php echo e(route('admin.jadwal-pelajaran.show', $jp->id)); ?>" class="btn btn-info btn-sm">Detail</a>
                    <a href="<?php echo e(route('admin.jadwal-pelajaran.edit', $jp->id)); ?>" class="btn btn-warning btn-sm">Edit</a>
                    <form action="<?php echo e(route('admin.jadwal-pelajaran.destroy', $jp->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data jadwal pelajaran ini?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="9">Tidak ada data jadwal pelajaran.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php echo e($jadwalPelajaran->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/jadwal_pelajaran/index.blade.php ENDPATH**/ ?>