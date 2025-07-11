

<?php $__env->startSection('title', 'Kehadiran Anak'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Riwayat Kehadiran Anak</h1>

    <div class="bg-white shadow-md rounded-lg p-6">
        <?php if($kehadiran->count()): ?>
            <div class="overflow-x-auto rounded-lg shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Nama Santri</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Tanggal</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Mata Pelajaran</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <?php $__currentLoopData = $kehadiran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800"><?php echo e($item->santri->nama_lengkap ?? '-'); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e(\Carbon\Carbon::parse($item->tanggal)->format('d-m-Y')); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e($item->jadwalPelajaran->mataPelajaran->nama_mapel ?? '-'); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <?php
                                        $statusText = '';
                                        $statusClass = '';
                                        switch($item->status_kehadiran) {
                                            case 'H':
                                                $statusText = 'Hadir';
                                                $statusClass = 'bg-green-100 text-green-800';
                                                break;
                                            case 'I':
                                                $statusText = 'Izin';
                                                $statusClass = 'bg-yellow-100 text-yellow-800';
                                                break;
                                            case 'S':
                                                $statusText = 'Sakit';
                                                $statusClass = 'bg-orange-100 text-orange-800';
                                                break;
                                            case 'A':
                                                $statusText = 'Alpha';
                                                $statusClass = 'bg-red-100 text-red-800';
                                                break;
                                            case 'T':
                                                $statusText = 'Telat';
                                                $statusClass = 'bg-purple-100 text-purple-800';
                                                break;
                                            default:
                                                $statusText = $item->status_kehadiran;
                                                $statusClass = 'bg-gray-100 text-gray-800';
                                                break;
                                        }
                                    ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo e($statusClass); ?>">
                                        <?php echo e($statusText); ?>

                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
                <strong class="font-bold">Informasi!</strong>
                <span class="block sm:inline">Belum ada data kehadiran yang tersedia.</span>
            </div>
        <?php endif; ?>
    </div>

    <div class="flex justify-center md:justify-start mt-6">
        <a href="<?php echo e(route('dashboard')); ?>" class="px-5 py-2 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500 transition duration-300 ease-in-out transform hover:scale-105">Kembali ke Dashboard</a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/wali/kehadiran/index.blade.php ENDPATH**/ ?>