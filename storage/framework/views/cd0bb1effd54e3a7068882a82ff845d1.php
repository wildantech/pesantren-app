 

<?php $__env->startSection('title', 'Jadwal Mengajar Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Jadwal Mengajar Saya</h1>

    <?php if(session('error')): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    
    <?php if($ustadz): ?>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Ustadz</h6>
            </div>
            <div class="card-body">
                <p class="text-gray-800">Nama: <strong><?php echo e($ustadz->nama_lengkap ?? 'N/A'); ?></strong></p>
                <p class="text-gray-800">NIP: <strong><?php echo e($ustadz->nip ?? 'N/A'); ?></strong></p>
            </div>
        </div>
    <?php endif; ?>

    
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Jadwal Mengajar</h6>
        </div>
        <div class="card-body">
            
            
            <?php if($jadwal->isEmpty()): ?>
                <div class="alert alert-info text-center">
                    Belum ada jadwal mengajar yang tersedia untuk Anda saat ini.
                </div>
            <?php else: ?>
                
                <?php $__currentLoopData = $jadwal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hari => $jadwalPerHari): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <h5 class="h5 font-weight-bold text-gray-700 mb-3 mt-4"><?php echo e(ucfirst($hari)); ?></h5> 
                    <div class="table-responsive mb-5">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Kelas</th>
                                    <th>Jam Mulai</th>
                                    <th>Jam Selesai</th>
                                    <th>Mata Pelajaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $jadwalPerHari; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                                    <tr>
                                        <td><?php echo e($item->kelas->nama_kelas ?? '-'); ?></td>
                                        <td><?php echo e(\Carbon\Carbon::parse($item->jam_mulai)->format('H:i')); ?></td>
                                        <td><?php echo e(\Carbon\Carbon::parse($item->jam_selesai)->format('H:i')); ?></td>
                                        <td><?php echo e($item->mataPelajaran->nama_mapel ?? '-'); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>
    </div>

    
    <a href="<?php echo e(route('ustadz.dashboard')); ?>" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/ustadz/jadwal/index.blade.php ENDPATH**/ ?>