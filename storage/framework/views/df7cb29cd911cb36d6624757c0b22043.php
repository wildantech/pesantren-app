<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progres Hafalan Santri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6; /* Tailwind gray-100 */
        }
        .container-card {
            background-color: #ffffff;
            border-radius: 1rem; /* rounded-xl */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); /* shadow-md */
        }
        .progress-bar-container {
            background-color: #e5e7eb; /* Tailwind gray-200 */
            border-radius: 9999px; /* rounded-full */
            height: 0.75rem; /* h-3 */
            overflow: hidden;
        }
        .progress-bar {
            height: 100%;
            border-radius: 9999px; /* rounded-full */
            transition: width 0.5s ease-in-out;
        }
    </style>
</head>
<body class="p-4 sm:p-6 md:p-8 flex items-center justify-center min-h-screen">
    <div class="container-card w-full max-w-4xl p-6 sm:p-8 md:p-10">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">Progres Hafalan Santri</h1>
            <a href="<?php echo e(route('dashboard')); ?>" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-75 transition duration-150 ease-in-out">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H16a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Dashboard
            </a>
        </div>

        <div class="mb-6 text-gray-700">
            
            <p class="text-lg mb-2"><span class="font-semibold">Nama Santri:</span> <?php echo e($santri->nama_lengkap ?? 'N/A'); ?></p>
            
            <p class="text-lg"><span class="font-semibold">NIS:</span> <?php echo e($santri->nisn ?? 'N/A'); ?></p>
        </div>

        <?php if($chartData && count($chartData) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php $__currentLoopData = $chartData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-gray-50 p-5 rounded-lg shadow-sm border border-gray-200">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3"><?php echo e($data['nama_kitab'] ?? 'Nama Kitab Tidak Diketahui'); ?></h3>
                        <p class="text-gray-600 mb-2">Progres: <?php echo e($data['progress_point'] ?? '0'); ?> / <?php echo e($data['total_target_units'] ?? '0'); ?> <?php echo e($data['unit_type'] ?? 'Bait'); ?></p>
                        <div class="progress-bar-container">
                            <div class="progress-bar bg-green-500" style="width: <?php echo e($data['percentage'] ?? 0); ?>%;"></div>
                        </div>
                        <p class="text-sm text-gray-500 mt-2 text-right"><?php echo e(round($data['percentage'] ?? 0, 2)); ?>%</p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg relative" role="alert">
                <strong class="font-bold">Perhatian!</strong>
                <span class="block sm:inline">Belum ada data hafalan untuk santri ini.</span>
                <p class="mt-2 text-sm">Pastikan data hafalan sudah ditambahkan untuk santri ini di database.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\pesantren-app\resources\views/santri/hafalan/progress.blade.php ENDPATH**/ ?>