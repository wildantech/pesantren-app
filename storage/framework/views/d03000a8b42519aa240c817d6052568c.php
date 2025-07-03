

<?php $__env->startSection('title', 'Informasi Data Anak'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Informasi Data Anak Saya</h1>

    
    <?php if(session('error')): ?>
        <div class="alert alert-danger">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    
    
    <?php if(isset($santri) && $santri->count() > 0): ?>
        <?php $__currentLoopData = $santri; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
        <div class="card shadow mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    Profil Santri: <?php echo e($s->nama_lengkap); ?>

                </h6>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-4 text-center mb-3">
                        <img src="<?php echo e($s->foto_profil ? asset($s->foto_profil) : 'https://placehold.co/150x150/cccccc/333333?text=No+Photo'); ?>"
                            class="rounded-circle shadow-sm img-fluid" alt="Foto Profil"
                            style="width: 150px; height: 150px; object-fit: cover;">
                        <h5 class="mt-3 font-weight-bold text-dark"><?php echo e($s->nama_lengkap); ?></h5>
                        <p class="text-muted mb-0"><?php echo e($s->nisn); ?></p>
                    </div>
                    <div class="col-md-8">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Nama Panggilan:</strong> <?php echo e($s->nama_panggilan ?? '-'); ?></li>
                            <li class="list-group-item"><strong>Tempat, Tanggal Lahir:</strong>
                                <?php echo e($s->tempat_lahir ?? '-'); ?>,
                                <?php echo e($s->tanggal_lahir ? \Carbon\Carbon::parse($s->tanggal_lahir)->translatedFormat('d F Y') : '-'); ?>

                            </li>
                            <li class="list-group-item"><strong>Jenis Kelamin:</strong> <?php echo e($s->jenis_kelamin ?? '-'); ?></li>
                            <li class="list-group-item"><strong>Agama:</strong> <?php echo e($s->agama ?? '-'); ?></li>
                            <li class="list-group-item"><strong>Alamat:</strong> <?php echo e($s->alamat ?? '-'); ?></li>
                            <li class="list-group-item"><strong>No. HP Santri:</strong> <?php echo e($s->no_hp_santri ?? '-'); ?></li>
                            <li class="list-group-item"><strong>Angkatan Masuk:</strong> <?php echo e($s->angkatan_masuk ?? '-'); ?></li>
                            <li class="list-group-item"><strong>Status Aktif:</strong> <?php echo e($s->status_aktif ?? '-'); ?></li>
                            
                            <li class="list-group-item"><strong>Kelas:</strong> <?php echo e($s->kelas?->nama_kelas ?? '-'); ?></li>
                            <li class="list-group-item"><strong>Asrama:</strong> <?php echo e($s->asrama?->nama_asrama ?? '-'); ?></li>
                            <li class="list-group-item"><strong>Email Login:</strong> <?php echo e($s->user?->email ?? '-'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            Data anak santri tidak ditemukan untuk akun Anda.
        </div>
    <?php endif; ?>

    
    <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-secondary mt-3">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
    </a>
</div>


<style>
    .list-group-item {
        color: #000 !important; /* Memaksa warna teks menjadi hitam */
    }
    .list-group-item strong {
        color: #000 !important; /* Memaksa warna teks untuk strong tag juga menjadi hitam */
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/wali/santri/info.blade.php ENDPATH**/ ?>