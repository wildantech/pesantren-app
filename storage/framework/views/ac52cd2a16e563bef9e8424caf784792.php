



<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Manajemen Data Pembayaran</h1>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    
    <div class="d-flex justify-content-between mb-3">
        <a href="<?php echo e(route('admin.pembayaran.create')); ?>" class="btn btn-primary">Tambah Pembayaran Baru</a>
        <a href="<?php echo e(route('admin.rekap.pembayaran.index')); ?>" class="btn btn-info">Rekap Pembayaran</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Santri</th>
                <th>Jenis Pembayaran</th>
                <th>Jumlah</th>
                <th>Tanggal Pembayaran</th>
                <th>Periode</th>
                <th>Status</th>
                <th>Bukti</th>
                <th>Metode</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $pembayaran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($pb->santri->nama_lengkap ?? 'N/A'); ?></td>
                <td><?php echo e($pb->jenis_pembayaran); ?></td>
                <td>Rp <?php echo e(number_format($pb->jumlah_bayar, 2, ',', '.')); ?></td>
                <td><?php echo e(\Carbon\Carbon::parse($pb->tanggal_bayar)->format('d-m-Y')); ?></td>
                <td><?php echo e($pb->periode ?? '-'); ?></td>
                <td><?php echo e($pb->status_pembayaran ?? '-'); ?></td>
                <td>
                    <?php if($pb->bukti_pembayaran): ?>
                        <a href="<?php echo e(asset('storage/' . $pb->bukti_pembayaran)); ?>" target="_blank">Lihat</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td><?php echo e($pb->metode_pembayaran ?? '-'); ?></td>
                <td><?php echo e($pb->keterangan ?? '-'); ?></td>
                <td>
                    <a href="<?php echo e(route('admin.pembayaran.show', $pb->id)); ?>" class="btn btn-info btn-sm">Detail</a>
                    <a href="<?php echo e(route('admin.pembayaran.edit', $pb->id)); ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="<?php echo e(route('admin.pembayaran.cetak', $pb->id)); ?>" class="btn btn-secondary btn-sm" target="_blank">Cetak</a>

                    <form action="<?php echo e(route('admin.pembayaran.destroy', $pb->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pembayaran ini?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="12">Tidak ada data pembayaran.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php echo e($pembayaran->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/pembayaran/index.blade.php ENDPATH**/ ?>