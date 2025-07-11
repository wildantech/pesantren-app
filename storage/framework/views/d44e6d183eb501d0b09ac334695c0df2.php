 

<?php
    // Fungsi helper untuk mendapatkan kelas warna Tailwind berdasarkan nama mapel
    function getTailwindColorClass($namaMapel) {
        $colorMap = [
            'primary' => 'indigo',
            'success' => 'green',
            'info'    => 'blue',
            'warning' => 'yellow',
            'danger'  => 'red',
            'secondary' => 'gray',
            'dark'    => 'gray-800', // Or a darker shade
        ];
        $warnaList = array_values($colorMap); // Get only the Tailwind color names
        $index = crc32(strtolower($namaMapel)) % count($warnaList);
        return $warnaList[$index];
    }

    // Fungsi untuk mendapatkan kelas warna status
    function getStatusColorClass($status) {
        switch ($status) {
            case 'Disetujui': return 'bg-green-100 text-green-800';
            case 'Ditolak': return 'bg-red-100 text-red-800';
            case 'Pending': return 'bg-yellow-100 text-yellow-800';
            default: return 'bg-gray-100 text-gray-800';
        }
    }
?>

<?php $__env->startSection('title', 'Pengajuan & Riwayat Perizinan'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Pengajuan dan Riwayat Perizinan Saya</h1>

    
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
    <?php if($errors->any()): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Terjadi kesalahan!</strong>
            <ul class="mt-2 list-disc list-inside">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    
    <div class="bg-white shadow-md rounded-lg mb-6">
        <div class="bg-gray-200 py-3 px-4 rounded-t-lg">
            <h6 class="font-bold text-indigo-700">Ajukan Perizinan Per Mapel</h6>
        </div>
        <div class="p-4">
            <?php if($santri): ?>
                <form method="GET" action="<?php echo e(route('santri.perizinan')); ?>" class="mb-6">
                    <div class="flex flex-col md:flex-row md:space-x-4 space-y-4 md:space-y-0 items-end">
                        <div class="w-full md:w-1/3">
                            <label for="tanggal_mulai_izin" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai_izin" id="tanggal_mulai_izin" class="shadow appearance-none border rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 <?php $__errorArgs = ['tanggal_mulai_izin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(request('tanggal_mulai_izin')); ?>" required>
                            <?php $__errorArgs = ['tanggal_mulai_izin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs italic mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="w-full md:w-1/3">
                            <label for="tanggal_selesai_izin" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai_izin" id="tanggal_selesai_izin" class="shadow appearance-none border rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 <?php $__errorArgs = ['tanggal_selesai_izin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(request('tanggal_selesai_izin')); ?>" required>
                            <?php $__errorArgs = ['tanggal_selesai_izin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs italic mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="w-full md:w-1/3">
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:shadow-outline transition duration-150 ease-in-out">Tampilkan Jadwal</button>
                        </div>
                    </div>
                </form>

                <?php if($jadwalDalamRentang->isNotEmpty()): ?>
                <form method="POST" action="<?php echo e(route('santri.perizinan.storeMapel')); ?>"> 
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="tanggal_mulai_izin" value="<?php echo e(request('tanggal_mulai_izin')); ?>">
                    <input type="hidden" name="tanggal_selesai_izin" value="<?php echo e(request('tanggal_selesai_izin')); ?>">

                    <div class="mb-4">
                        <label for="alasan_izin" class="block text-gray-700 text-sm font-bold mb-2">Alasan Izin:</label>
                        <textarea name="alasan_izin" id="alasan_izin" class="shadow appearance-none border rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 <?php $__errorArgs = ['alasan_izin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" rows="3" required><?php echo e(old('alasan_izin')); ?></textarea>
                        <?php $__errorArgs = ['alasan_izin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs italic mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <?php
                        // Pastikan $jadwalDalamRentang sudah di-group di controller atau lakukan di sini
                        // Jika $jadwalDalamRentang sudah berupa Collection of Collections (grouped by tanggal)
                        // maka loop pertama adalah $tanggal => $list
                        // Jika $jadwalDalamRentang masih flat, Anda perlu group by di sini:
                        $groupedJadwal = $jadwalDalamRentang->groupBy('tanggal');
                    ?>

                    <?php $__currentLoopData = $groupedJadwal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tanggal => $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="mb-6">
                            <h5 class="text-xl font-bold text-gray-700 mb-3">
                                <?php echo e(\Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y')); ?>

                            </h5>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                                    <?php
                                        // Baris 105 yang diperbaiki: Akses sebagai array key
                                        $color = getTailwindColorClass($item['mapel']);
                                    ?>
                                    <div class="bg-<?php echo e($color); ?>-600 text-white shadow-md rounded-lg p-4 flex items-center space-x-3">
                                        <input type="checkbox" name="jadwal_ids[]" value="<?php echo e($item['jadwal_id']); ?>" id="jadwal_<?php echo e($item['full_id']); ?>" class="form-checkbox h-5 w-5 text-<?php echo e($color); ?>-200 rounded focus:ring-<?php echo e($color); ?>-500 border-gray-300">
                                        <div>
                                            <label for="jadwal_<?php echo e($item['full_id']); ?>" class="block text-lg font-semibold cursor-pointer">
                                                <?php echo e($item['mapel']); ?> 
                                            </label>
                                            <p class="text-sm text-<?php echo e($color); ?>-100">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-<?php echo e($color); ?>-500 text-white">Jam ke-<?php echo e($item['jam_ke']); ?></span><br>
                                                <small>Pengampu: <?php echo e($item['ustadz']); ?></small> 
                                            </p>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <div class="flex justify-end mt-6">
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:shadow-outline transition duration-300 ease-in-out transform hover:scale-105">Ajukan Izin Mapel</button>
                    </div>
                </form>
                <?php elseif(request()->filled(['tanggal_mulai_izin', 'tanggal_selesai_izin'])): ?>
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg relative mt-3" role="alert">
                        <strong class="font-bold">Informasi!</strong>
                        <span class="block sm:inline">Tidak ada jadwal ditemukan dalam rentang tanggal tersebut.</span>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg relative" role="alert">
                    <strong class="font-bold">Perhatian!</strong>
                    <span class="block sm:inline">Data santri tidak ditemukan untuk akun ini.</span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="bg-white shadow-md rounded-lg mb-6">
        <div class="bg-gray-200 py-3 px-4 rounded-t-lg">
            <h6 class="font-bold text-indigo-700">Riwayat Perizinan</h6>
        </div>
        <div class="p-4">
            <?php if($semuaPerizinan->isEmpty()): ?>
                <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
                    <strong class="font-bold">Informasi!</strong>
                    <span class="block sm:inline">Belum ada riwayat perizinan.</span>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto rounded-lg shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Tanggal Pengajuan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Jenis Izin</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Tanggal Mulai</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Tanggal Selesai</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Alasan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            <?php $__currentLoopData = $semuaPerizinan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $izin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800"><?php echo e(\Carbon\Carbon::parse($izin->tanggal_pengajuan)->format('d-m-Y')); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e($izin->jenis_izin); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e(\Carbon\Carbon::parse($izin->tanggal_mulai_izin)->format('d-m-Y')); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e(\Carbon\Carbon::parse($izin->tanggal_selesai_izin)->format('d-m-Y')); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-600"><?php echo e($izin->alasan_izin); ?></td> 
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e(getStatusColorClass($izin->status_persetujuan)); ?>">
                                            <?php echo e($izin->status_persetujuan); ?>

                                        </span>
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
        <a href="<?php echo e(route('santri.dashboard')); ?>" class="px-5 py-2 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500 transition duration-300 ease-in-out transform hover:scale-105">Kembali ke Dashboard</a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/santri/perizinan.blade.php ENDPATH**/ ?>