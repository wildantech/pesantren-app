<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Hafalan Kitab <?php echo e($santri->nama_lengkap); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f6; }
        .container { max-width: 100%; padding: 1rem; }
        @media (min-width: 768px) { .container { max-width: 80%; margin: 0 auto; padding: 2rem; } }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="container bg-white p-6 rounded-lg shadow-xl w-full">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Input Hafalan Kitab untuk <?php echo e($santri->nama_lengkap); ?></h1>

        <?php if($errors->any()): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Terjadi Kesalahan!</strong>
                <ul class="mt-2 list-disc list-inside">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('ustadz.hafalan_santri.store_update_progress', $santri->id)); ?>" method="POST" class="space-y-6">
            <?php echo csrf_field(); ?>
            <?php $__empty_1 = true; $__currentLoopData = $kitabHafalan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kitab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> 
                <div class="bg-gray-50 p-4 rounded-lg shadow-sm">
                    <h2 class="text-xl font-semibold text-gray-800 mb-3"><?php echo e($kitab->nama_mapel); ?></h2>
                    <p class="text-gray-600 mb-2">Target: <?php echo e($kitab->total_target_units); ?> <?php echo e($kitab->unit_type ?? 'Bait'); ?></p>

                    <input type="hidden" name="progress[<?php echo e($loop->index); ?>][jenis_hafalan_master_id]" value="<?php echo e($kitab->id); ?>">

                    <div class="mb-3">
                        <label for="progress_point_<?php echo e($kitab->id); ?>" class="block text-sm font-medium text-gray-700">Jumlah <?php echo e($kitab->unit_type ?? 'Bait'); ?> Hafalan Saat Ini:</label>
                        <input type="number"
                               name="progress[<?php echo e($loop->index); ?>][progress_point]"
                               id="progress_point_<?php echo e($kitab->id); ?>"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2"
                               value="<?php echo e(old('progress.' . $loop->index . '.progress_point', $santriHafalan[$kitab->id]->progress_point ?? 0)); ?>"
                               step="1" min="0" max="<?php echo e($kitab->total_target_units); ?>"
                               required>
                        <?php $__errorArgs = ['progress.' . $loop->index . '.progress_point'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="tanggal_setoran_<?php echo e($kitab->id); ?>" class="block text-sm font-medium text-gray-700">Tanggal Setor:</label>
                        <input type="date"
                               name="progress[<?php echo e($loop->index); ?>][tanggal_setoran]"
                               id="tanggal_setoran_<?php echo e($kitab->id); ?>"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2"
                               value="<?php echo e(old('progress.' . $loop->index . '.tanggal_setoran', ($santriHafalan[$kitab->id]->tanggal_setoran ?? null) ? \Carbon\Carbon::parse($santriHafalan[$kitab->id]->tanggal_setoran)->format('Y-m-d') : \Carbon\Carbon::now()->format('Y-m-d'))); ?>"
                               required>
                        <?php $__errorArgs = ['progress.' . $loop->index . '.tanggal_setoran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">Belum ada jenis kitab hafalan yang ditentukan oleh Admin.</span>
                </div>
            <?php endif; ?>

            <div class="flex justify-end space-x-3 mt-6">
                <a href="<?php echo e(route('ustadz.hafalan_santri.index')); ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Simpan Progress
                </button>
            </div>
        </form>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\pesantren-app\resources\views/ustadz/hafalan/santri/edit_progres.blade.php ENDPATH**/ ?>