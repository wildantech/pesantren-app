 

<?php $__env->startSection('title', 'Dashboard Santri'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-3">Selamat Datang, <?php echo e($santri->nama_lengkap ?? 'Santri'); ?>!</h1>
        <p class="text-lg text-gray-700">Ini adalah halaman dashboard Anda. Anda dapat melihat informasi penting dan mengakses fitur-fitur.</p>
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
        <div class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center border-l-4 border-indigo-500">
            <i class="fas fa-school text-indigo-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Kelas Anda</h5>
            <p class="text-gray-600 text-lg"><?php echo e($santri->kelas->nama_kelas ?? 'N/A'); ?></p>
        </div>
        <div class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center border-l-4 border-yellow-500">
            <i class="fas fa-bed text-yellow-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Asrama Anda</h5>
            <p class="text-gray-600 text-lg"><?php echo e($santri->asrama->nama_asrama ?? 'N/A'); ?></p>
        </div>
        <div class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center border-l-4 border-green-500">
            <i class="fas fa-book-open text-green-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Total Progres Hafalan</h5>
            <p class="text-gray-600 text-lg"><?php echo e($progressHafalan ?? '0'); ?> Poin</p>
        </div>
    </div>

    
    <div class="mb-8 bg-white shadow-md rounded-lg p-6">
        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Jadwal Pelajaran Hari Ini</h3>
        <?php if($jadwalPelajaranHariIni->isEmpty()): ?>
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Informasi!</strong>
                <span class="block sm:inline">Tidak ada jadwal pelajaran untuk hari ini.</span>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto rounded-lg shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Jam</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Mata Pelajaran</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Pengajar</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <?php $__currentLoopData = $jadwalPelajaranHariIni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jadwal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800"><?php echo e(\Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i')); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e($jadwal->mataPelajaran->nama_mapel ?? '-'); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e($jadwal->ustadz->nama_lengkap ?? '-'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    
    <div class="mb-8 bg-white shadow-md rounded-lg p-6">
        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Tugas Hari Ini</h3>
        <?php if($jadwalPengurusHariIni->isEmpty()): ?>
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Informasi!</strong>
                <span class="block sm:inline">Tidak ada jadwal pengurus untuk hari ini.</span>
            </div>
        <?php else: ?>
            <?php $__currentLoopData = ['takmir', 'kebersihan', 'dapur', 'keamanan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jabatan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($jadwalPengurusHariIni->has($jabatan)): ?>
                    <div class="mb-6 border-b pb-4 last:border-b-0 last:pb-0">
                        <h4 class="text-xl font-semibold text-gray-700 mb-3 capitalize"><?php echo e($jabatan); ?></h4>
                        <div class="overflow-x-auto rounded-lg shadow-sm">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Waktu</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Jenis Jadwal</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Deskripsi</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Lokasi</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Ditugaskan Kepada</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    <?php $__currentLoopData = $jadwalPengurusHariIni[$jabatan]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jadwal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800"><?php echo e(\Carbon\Carbon::parse($jadwal->waktu)->format('H:i')); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e($jadwal->jenis_jadwal); ?></td>
                                            <td class="px-6 py-4 text-sm text-gray-600"><?php echo e($jadwal->deskripsi ?? '-'); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e($jadwal->lokasi ?? '-'); ?></td>
                                            <td class="px-6 py-4 text-sm text-gray-600">
                                                <?php if($jadwal->santriAnggota->isNotEmpty()): ?>
                                                    <?php $__currentLoopData = $jadwal->santriAnggota; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $santriAnggota): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php echo e($santriAnggota->nama_lengkap); ?> (Santri)<br>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                <?php endif; ?>
                                                <?php if($jadwal->ustadzAnggota->isNotEmpty()): ?>
                                                    <?php $__currentLoopData = $jadwal->ustadzAnggota; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ustadzAnggota): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php echo e($ustadzAnggota->nama_lengkap); ?> (Ustadz)<br>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                <?php endif; ?>
                                                <?php if($jadwal->santriAnggota->isEmpty() && $jadwal->ustadzAnggota->isEmpty()): ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        
        <a href="<?php echo e(route('santri.jadwal')); ?>" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-blue-500 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-calendar-alt text-blue-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Jadwal Pelajaran</h5>
            <p class="text-gray-600 mb-4 flex-grow">Lihat jadwal pelajaran Anda.</p>
            <span class="mt-auto px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg">
                Lihat Jadwal
            </span>
        </a>

        
        <a href="<?php echo e(route('santri.nilai')); ?>" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-purple-500 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-award text-purple-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Nilai Saya</h5>
            <p class="text-gray-600 mb-4 flex-grow">Periksa nilai-nilai mata pelajaran Anda.</p>
            <span class="mt-auto px-4 py-2 bg-purple-600 text-white font-semibold rounded-lg">
                Lihat Nilai
            </span>
        </a>

        
        <a href="<?php echo e(route('santri.kehadiran')); ?>" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-green-500 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-user-check text-green-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Kehadiran Saya</h5>
            <p class="text-gray-600 mb-4 flex-grow">Lihat riwayat kehadiran Anda.</p>
            <span class="mt-auto px-4 py-2 bg-green-600 text-white font-semibold rounded-lg">
                Lihat Kehadiran
            </span>
        </a>

        
        <a href="<?php echo e(route('santri.pelanggaran')); ?>" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-red-500 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-exclamation-triangle text-red-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Pelanggaran</h5>
            <p class="text-gray-600 mb-4 flex-grow">Lihat catatan pelanggaran Anda.</p>
            <span class="mt-auto px-4 py-2 bg-red-600 text-white font-semibold rounded-lg">
                Lihat Pelanggaran
            </span>
        </a>

        
        <a href="<?php echo e(route('santri.perizinan')); ?>" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-orange-500 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-paper-plane text-orange-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Ajukan Izin</h5>
            <p class="text-gray-600 mb-4 flex-grow">Ajukan permohonan izin tidak masuk.</p>
            <span class="mt-auto px-4 py-2 bg-orange-600 text-white font-semibold rounded-lg">
                Ajukan Izin
            </span>
        </a>

        
        <a href="<?php echo e(route('santri.hafalan.progress.index')); ?>" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-teal-500 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-quran text-teal-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Progres Hafalan</h5>
            <p class="text-gray-600 mb-4 flex-grow">Lihat progres hafalan Al-Qur'an Anda.</p>
            <span class="mt-auto px-4 py-2 bg-teal-600 text-white font-semibold rounded-lg">
                Lihat Progres
            </span>
        </a>

        
        <?php if($isPengurusAktif): ?>
        <a href="<?php echo e(route('santri.pengurus.jadwal.index')); ?>" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-purple-600 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-user-tie text-purple-600 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Dashboard Pengurus</h5>
            <p class="text-gray-600 mb-4 flex-grow">Akses fitur khusus Anda sebagai pengurus pondok.</p>
            <span class="mt-auto px-4 py-2 bg-purple-700 text-white font-semibold rounded-lg">
                Buka Dashboard Pengurus
            </span>
        </a>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/dashboard/santri.blade.php ENDPATH**/ ?>