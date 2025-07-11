 

<?php $__env->startSection('title', 'Form Presensi Ustadz'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Form Kehadiran Santri</h1>

    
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

    <form action="<?php echo e(route('ustadz.kehadiran.simpan', ['jadwal_id' => $jadwal->id])); ?>" method="POST">
        <?php echo csrf_field(); ?>

        
        <input type="hidden" name="jadwal_id" value="<?php echo e($jadwal->id); ?>">
        <input type="hidden" name="mata_pelajaran_id" value="<?php echo e($jadwal->mata_pelajaran_id); ?>">
        <input type="hidden" name="kelas_id" value="<?php echo e($jadwal->kelas_id); ?>">
        <input type="hidden" name="jam_ke" value="<?php echo e($jadwal->jam_ke); ?>">
        <input type="hidden" name="tanggal" value="<?php echo e(now()->format('Y-m-d')); ?>">

        
        <div class="mb-6 p-4 rounded-lg border border-gray-300 bg-gray-50 text-gray-800"> 
            <p class="mb-1"><strong>Mata Pelajaran:</strong> <?php echo e($jadwal->mataPelajaran->nama_mapel ?? '-'); ?></p>
            <p class="mb-1"><strong>Kelas:</strong> <?php echo e($jadwal->kelas->nama_kelas ?? '-'); ?></p>
            <p class="mb-1"><strong>Jam:</strong> <?php echo e(\Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i')); ?></p>
            <p class="mb-0"><strong>Tanggal:</strong> <?php echo e(now()->format('d-m-Y')); ?></p>
        </div>

        
        <div class="overflow-x-auto rounded-lg shadow-md mb-6"> 
            <table class="min-w-full divide-y divide-gray-200"> 
                <thead class="bg-gray-100"> 
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Nama Santri</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">H</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">I</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">S</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">A</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">T</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $santris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $santri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50"> 
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo e($santri->nama_lengkap); ?></td>
                            <?php $__currentLoopData = ['H' => 'Hadir', 'I' => 'Izin', 'S' => 'Sakit', 'A' => 'Alpa', 'T' => 'Telat']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-700"> 
                                    <input type="radio" name="presensi[<?php echo e($santri->id); ?>]" value="<?php echo e($key); ?>" required class="form-radio h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500"> 
                                </td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">Tidak ada santri dalam kelas ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <div class="mt-6 flex flex-col sm:flex-row sm:space-x-4 space-y-4 sm:space-y-0"> 
            <button type="submit" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-300 ease-in-out transform hover:scale-105"> 
                <i class="fas fa-save mr-2"></i> Simpan Presensi
            </button>
            <a href="<?php echo e(route('ustadz.dashboard')); ?>" class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-300 ease-in-out transform hover:scale-105"> 
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/ustadz/kehadiran/form.blade.php ENDPATH**/ ?>