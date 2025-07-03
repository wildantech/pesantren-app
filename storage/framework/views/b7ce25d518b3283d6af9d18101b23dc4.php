 

<?php $__env->startSection('title', 'Nilai Akademik Santri'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Nilai Akademik Saya</h1>

    <?php if(session('error')): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <?php if(!$santri): ?>
        <div class="alert alert-warning text-center">
            Data santri tidak ditemukan untuk akun ini.
        </div>
    <?php elseif($nilais->isEmpty()): ?>
        <div class="alert alert-info text-center">
            Belum ada nilai tersedia untuk Anda.
        </div>
    <?php else: ?>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Rincian Nilai</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Mata Pelajaran</th>
                                <th>Semester</th>
                                <th>Tahun Ajaran</th>
                                <th>Hafalan</th>
                                <th>Pembacaan</th>
                                <th>Pemahaman</th>
                                <th>Catatan Ustadz</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $nilais; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($loop->iteration); ?></td>
                                    <td><?php echo e($item->mataPelajaran->nama_mapel ?? '-'); ?></td>
                                    <td><?php echo e($item->semester ?? '-'); ?></td>
                                    <td><?php echo e($item->tahun_ajaran ?? '-'); ?></td>
                                    <td>
                                        
                                        <?php if($item->nilai_hafalan !== null && $item->nilai_hafalan !== ''): ?>
                                            <?php
                                                $displayValue = (float)$item->nilai_hafalan;
                                                $classType = '';
                                                if ($displayValue >= 85) {
                                                    $classType = 'success';
                                                } elseif ($displayValue >= 70) {
                                                    $classType = 'warning';
                                                } else {
                                                    $classType = 'danger';
                                                }
                                            ?>
                                            <span class="badge bg-<?php echo e($classType); ?>">
                                                <?php echo e($item->nilai_hafalan); ?>

                                            </span>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        
                                        <?php if($item->nilai_pembacaan !== null && $item->nilai_pembacaan !== ''): ?>
                                            <?php
                                                $displayValue = (float)$item->nilai_pembacaan;
                                                $classType = '';
                                                if ($displayValue >= 85) {
                                                    $classType = 'success';
                                                } elseif ($displayValue >= 70) {
                                                    $classType = 'warning';
                                                } else {
                                                    $classType = 'danger';
                                                }
                                            ?>
                                            <span class="badge bg-<?php echo e($classType); ?>">
                                                <?php echo e($item->nilai_pembacaan); ?>

                                            </span>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        
                                        <?php if($item->nilai_pemahaman !== null && $item->nilai_pemahaman !== ''): ?>
                                            <?php
                                                $displayValue = (float)$item->nilai_pemahaman;
                                                $classType = '';
                                                if ($displayValue >= 85) {
                                                    $classType = 'success';
                                                } elseif ($displayValue >= 70) {
                                                    $classType = 'warning';
                                                } else {
                                                    $classType = 'danger';
                                                }
                                            ?>
                                            <span class="badge bg-<?php echo e($classType); ?>">
                                                <?php echo e($item->nilai_pemahaman); ?>

                                            </span>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($item->catatan_ustadz ?? '-'); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <a href="<?php echo e(route('santri.dashboard')); ?>" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    
    <script src="<?php echo e(asset('vendor/datatables/jquery.dataTables.min.js')); ?>"></script>
    <script src="<?php echo e(asset('vendor/datatables/dataTables.bootstrap4.min.js')); ?>"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "paging": true,
                "ordering": true,
                "info": true
            });
        });
    </script>
    
    
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
    
    <link href="<?php echo e(asset('vendor/datatables/dataTables.bootstrap4.min.css')); ?>" rel="stylesheet">
    
    
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/santri/nilai.blade.php ENDPATH**/ ?>