

<?php $__env->startSection('title', 'Catatan Pelanggaran Santri'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Catatan Pelanggaran Saya</h1>

    <?php if(session('error')): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <?php if(isset($santri) && $santri->nama_lengkap): ?>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Santri</h6>
            </div>
            <div class="card-body">
                <p>Nama Santri: <strong><?php echo e($santri->nama_lengkap); ?></strong></p>
                <p>Kelas: <strong><?php echo e($santri->kelas->nama_kelas ?? 'N/A'); ?></strong></p>
            </div>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pelanggaran</h6>
        </div>
        <div class="card-body">
            <?php if($pelanggaran->isEmpty()): ?>
                <div class="alert alert-info text-center">
                    Belum ada catatan pelanggaran yang tersedia untuk Anda.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Tanggal Pelanggaran</th>
                                <th>Jenis Pelanggaran</th>
                                <th>Deskripsi</th>
                                <th>Poin Pelanggaran</th>
                                <th>Tindakan/Sanksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $pelanggaran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_pelanggaran)->format('d-m-Y')); ?></td>
                                <td><?php echo e($item->jenis_pelanggaran ?? '-'); ?></td>
                                <td><?php echo e($item->deskripsi_pelanggaran ?? '-'); ?></td>
                                <td><?php echo e($item->poin_pelanggaran ?? '-'); ?></td>
                                <td><?php echo e($item->tindakan_disipliner ?? '-'); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <a href="<?php echo e(route('santri.dashboard')); ?>" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/santri/pelanggaran.blade.php ENDPATH**/ ?>