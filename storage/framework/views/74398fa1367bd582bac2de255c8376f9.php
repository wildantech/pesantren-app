
<?php $__env->startSection('title', 'Nilai Anak'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Lihat Nilai Anak</h1>

    <div class="bg-white shadow-md rounded-lg p-6">
        <?php if($nilai->count()): ?>
            <div class="overflow-x-auto rounded-lg shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Mata Pelajaran</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Hafalan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Pembacaan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Pemahaman</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Catatan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Semester</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Tahun Ajaran</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <?php $__currentLoopData = $nilai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800"><?php echo e($item->mataPelajaran->nama_mapel ?? '-'); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <?php if($item->nilai_hafalan !== null && $item->nilai_hafalan !== ''): ?>
                                    <?php
                                        $classType = '';
                                        if ((float)$item->nilai_hafalan >= 85) {
                                            $classType = 'bg-green-100 text-green-800';
                                        } elseif ((float)$item->nilai_hafalan >= 70) {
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
                                        $classType = '';
                                        if ((float)$item->nilai_pembacaan >= 85) {
                                            $classType = 'bg-green-100 text-green-800';
                                        } elseif ((float)$item->nilai_pembacaan >= 70) {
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
                                        $classType = '';
                                        if ((float)$item->nilai_pemahaman >= 85) {
                                            $classType = 'bg-green-100 text-green-800';
                                        } elseif ((float)$item->nilai_pemahaman >= 70) {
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
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e($item->semester); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e($item->tahun_ajaran); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e(\Carbon\Carbon::parse($item->created_at)->format('d-m-Y')); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
                <strong class="font-bold">Informasi!</strong>
                <span class="block sm:inline">Belum ada data nilai tersedia.</span>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/wali/nilai/index.blade.php ENDPATH**/ ?>