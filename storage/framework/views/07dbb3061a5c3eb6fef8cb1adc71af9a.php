

<?php $__env->startSection('title', 'Dashboard Pengurus'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">

    
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Selamat Datang, Pengurus <?php echo e(ucfirst($pengurusAktif->jabatan)); ?> <?php echo e(ucfirst($pengurusAktif->divisi)); ?>!
        </h1>
        <p class="text-gray-600 mt-1">
            Anda saat ini menjabat sebagai <span class="font-semibold"><?php echo e(ucfirst($pengurusAktif->jabatan)); ?></span>
            di divisi <span class="font-semibold"><?php echo e(ucfirst($pengurusAktif->divisi)); ?></span>.
        </p>
    </div>

    
    <?php $__currentLoopData = ['success' => 'green', 'error' => 'red', 'info' => 'blue']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(session($key)): ?>
            <div class="mb-4 px-4 py-3 bg-<?php echo e($color); ?>-100 border border-<?php echo e($color); ?>-400 text-<?php echo e($color); ?>-700 rounded">
                <strong class="font-bold">
                    <?php echo e(ucfirst($key)); ?>!
                </strong>
                <span class="block sm:inline"><?php echo e(session($key)); ?></span>
            </div>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
  <?php
    $label = 'Buat Jadwal';
    $routeName = 'santri.pengurus.jadwal.create';

    if ($pengurusAktif->jabatan === 'bendahara') {
        $label = 'Catat Pembayaran';
        $routeName = 'bendahara.pembayaran.index'; // Ganti dengan route bendahara yang valid
    } elseif ($pengurusAktif->jabatan === 'sekretaris') {
        $label = 'Kesekretariatan';
        $routeName = 'santri.pengurus.jadwal.create'; // atau route khusus sekretaris jika ada
    }
?>

<div class="mb-8">
    <a href="<?php echo e(route($routeName)); ?>"
       class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition">
        <?php echo e($label); ?>

    </a>
</div>

    
    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Jadwal yang Anda Buat</h2>

        <?php if($mySchedules->isEmpty()): ?>
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded text-center">
                Anda belum membuat jadwal apapun.
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full table-auto text-sm text-left border border-collapse border-gray-300">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-2 border">Hari</th>
                            <th class="px-4 py-2 border">Waktu</th>
                            <th class="px-4 py-2 border">Jenis Jadwal</th>
                            <th class="px-4 py-2 border">Petugas</th>
                            <th class="px-4 py-2 border">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-800">
                        <?php $__currentLoopData = $mySchedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 border"><?php echo e($schedule->hari ?? '-'); ?></td>
                                <td class="px-4 py-2 border"><?php echo e(\Carbon\Carbon::parse($schedule->waktu)->format('H:i')); ?></td>
                                <td class="px-4 py-2 border"><?php echo e($schedule->jenis_jadwal); ?></td>
                                <td class="px-4 py-2 border">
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
                                <td class="px-4 py-2 border">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="<?php echo e(route('santri.pengurus.jadwal.edit', $schedule->id)); ?>"
                                           class="px-3 py-1 bg-yellow-500 text-white rounded text-xs hover:bg-yellow-600 transition">Edit</a>
                                        <form action="<?php echo e(route('santri.pengurus.jadwal.destroy', $schedule->id)); ?>" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit"
                                                    class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <?php echo e($mySchedules->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/santri/pengurus/jadwal/index.blade.php ENDPATH**/ ?>