 

<?php $__env->startSection('title', 'Informasi Data Anak'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Informasi Data Anak Saya</h1>

    
    <?php if(session('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline"><?php echo e(session('error')); ?></span>
        </div>
    <?php endif; ?>

    
    
    <?php if(isset($santri) && $santri->count() > 0): ?>
        <?php $__currentLoopData = $santri; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
        <div class="bg-white shadow-md rounded-lg mb-6">
            <div class="bg-gray-100 py-3 px-4 rounded-t-lg border-b border-gray-200">
                <h6 class="font-bold text-indigo-700">
                    Profil Santri: <?php echo e($s->nama_lengkap); ?>

                </h6>
            </div>
            <div class="p-6">
                <div class="flex flex-col md:flex-row items-center md:items-start">
                    <div class="w-full md:w-1/3 text-center mb-4 md:mb-0 md:pr-4">
                        <img src="<?php echo e($s->foto_profil ? asset('storage/' . $s->foto_profil) : 'https://placehold.co/150x150/cccccc/333333?text=No+Photo'); ?>"
                            class="w-40 h-40 object-cover rounded-full shadow-md mb-4 border-4 border-indigo-200 mx-auto" alt="Foto Profil">
                        <h5 class="mt-3 text-xl font-semibold text-gray-800"><?php echo e($s->nama_lengkap); ?></h5>
                        <p class="text-gray-600 mb-0"><?php echo e($s->nisn); ?></p>
                    </div>
                    <div class="w-full md:w-2/3">
                        <ul class="space-y-2 text-gray-700">
                            <li class="flex justify-between items-center py-2 border-b border-gray-200">
                                <strong class="font-semibold text-gray-800">Nama Panggilan:</strong> <span><?php echo e($s->nama_panggilan ?? '-'); ?></span>
                            </li>
                            <li class="flex justify-between items-center py-2 border-b border-gray-200">
                                <strong class="font-semibold text-gray-800">Tempat, Tanggal Lahir:</strong>
                                <span>
                                    <?php echo e($s->tempat_lahir ?? '-'); ?>,
                                    <?php echo e($s->tanggal_lahir ? \Carbon\Carbon::parse($s->tanggal_lahir)->translatedFormat('d F Y') : '-'); ?>

                                </span>
                            </li>
                            <li class="flex justify-between items-center py-2 border-b border-gray-200">
                                <strong class="font-semibold text-gray-800">Jenis Kelamin:</strong> <span><?php echo e($s->jenis_kelamin ?? '-'); ?></span>
                            </li>
                            <li class="flex justify-between items-center py-2 border-b border-gray-200">
                                <strong class="font-semibold text-gray-800">Agama:</strong> <span><?php echo e($s->agama ?? '-'); ?></span>
                            </li>
                            <li class="flex justify-between items-center py-2 border-b border-gray-200">
                                <strong class="font-semibold text-gray-800">Alamat:</strong> <span><?php echo e($s->alamat ?? '-'); ?></span>
                            </li>
                            <li class="flex justify-between items-center py-2 border-b border-gray-200">
                                <strong class="font-semibold text-gray-800">No. HP Santri:</strong> <span><?php echo e($s->no_hp_santri ?? '-'); ?></span>
                            </li>
                            <li class="flex justify-between items-center py-2 border-b border-gray-200">
                                <strong class="font-semibold text-gray-800">Angkatan Masuk:</strong> <span><?php echo e($s->angkatan_masuk ?? '-'); ?></span>
                            </li>
                            <li class="flex justify-between items-center py-2 border-b border-gray-200">
                                <strong class="font-semibold text-gray-800">Status Aktif:</strong> <span><?php echo e($s->status_aktif ?? '-'); ?></span>
                            </li>
                            
                            <li class="flex justify-between items-center py-2 border-b border-gray-200">
                                <strong class="font-semibold text-gray-800">Kelas:</strong> <span><?php echo e($s->kelas?->nama_kelas ?? '-'); ?></span>
                            </li>
                            <li class="flex justify-between items-center py-2 border-b border-gray-200">
                                <strong class="font-semibold text-gray-800">Asrama:</strong> <span><?php echo e($s->asrama?->nama_asrama ?? '-'); ?></span>
                            </li>
                            <li class="flex justify-between items-center py-2 last:border-b-0">
                                <strong class="font-semibold text-gray-800">Email Login:</strong> <span><?php echo e($s->user?->email ?? '-'); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php else: ?>
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative text-center" role="alert">
            <strong class="font-bold">Perhatian!</strong>
            <span class="block sm:inline">Data anak santri tidak ditemukan untuk akun Anda.</span>
        </div>
    <?php endif; ?>

    
    <div class="flex justify-center md:justify-start mt-6">
        <a href="<?php echo e(route('dashboard')); ?>" class="px-5 py-2 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500 transition duration-300 ease-in-out transform hover:scale-105">
            Kembali ke Dashboard
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/wali/santri/info.blade.php ENDPATH**/ ?>