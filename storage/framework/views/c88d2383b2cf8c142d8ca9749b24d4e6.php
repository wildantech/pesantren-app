<div id="sidebar-wrapper" class="fixed top-0 left-0 w-64 h-screen bg-teal-700 text-white shadow-lg z-50 overflow-y-auto">
    <div class="px-6 py-4 text-center text-lg font-bold uppercase border-b border-teal-600">
        Pesantren App
    </div>

    <nav class="py-2 text-sm space-y-1">
        
        <a href="<?php echo e(route('dashboard')); ?>" class="block px-6 py-2 hover:bg-teal-800 transition">
            <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
        </a>

        
        <?php if(Auth::check() && Auth::user()->hasRole('Admin')): ?>
            <?php $__currentLoopData = [
                ['route' => 'admin.santri.index', 'icon' => 'fa-users', 'label' => 'Santri'],
                ['route' => 'admin.ustadz.index', 'icon' => 'fa-chalkboard-teacher', 'label' => 'Ustadz'],
                ['route' => 'admin.walis.index', 'icon' => 'fa-user-friends', 'label' => 'Wali Santri'],
                ['route' => 'admin.users.index', 'icon' => 'fa-user-cog', 'label' => 'Pengguna'],
                ['route' => 'admin.kelas.index', 'icon' => 'fa-chalkboard', 'label' => 'Kelas'],
                ['route' => 'admin.mapel.index', 'icon' => 'fa-book-open', 'label' => 'Kitab'],
                ['route' => 'admin.jadwal-pelajaran.index', 'icon' => 'fa-calendar-alt', 'label' => 'Jadwal'],
                ['route' => 'admin.asrama.index', 'icon' => 'fa-building', 'label' => 'Asrama'],
                ['route' => 'admin.pembayaran.index', 'icon' => 'fa-dollar-sign', 'label' => 'Pembayaran'],
                ['route' => 'admin.perizinan.index', 'icon' => 'fa-file-alt', 'label' => 'Perizinan'],
                ['route' => 'admin.kategori-konten.index', 'icon' => 'fa-tags', 'label' => 'Kategori Konten'],
                ['route' => 'admin.kehadiran.index', 'icon' => 'fa-user-check', 'label' => 'Kehadiran'],
                ['route' => 'admin.nilai.index', 'icon' => 'fa-graduation-cap', 'label' => 'Nilai'],
                ['route' => 'admin.konten-informasi.index', 'icon' => 'fa-info-circle', 'label' => 'Informasi'],
                ['route' => 'admin.kepengurusan.index', 'icon' => 'fa-cog', 'label' => 'Kepengurusan'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route($item['route'])); ?>" class="block px-6 py-2 hover:bg-teal-800 transition">
                    <i class="fas <?php echo e($item['icon']); ?> mr-2"></i> <?php echo e($item['label']); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>

        
        <?php if(Auth::check() && Auth::user()->hasRole('Ustadz')): ?>
            <?php $__currentLoopData = [
                ['route' => 'ustadz.nilai.index', 'icon' => 'fa-edit', 'label' => 'Input Nilai'],
                ['route' => 'ustadz.pelanggaran.index', 'icon' => 'fa-exclamation-circle', 'label' => 'Catat Pelanggaran'],
                ['route' => 'ustadz.perizinan.index', 'icon' => 'fa-clipboard-check', 'label' => 'Kelola Perizinan'],
                ['route' => 'ustadz.kehadiran.index', 'icon' => 'fa-user-plus', 'label' => 'Input Kehadiran'],
                ['route' => 'ustadz.jadwal.index', 'icon' => 'fa-calendar', 'label' => 'Lihat Jadwal'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route($item['route'])); ?>" class="block px-6 py-2 hover:bg-teal-800 transition">
                    <i class="fas <?php echo e($item['icon']); ?> mr-2"></i> <?php echo e($item['label']); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>

        
       <?php if(Auth::check() && Auth::user()->hasRole('Wali Santri')): ?>
    <?php $__currentLoopData = [
        ['route' => 'wali.pembayaran.index', 'icon' => 'fa-dollar-sign', 'label' => 'Cek Pembayaran'],
        ['route' => 'wali.nilai.index', 'icon' => 'fa-chart-line', 'label' => 'Lihat Nilai Anak'],
        ['route' => 'wali.kehadiran.index', 'icon' => 'fa-user-check', 'label' => 'Cek Kehadiran Anak'],
        ['route' => 'wali.perizinan.index', 'icon' => 'fa-file-signature', 'label' => 'Ajukan Perizinan'],
        ['route' => 'wali.info', 'icon' => 'fa-child', 'label' => 'Informasi Anak'],
        ['route' => 'wali.pelanggaran.index', 'icon' => 'fa-exclamation-triangle', 'label' => 'Lihat Pelanggaran Anak'], // ⬅️ Tambahan baru
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route($item['route'])); ?>" class="block px-6 py-2 hover:bg-teal-800 transition">
            <i class="fas <?php echo e($item['icon']); ?> mr-2"></i> <?php echo e($item['label']); ?>

        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
        
        <?php if(Auth::check() && Auth::user()->hasRole('Santri')): ?>
            <?php $__currentLoopData = [
                ['route' => 'santri.jadwal', 'icon' => 'fa-calendar', 'label' => 'Jadwal Pelajaran'],
                ['route' => 'santri.nilai', 'icon' => 'fa-clipboard-list', 'label' => 'Nilai'],
                ['route' => 'santri.kehadiran', 'icon' => 'fa-user-clock', 'label' => 'Kehadiran'],
                ['route' => 'santri.pelanggaran', 'icon' => 'fa-exclamation-triangle', 'label' => 'Catatan Pelanggaran'],
                ['route' => 'santri.perizinan', 'icon' => 'fa-file-alt', 'label' => 'Pengajuan Perizinan'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route($item['route'])); ?>" class="block px-6 py-2 hover:bg-teal-800 transition">
                    <i class="fas <?php echo e($item['icon']); ?> mr-2"></i> <?php echo e($item['label']); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>

        <hr class="border-t border-teal-600 my-4">

        
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="block px-6 py-2 hover:bg-red-700 transition">
            <i class="fas fa-sign-out-alt mr-2"></i> Logout
        </a>
        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="hidden">
            <?php echo csrf_field(); ?>
        </form>
    </nav>
</div><?php /**PATH C:\laragon\www\pesantren-app\resources\views/partials/sidebar-tailwind.blade.php ENDPATH**/ ?>