

<div id="sidebar-wrapper">
    <div class="sidebar-heading">Pesantren App</div>
    <div class="list-group list-group-flush">
        
        <a href="<?php echo e(route('dashboard')); ?>" class="list-group-item list-group-item-action py-2 ripple">
            <i class="fas fa-tachometer-alt me-3"></i><span>Dashboard</span>
        </a>

        
        <?php if(Auth::check() && Auth::user()->hasRole('Admin')): ?>
            <a href="<?php echo e(route('admin.santri.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-users me-3"></i><span> Santri</span>
            </a>
            <a href="<?php echo e(route('admin.ustadz.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-chalkboard-teacher me-3"></i><span> Ustadz</span>
            </a>
            <a href="<?php echo e(route('admin.walis.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-user-friends me-3"></i><span> Wali Santri</span>
            </a>
            <a href="<?php echo e(route('admin.users.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-user-cog me-3"></i><span> Pengguna</span>
            </a>
            <a href="<?php echo e(route('admin.kelas.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-chalkboard me-3"></i><span> Kelas</span>
            </a>
            <a href="<?php echo e(route('admin.mapel.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-book-open me-3"></i><span> Kitab</span>
            </a>
            <a href="<?php echo e(route('admin.jadwal-pelajaran.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-calendar-alt me-3"></i><span>Jadwal</span>
            </a>
            <a href="<?php echo e(route('admin.asrama.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-building me-3"></i><span>Asrama</span>
            </a>
            <a href="<?php echo e(route('admin.pembayaran.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-dollar-sign me-3"></i><span>Pembayaran</span>
            </a>
            <a href="<?php echo e(route('admin.perizinan.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-file-alt me-3"></i><span>Perizinan</span>
            </a>
            <a href="<?php echo e(route('admin.kategori-konten.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-tags me-3"></i><span>Kategori Konten</span>
            </a>
            <a href="<?php echo e(route('admin.kehadiran.index')); ?>" class="list-group-item list-group-item-action py-2 ripple"> 
                <i class="fas fa-user-check me-3"></i><span>Kehadiran</span>
            </a>
            <a href="<?php echo e(route('admin.nilai.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-graduation-cap me-3"></i><span>Nilai</span>
            </a>
            <a href="<?php echo e(route('admin.konten-informasi.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-info-circle me-3"></i><span>Informasi</span>
            </a>
            <a href="<?php echo e(route('admin.pengaturan.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-cog me-3"></i><span>Pengaturan</span>
            </a>
        <?php endif; ?>

        
        <?php if(Auth::check() && Auth::user()->hasRole('Ustadz')): ?>
            <a href="<?php echo e(route('ustadz.nilai.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-edit me-3"></i><span>Input Nilai</span>
            </a>
            <a href="<?php echo e(route('ustadz.pelanggaran.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-exclamation-circle me-3"></i><span>Catat Pelanggaran</span>
            </a>
            <a href="<?php echo e(route('ustadz.perizinan.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-clipboard-check me-3"></i><span>Kelola Perizinan</span>
            </a>
            <a href="<?php echo e(route('ustadz.kehadiran.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-user-plus me-3"></i><span>Input Kehadiran</span>
            </a>
            <a href="<?php echo e(route('ustadz.jadwal.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-calendar me-3"></i><span>Lihat Jadwal</span>
            </a>
        <?php endif; ?>

        
        <?php if(Auth::check() && Auth::user()->hasRole('Wali Santri')): ?>
            <a href="<?php echo e(route('wali.pembayaran.index')); ?>" class="list-group-item list-group-item-action py-2 ripple"> 
                <i class="fas fa-dollar-sign me-3"></i><span>Cek Pembayaran</span>
            </a>
            <a href="<?php echo e(route('wali.nilai.index')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-chart-line me-3"></i><span>Lihat Nilai Anak</span>
            </a>
            <a href="<?php echo e(route('wali.kehadiran.index')); ?>" class="list-group-item list-group-item-action py-2 ripple"> 
                <i class="fas fa-user-check me-3"></i><span>Cek Kehadiran Anak</span>
            </a>
            <a href="<?php echo e(route('wali.perizinan.index')); ?>" class="list-group-item list-group-item-action py-2 ripple"> 
                <i class="fas fa-file-signature me-3"></i><span>Ajukan Perizinan</span>
            </a>
            <a href="<?php echo e(route('wali.info')); ?>" class="list-group-item list-group-item-action py-2 ripple"> 
                <i class="fas fa-child me-3"></i><span>Informasi Anak</span>
            </a>
        <?php endif; ?>

        
        <?php if(Auth::check() && Auth::user()->hasRole('Santri')): ?>
            <a href="<?php echo e(route('santri.jadwal')); ?>" class="list-group-item list-group-item-action py-2 ripple"> 
                <i class="fas fa-calendar me-3"></i><span>Jadwal Pelajaran</span>
            </a>
            <a href="<?php echo e(route('santri.nilai')); ?>" class="list-group-item list-group-item-action py-2 ripple"> 
                <i class="fas fa-clipboard-list me-3"></i><span>Nilai</span>
            </a>
            <a href="<?php echo e(route('santri.kehadiran')); ?>" class="list-group-item list-group-item-action py-2 ripple"> 
                <i class="fas fa-user-clock me-3"></i><span>Kehadiran</span>
            </a>
            <a href="<?php echo e(route('santri.pelanggaran')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-exclamation-triangle me-3"></i><span>Catatan Pelanggaran</span>
            </a>
            <a href="<?php echo e(route('santri.perizinan')); ?>" class="list-group-item list-group-item-action py-2 ripple">
                <i class="fas fa-file-alt me-3"></i><span>Pengajuan Perizinan</span>
            </a>
        <?php endif; ?>

        <hr class="sidebar-divider my-2">

        
        <a href="#" class="list-group-item list-group-item-action py-2 ripple"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt me-3"></i><span>Logout</span>
        </a>
        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
            <?php echo csrf_field(); ?>
        </form>
    </div>
</div>
<?php /**PATH C:\laragon\www\pesantren-app\resources\views/partials/sidebar.blade.php ENDPATH**/ ?>