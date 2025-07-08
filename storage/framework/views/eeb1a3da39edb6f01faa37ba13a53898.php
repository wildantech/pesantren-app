

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Detail Perizinan Santri</h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Santri:</strong> <?php echo e($perizinan->santri->nama_lengkap ?? 'N/A'); ?> (NISN: <?php echo e($perizinan->santri->nisn ?? 'N/A'); ?>)</p>
            <p><strong>Jenis Izin:</strong> <?php echo e($perizinan->jenis_izin); ?></p>
            <p><strong>Alasan:</strong></p>
            <div class="border p-3 mb-3">
                <?php echo nl2br(e($perizinan->alasan_izin)); ?>

            </div>
            <p><strong>Tanggal Mulai:</strong> <?php echo e(\Carbon\Carbon::parse($perizinan->tanggal_mulai)->format('d-m-Y')); ?></p>
            <p><strong>Tanggal Akhir:</strong> <?php echo e($perizinan->tanggal_selesai_izin ? \Carbon\Carbon::parse($perizinan->tanggal_akhir)->format('d-m-Y') : '-'); ?></p>
            <p><strong>Status Persetujuan:</strong>
                <?php if($perizinan->status_persetujuan == 'Disetujui'): ?>
                    <span class="badge bg-success"><?php echo e($perizinan->status_persetujuan); ?></span>
                <?php elseif($perizinan->status_persetujuan == 'Ditolak'): ?>
                    <span class="badge bg-danger"><?php echo e($perizinan->status_persetujuan); ?></span>
                <?php else: ?>
                    <span class="badge bg-warning"><?php echo e($perizinan->status_persetujuan); ?></span>
                <?php endif; ?>
            </p>
            <p><strong>Catatan Admin:</strong> <?php echo e($perizinan->catatan_penyetuju ?? '-'); ?></p>
            <p><strong>Dibuat pada:</strong> <?php echo e(\Carbon\Carbon::parse($perizinan->created_at)->format('d-m-Y H:i:s')); ?></p>
            <p><strong>Terakhir Diperbarui:</strong> <?php echo e(\Carbon\Carbon::parse($perizinan->updated_at)->format('d-m-Y H:i:s')); ?></p>
        </div>
    </div>

    <a href="<?php echo e(route('admin.perizinan.edit', $perizinan->id)); ?>" class="btn btn-warning">Edit</a>
    <form action="<?php echo e(route('admin.perizinan.destroy', $perizinan->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data perizinan ini?');">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="<?php echo e(route('admin.perizinan.index')); ?>" class="btn btn-secondary">Kembali ke Daftar Perizinan</a>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/perizinan/show.blade.php ENDPATH**/ ?>