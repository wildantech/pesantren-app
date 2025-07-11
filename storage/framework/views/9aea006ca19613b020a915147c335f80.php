

<?php $__env->startSection('title', 'Input Hafalan Santri'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8 md:p-8"> 
    <div class="bg-white p-6 rounded-lg shadow-xl w-full"> 
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Input Hafalan Santri Kelas <?php echo e($kelas->nama_kelas); ?></h1>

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

        <div class="overflow-x-auto rounded-lg shadow-md">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-200">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Nama Santri</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Kelas</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Status Hafalan Kitab</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php $__empty_1 = true; $__currentLoopData = $santriInClass; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $santri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo e($santri->nama_lengkap); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo e($santri->kelas->nama_kelas ?? '-'); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <?php $__empty_2 = true; $__currentLoopData = $santri->hafalanSantri; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hafalan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                    <div>
                                        <strong><?php echo e($hafalan->jenisHafalanMaster->nama_mapel ?? 'Kitab Tidak Ditemukan'); ?>:</strong>
                                        <?php echo e($hafalan->progress_point); ?> <?php echo e($hafalan->jenisHafalanMaster->unit_type ?? 'Bait'); ?>

                                        (<?php echo e(number_format($hafalan->progress_percentage, 2)); ?>%)
                                        <span class="text-gray-400 text-xs">(Setor: <?php echo e(\Carbon\Carbon::parse($hafalan->tanggal_setoran)->format('d M Y')); ?>)</span>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                    Belum ada progress hafalan kitab.
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="<?php echo e(route('ustadz.hafalan_santri.edit_progress', $santri->id)); ?>" class="text-indigo-600 hover:text-indigo-900 transition duration-150 ease-in-out">Input/Edit Hafalan Kitab</a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">Tidak ada santri di kelas ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/ustadz/hafalan/santri/index.blade.php ENDPATH**/ ?>