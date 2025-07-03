 

<?php $__env->startSection('title', 'Jadwal Pelajaran Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Jadwal Pelajaran Saya</h1>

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
                <p class="text-gray-800">Kelas: <strong><?php echo e($santri->kelas->nama_kelas ?? 'N/A'); ?></strong></p>
            </div>
        </div>
    <?php endif; ?>

    
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Jadwal Pelajaran</h6>
        </div>
        <div class="card-body">
            <?php if($jadwal->isEmpty()): ?>
                <div class="alert alert-info text-center">
                    Belum ada jadwal pelajaran yang tersedia untuk Anda.
                </div>
            <?php else: ?>
                
                <?php $__currentLoopData = $jadwal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hari => $jadwalPerHari): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <h5 class="h5 font-weight-bold text-gray-700 mb-3 mt-4"><?php echo e(ucfirst($hari)); ?></h5> 
                    <div class="table-responsive mb-5">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Jam Mulai</th>
                                    <th>Jam Selesai</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Ustadz Pengajar</th>
                                    <th>Ruang Kelas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $jadwalPerHari; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                                    <tr>
                                        <td><?php echo e(\Carbon\Carbon::parse($item->jam_mulai)->format('H:i')); ?></td>
                                        <td><?php echo e(\Carbon\Carbon::parse($item->jam_selesai)->format('H:i')); ?></td>
                                        <td><?php echo e($item->mataPelajaran->nama_mapel ?? '-'); ?></td>
                                        <td><?php echo e($item->ustadz->nama_lengkap ?? '-'); ?></td>
                                        <td><?php echo e($item->ruang_kelas ?? '-'); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>
    </div>

    
    <a href="<?php echo e(route('santri.dashboard')); ?>" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/santri/jadwal.blade.php ENDPATH**/ ?>