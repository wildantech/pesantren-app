

<?php $__env->startSection('title', 'Dashboard Pengurus'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-3">Selamat Datang, Pengurus <?php echo e(ucfirst($pengurusAktif->jabatan)); ?> <?php echo e(ucfirst($pengurusAktif->divisi)); ?>!</h1>
        <p class="text-lg text-gray-700">Anda saat ini menjabat sebagai **<?php echo e(ucfirst($pengurusAktif->jabatan)); ?>** di divisi **<?php echo e(ucfirst($pengurusAktif->divisi)); ?>**.</p>
        <p class="text-gray-600 text-sm">Masa Jabatan: <?php echo e($pengurusAktif->masa_jabatan_mulai ? \Carbon\Carbon::parse($pengurusAktif->masa_jabatan_mulai)->format('d M Y') : '-'); ?> - <?php echo e($pengurusAktif->masa_jabatan_selesai ? \Carbon\Carbon::parse($pengurusAktif->masa_jabatan_selesai)->format('d M Y') : '-'); ?></p>
    </div>

    <?php if(session('success')): ?>
        <div class="mb-6 px-4 py-3 bg-green-100 border border-green-400 text-green-700 rounded relative">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline"><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="mb-6 px-4 py-3 bg-red-100 border border-red-400 text-red-700 rounded relative">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline"><?php echo e(session('error')); ?></span>
        </div>
    <?php endif; ?>
    <?php if(session('info')): ?>
        <div class="mb-6 px-4 py-3 bg-blue-100 border border-blue-400 text-blue-700 rounded relative">
            <strong class="font-bold">Informasi!</strong>
            <span class="block sm:inline"><?php echo e(session('info')); ?></span>
        </div>
    <?php endif; ?>

    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        
        <a href="<?php echo e(route('santri.pengurus.jadwal.create')); ?>" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-blue-500 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-calendar-plus text-blue-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Buat Jadwal Baru</h5>
            <p class="text-gray-600 mb-4 flex-grow">Buat jadwal terkait dengan jabatan kepengurusan Anda.</p>
            <span class="mt-auto px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg">
                Buat Jadwal
            </span>
        </a>

        
        <a href="<?php echo e(route('santri.pengurus.jadwal.index')); ?>" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-green-500 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-list-alt text-green-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Lihat Semua Jadwal Pengurus</h5>
            <p class="text-gray-600 mb-4 flex-grow">Lihat semua jadwal yang telah dibuat oleh pengurus.</p>
            <span class="mt-auto px-4 py-2 bg-green-600 text-white font-semibold rounded-lg">
                Lihat Jadwal
            </span>
        </a>

        
        
        <?php if($pengurusAktif->jabatan === 'bendahara'): ?>
        <a href="#" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-purple-500 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-money-bill-wave text-purple-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Laporan Keuangan</h5>
            <p class="text-gray-600 mb-4 flex-grow">Akses dan kelola laporan keuangan pondok.</p>
            <span class="mt-auto px-4 py-2 bg-purple-600 text-white font-semibold rounded-lg">
                Lihat Laporan
            </span>
        </a>
        <?php endif; ?>
        
    </div>

    
    <div class="mb-8 bg-white shadow-md rounded-lg p-6">
        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Jadwal yang Anda Buat</h3>

        <?php if($mySchedules->isEmpty()): ?>
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
                <strong class="font-bold">Informasi!</strong>
                <span class="block sm:inline">Anda belum membuat jadwal apapun.</span>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto rounded-lg shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Tanggal</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Waktu</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Jenis Jadwal</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Nama Petugas</th> 
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <?php $__currentLoopData = $mySchedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800"><?php echo e(\Carbon\Carbon::parse($schedule->tanggal)->format('d M Y')); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e(\Carbon\Carbon::parse($schedule->waktu)->format('H:i')); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e($schedule->jenis_jadwal); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    
                                    <?php
                                        $petugasNames = [];
                                        foreach ($schedule->santriAnggota as $santri) {
                                            $petugasNames[] = $santri->nama_lengkap;
                                        }
                                        foreach ($schedule->ustadzAnggota as $ustadz) {
                                            $petugasNames[] = $ustadz->nama_lengkap;
                                        }
                                    ?>
                                    <?php echo e(empty($petugasNames) ? '-' : implode(', ', $petugasNames)); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex flex-wrap gap-2">
                                        
                                        <a href="<?php echo e(route('santri.pengurus.jadwal.edit', $schedule->id)); ?>" class="px-3 py-1 bg-yellow-500 text-white rounded text-xs hover:bg-yellow-600 transition">Edit</a>
                                        
                                        
                                        <form action="<?php echo e(route('santri.pengurus.jadwal.destroy', $schedule->id)); ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?');" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700 transition">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-6">
                <?php echo e($mySchedules->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/santri/pengurus/jadwal/index.blade.php ENDPATH**/ ?>