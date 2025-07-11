 

<?php $__env->startSection('title', 'Nilai Akademik Santri'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Nilai Akademik Saya</h1>

    <?php if(session('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline"><?php echo e(session('error')); ?></span>
        </div>
    <?php endif; ?>

    <?php if(!$santri): ?>
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative text-center mb-4" role="alert">
            <strong class="font-bold">Perhatian!</strong>
            <span class="block sm:inline">Data santri tidak ditemukan untuk akun ini.</span>
        </div>
    <?php elseif($nilais->isEmpty()): ?>
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center mb-4" role="alert">
            <strong class="font-bold">Informasi!</strong>
            <span class="block sm:inline">Belum ada nilai tersedia untuk Anda.</span>
        </div>
    <?php else: ?>
        <div class="bg-white shadow-md rounded-lg mb-6">
            <div class="bg-gray-200 py-3 px-4 rounded-t-lg">
                <h6 class="font-bold text-indigo-700">Rincian Nilai</h6>
            </div>
            <div class="p-4">
                <div class="overflow-x-auto rounded-lg shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">#</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Mata Pelajaran</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Semester</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Tahun Ajaran</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Hafalan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Pembacaan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Pemahaman</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Catatan Ustadz</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            <?php $__currentLoopData = $nilais; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800"><?php echo e($loop->iteration); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e($item->mataPelajaran->nama_mapel ?? '-'); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e($item->semester ?? '-'); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e($item->tahun_ajaran ?? '-'); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        
                                        <?php if($item->nilai_hafalan !== null && $item->nilai_hafalan !== ''): ?>
                                            <?php
                                                $displayValue = (float)$item->nilai_hafalan;
                                                $classType = '';
                                                if ($displayValue >= 85) {
                                                    $classType = 'bg-green-100 text-green-800';
                                                } elseif ($displayValue >= 70) {
                                                    $classType = 'bg-yellow-100 text-yellow-800';
                                                } else {
                                                    $classType = 'bg-red-100 text-red-800';
                                                }
                                            ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($classType); ?>">
                                                <?php echo e($item->nilai_hafalan); ?>

                                            </span>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        
                                        <?php if($item->nilai_pembacaan !== null && $item->nilai_pembacaan !== ''): ?>
                                            <?php
                                                $displayValue = (float)$item->nilai_pembacaan;
                                                $classType = '';
                                                if ($displayValue >= 85) {
                                                    $classType = 'bg-green-100 text-green-800';
                                                } elseif ($displayValue >= 70) {
                                                    $classType = 'bg-yellow-100 text-yellow-800';
                                                } else {
                                                    $classType = 'bg-red-100 text-red-800';
                                                }
                                            ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($classType); ?>">
                                                <?php echo e($item->nilai_pembacaan); ?>

                                            </span>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        
                                        <?php if($item->nilai_pemahaman !== null && $item->nilai_pemahaman !== ''): ?>
                                            <?php
                                                $displayValue = (float)$item->nilai_pemahaman;
                                                $classType = '';
                                                if ($displayValue >= 85) {
                                                    $classType = 'bg-green-100 text-green-800';
                                                } elseif ($displayValue >= 70) {
                                                    $classType = 'bg-yellow-100 text-yellow-800';
                                                } else {
                                                    $classType = 'bg-red-100 text-red-800';
                                                }
                                            ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($classType); ?>">
                                                <?php echo e($item->nilai_pemahaman); ?>

                                            </span>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600"><?php echo e($item->catatan_ustadz ?? '-'); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="flex justify-center md:justify-start mt-6">
        <a href="<?php echo e(route('santri.dashboard')); ?>" class="px-5 py-2 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500 transition duration-300 ease-in-out transform hover:scale-105">Kembali ke Dashboard</a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/santri/nilai.blade.php ENDPATH**/ ?>