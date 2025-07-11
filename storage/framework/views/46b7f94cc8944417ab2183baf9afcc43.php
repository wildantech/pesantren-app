<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير معهد فتح الهدى</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 2rem;
        }
        .rapor-container {
            width: 210mm;
            min-height: 297mm;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
            direction: rtl;
            text-align: right;
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 1rem;
        }
        th, td {
            border: 1px solid #000;
            padding: 0.75rem;
            text-align: center;
            font-size: 0.875rem;
            background-color: transparent !important;
            font-weight: bold;
        }
        thead th {
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .latin-text {
            direction: ltr;
            text-align: left;
        }
    </style>
</head>
<body>
<div class="rapor-container">
    <img src="<?php echo e(asset('images/rapor/logokiri.png')); ?>" alt="Watermark Pondok" class="absolute opacity-10 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-3/4 h-auto object-contain z-0 pointer-events-none">

    <div class="relative z-10 flex justify-between items-center mb-6">
        <img src="<?php echo e(asset('images/rapor/logokiri.png')); ?>" class="w-24 h-24 rounded-full">
        <div class="text-center flex-grow">
            <h1 class="text-2xl font-bold" style="font-family: 'Amiri', serif;">تقرير معهد فتح الهدى</h1>
            <p class="text-sm">(Rapor Santri Pondok Fathul Huda)</p>
            <p class="text-sm">
                <span style="font-family: 'Amiri', serif;">السنة الدراسية:</span> <?php echo e(convertToArabicNumerals($currentTahunAjaran ?? 'N/A')); ?> &bull;
                <span style="font-family: 'Amiri', serif;">الفصل الدراسي:</span> <?php echo e(convertToArabicNumerals($currentSemester ?? 'N/A')); ?>

            </p>
        </div>
        <img src="<?php echo e(asset('images/rapor/logokanan.png')); ?>" class="w-24 h-24 rounded-full">
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-sm mb-6 text-gray-800">
        <div><strong>اسم الطالب:</strong> <?php echo e($santri->nama_lengkap ?? 'N/A'); ?></div>
        <div><strong>رقم التسجيل:</strong> <?php echo e(convertToArabicNumerals($santri->no_induk ?? 'N/A')); ?></div>
        <div><strong>الفصل:</strong> <?php echo e($santri->kelas->nama_kelas ?? 'N/A'); ?></div>
        <div><strong>الترتيب:</strong> <?php echo e(convertToArabicNumerals($currentSantriRank ?? 'N/A')); ?></div>
    </div>

    <div class="relative z-10 overflow-x-auto mb-8">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kelompok</th>
                    <th>Sub</th>
                    <th>Mata Pelajaran</th>
                    <th>Angka</th>
                    <th>Huruf</th>
                    <th>المادة</th>
                    <th>الرقم</th>
                    <th>اللفظ</th>
                </tr>
            </thead>
            <tbody>
                
                <?php $subIndex = 'a'; $mainIndex = 1; ?>
                <tr>
                    <td rowspan="<?php echo e($jumlahHafalanPembacaan); ?>"><?php echo e($mainIndex++); ?></td>
                    <td rowspan="<?php echo e($jumlahHafalanPembacaan); ?>">A. Hafalan & Pembacaan</td>
                </tr>
                <?php $__currentLoopData = $nilaiPerMapel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mapel => $nilai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $__currentLoopData = ['nilai_hafalan' => 'Hafalan', 'nilai_pembacaan' => 'Pembacaan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($subIndex++); ?></td>
                            <td><?php echo e($label); ?> - <?php echo e($mapel); ?></td>
                            <td><?php echo e($nilai[$key] ?? '-'); ?></td>
                            <td><?php echo e(\App\Helpers\Terbilang::rupiah($nilai[$key] ?? 0)); ?></td>
                            <td><?php echo e($mapel); ?> - <?php echo e(__($label)); ?></td>
                            <td><?php echo e(convertToArabicNumerals($nilai[$key] ?? '-')); ?></td>
                            <td><?php echo e(numberToArabicWords($nilai[$key] ?? 0)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <?php $subIndex = 'a'; ?>
                <tr>
                    <td><?php echo e($mainIndex++); ?></td>
                    <td>B. Pemahaman</td>
                    <td colspan="7"></td>
                </tr>
                <?php $__currentLoopData = $nilaiPerMapel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mapel => $nilai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($subIndex++); ?></td>
                        <td>Pemahaman - <?php echo e($mapel); ?></td>
                        <td><?php echo e($nilai['nilai_pemahaman'] ?? '-'); ?></td>
                        <td><?php echo e(\App\Helpers\Terbilang::rupiah($nilai['nilai_pemahaman'] ?? 0)); ?></td>
                        <td><?php echo e($mapel); ?> - الفهم</td>
                        <td><?php echo e(convertToArabicNumerals($nilai['nilai_pemahaman'] ?? '-')); ?></td>
                        <td><?php echo e(numberToArabicWords($nilai['nilai_pemahaman'] ?? 0)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <div class="relative z-10">
        <h3 class="font-bold mb-2 text-sm text-gray-800">الغياب</h3>
        <table>
            <thead><tr><th>سبب</th><th>Jumlah Hari</th></tr></thead>
            <tbody>
                <?php $__currentLoopData = $absensi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis => $jumlah): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr><td><?php echo e($jenis); ?></td><td><?php echo e(convertToArabicNumerals($jumlah)); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <div class="relative z-10 text-sm text-gray-800 mb-4">
        <strong>ملاحظات:</strong> <?php echo e($catatanWaliKelas ?? 'Tidak ada catatan'); ?>

    </div>

    <div class="relative z-10 flex justify-between mt-10 text-center text-sm text-gray-800">
        <div>
            <p>ولي أمر</p>
            <div class="mt-12">(<?php echo e($waliSantri ?? '.............'); ?>)</div>
        </div>
        <div>
            <p>المعلم</p>
            <div class="mt-12">(<?php echo e($ustadz->nama_lengkap ?? '.............'); ?>)</div>
        </div>
        <div>
            <p>رئيس المعهد</p>
            <div class="mt-12">(<?php echo e($kepalaMadrasah ?? '.............'); ?>)</div>
        </div>
    </div>

    <div class="no-print relative z-10 flex justify-center mt-8">
        <a href="#" onclick="window.history.back();" class="px-6 py-3 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
        <button onclick="window.print();" class="ml-4 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">
            <i class="fas fa-print mr-2"></i> Cetak Rapor
        </button>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\laragon\www\pesantren-app\resources\views/ustadz/rapor/detail.blade.php ENDPATH**/ ?>