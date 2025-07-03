 

<?php $__env->startSection('title', 'Cek Pembayaran Anak'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Cek Pembayaran Anak Saya</h1>

    <?php if(session('error')): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <?php if($santri): ?>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Santri</h6>
            </div>
            <div class="card-body">
                <p class="text-gray-800">Nama Lengkap: <strong><?php echo e($santri->nama_lengkap ?? 'N/A'); ?></strong></p>
                <p class="text-gray-800">NISN: <strong><?php echo e($santri->nisn ?? 'N/A'); ?></strong></p>
            </div>
        </div>
    <?php endif; ?>

    
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pembayaran</h6>
        </div>
        <div class="card-body">
            
            <?php if($pembayarans->isEmpty()): ?>
                <div class="alert alert-info text-center">
                    Belum ada data pembayaran tersedia untuk anak Anda.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Jenis Pembayaran</th>
                                <th>Jumlah Bayar</th>
                                <th>Tanggal Bayar</th>
                                <th>Metode Pembayaran</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <?php $__currentLoopData = $pembayarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pembayaranItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($pembayaranItem->jenis_pembayaran ?? '-'); ?></td>
                                <td>Rp <?php echo e(number_format($pembayaranItem->jumlah_bayar ?? 0, 0, ',', '.')); ?></td>
                                <td><?php echo e(\Carbon\Carbon::parse($pembayaranItem->tanggal_bayar)->format('d-m-Y')); ?></td>
                                <td><?php echo e($pembayaranItem->metode_pembayaran ?? '-'); ?></td>
                                <td><?php echo e($pembayaranItem->keterangan ?? '-'); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-secondary mt-3">Kembali ke Dashboard Wali</a>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/wali/pembayaran/index.blade.php ENDPATH**/ ?>