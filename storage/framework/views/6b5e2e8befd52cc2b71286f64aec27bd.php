 

<?php $__env->startSection('title', 'Manajemen Nilai Ustadz'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Manajemen Nilai Saya</h1>

    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline"><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline"><?php echo e(session('error')); ?></span>
        </div>
    <?php endif; ?>

    
    <?php if($ustadz): ?>
        <div class="bg-white shadow-md rounded-lg mb-6">
            <div class="bg-gray-200 py-3 px-4 rounded-t-lg">
                <h6 class="font-bold text-indigo-700">Profil Ustadz</h6>
            </div>
            <div class="p-4">
                <p class="text-gray-800 mb-2">Nama: <strong class="font-semibold"><?php echo e($ustadz->nama_lengkap ?? 'N/A'); ?></strong></p>
                <p class="text-gray-800">Email: <strong class="font-semibold"><?php echo e($ustadz->user->email ?? 'N/A'); ?></strong></p>
            </div>
        </div>
    <?php endif; ?>

    
    <div class="bg-white shadow-md rounded-lg mb-6">
        <div class="bg-gray-200 py-3 px-4 rounded-t-lg flex items-center justify-between">
            <h6 class="font-bold text-indigo-700">Mata Pelajaran yang Saya Ajar</h6>
        </div>
        <div class="p-4">
            <?php if($mataPelajaranDiajar->isEmpty()): ?>
                <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
                    <strong class="font-bold">Informasi!</strong>
                    <span class="block sm:inline">Anda belum terdaftar mengajar mata pelajaran apapun.</span>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto rounded-lg shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Nama Mata Pelajaran</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            <?php $__currentLoopData = $mataPelajaranDiajar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mapel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800"><?php echo e($mapel->nama_mapel); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <a href="<?php echo e(route('ustadz.nilai.input_form', $mapel->id)); ?>" class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded-md hover:bg-blue-700 transition duration-300 ease-in-out transform hover:scale-105">
                                            <i class="fas fa-edit mr-1"></i> Input/Edit Nilai
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="flex justify-center md:justify-start mt-6">
        <a href="<?php echo e(route('ustadz.dashboard')); ?>" class="px-5 py-2 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500 transition duration-300 ease-in-out transform hover:scale-105">Kembali ke Dashboard</a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/ustadz/nilai/index.blade.php ENDPATH**/ ?>