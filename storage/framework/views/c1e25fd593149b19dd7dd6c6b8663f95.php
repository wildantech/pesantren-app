

<?php $__env->startSection('title', 'Dashboard Ustaz'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-3">Selamat Datang, Ustaz!</h1>
        <p class="text-lg text-gray-700">Ini adalah halaman dashboard khusus untuk peran Ustaz. Anda dapat mengelola berbagai aktivitas santri.</p>
    </div>

    
    <div class="mb-8 bg-white shadow-md rounded-lg p-6">
        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Jadwal Mengajar Hari Ini</h3>

        <?php if(isset($jadwalHariIni)): ?>
            <?php if($jadwalHariIni->isEmpty()): ?>
                <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Informasi!</strong>
                    <span class="block sm:inline">Tidak ada jadwal mengajar untuk hari ini.</span>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto rounded-lg shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Jam</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Kelas</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Mata Pelajaran</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            <?php $__currentLoopData = $jadwalHariIni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jadwal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800"><?php echo e(\Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i')); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e($jadwal->kelas->nama_kelas ?? '-'); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e($jadwal->mataPelajaran->nama_mapel ?? '-'); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <a href="<?php echo e(route('ustadz.presensi.form', ['jadwal' => $jadwal->id, 'mata_pelajaran_id' => $jadwal->mata_pelajaran_id])); ?>" class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded-md hover:bg-blue-700 transition">
                                            Isi Presensi
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Perhatian!</strong>
                <span class="block sm:inline">Data jadwal belum tersedia atau belum dikirim dari controller.</span>
            </div>
        <?php endif; ?>
    </div>

    
    <div class="mb-8 bg-white shadow-md rounded-lg p-6">
        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Grafik Progres Hafalan Santri di Kelas Anda</h3>
        <?php if(empty($chartData['labels']) || !isset($chartData['labels'])): ?>
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
                <strong class="font-bold">Informasi!</strong>
                <span class="block sm:inline">Tidak ada data santri atau hafalan untuk ditampilkan di kelas Anda. Pastikan data `$chartData` dikirim dari controller.</span>
            </div>
        <?php else: ?>
            <div class="relative h-96 w-full"> 
                <canvas id="hafalanChartDashboard"></canvas>
            </div>
        <?php endif; ?>
    </div>

    
    


    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        
        <a href="<?php echo e(route('ustadz.rapor.index')); ?>" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-purple-500 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-file-alt text-purple-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Cetak Rapor</h5>
            <p class="text-gray-600 mb-4 flex-grow">Lihat dan cetak rapor nilai santri kelas Anda.</p>
            <span class="mt-auto px-4 py-2 bg-purple-600 text-white font-semibold rounded-lg">
                Buka Rapor
            </span>
        </a>

        
        <div class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-blue-500">
            <i class="fas fa-book-reader text-blue-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Input Setoran</h5>
            <p class="text-gray-600 mb-4 flex-grow">Kelola progres hafalan santri sesuai mata pelajaran.</p>
            <a href="<?php echo e(route('hafalan_santri.index')); ?>" class="mt-auto px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                Input Setoran
            </a>
        </div>

        
        <div class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-blue-500">
            <i class="fas fa-edit text-blue-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Input Nilai</h5>
            <p class="text-gray-600 mb-4 flex-grow">Masukkan dan kelola nilai santri untuk sesi pembelajaran.</p>
            <a href="<?php echo e(route('ustadz.nilai.index')); ?>" class="mt-auto px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">Kelola Nilai</a>
        </div>

        
        <div class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-red-500">
            <i class="fas fa-exclamation-circle text-red-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Catat Pelanggaran</h5>
            <p class="text-gray-600 mb-4 flex-grow">Laporkan pelanggaran yang dilakukan santri.</p>
            <a href="<?php echo e(route('ustadz.pelanggaran.index')); ?>" class="mt-auto px-4 py-2 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition">Catat Pelanggaran</a>
        </div>

        
        <div class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-green-500">
            <i class="fas fa-user-check text-green-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Input Kehadiran</h5>
            <p class="text-gray-600 mb-4 flex-grow">Catat kehadiran santri setiap sesi.</p>
            <a href="<?php echo e(route('ustadz.kehadiran.index')); ?>" class="mt-auto px-4 py-2 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition">Input Kehadiran</a>
        </div>

        
        <div class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-blue-400">
            <i class="fas fa-calendar-alt text-blue-400 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Lihat Jadwal</h5>
            <p class="text-gray-600 mb-4 flex-grow">Tinjau jadwal pelajaran hari ini dan mendatang.</p>
            <a href="<?php echo e(route('ustadz.jadwal.index')); ?>" class="mt-auto px-4 py-2 bg-blue-400 text-white font-semibold rounded-lg hover:bg-blue-500 transition">Lihat Jadwal</a>
        </div>

        
        <div class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-yellow-500">
            <i class="fas fa-hand-holding text-yellow-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Kelola Perizinan</h5>
            <p class="text-gray-600 mb-4 flex-grow">Setujui atau tolak permohonan izin dari santri.</p>
            <a href="<?php echo e(route('ustadz.perizinan.index')); ?>" class="mt-auto px-4 py-2 bg-yellow-500 text-white font-semibold rounded-lg hover:bg-yellow-600 transition">Kelola Perizinan</a>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Logika Chart.js
        const chartData = <?php echo json_encode($chartData ?? [], 15, 512) ?>;

        if (chartData.labels && chartData.labels.length > 0) {
            const ctx = document.getElementById('hafalanChartDashboard').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Rata-rata Progres Hafalan (%)',
                        data: chartData.data,
                        backgroundColor: chartData.backgroundColors,
                        borderColor: chartData.borderColors,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            title: {
                                display: true,
                                text: 'Progres Hafalan (%)'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Nama Santri'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += context.parsed.y + '%';
                                    }
                                    return label;
                                }
                            }
                        }
                    }
                }
            });
        }

        // Logika Tampilan/Sembunyikan Bagian Rapor (DIHAPUS KARENA SEKARANG MENGARAH KE HALAMAN BARU)
        // const raporCard = document.getElementById('raporCard');
        // const raporSection = document.getElementById('raporSection');
        // if (raporCard && raporSection) {
        //     raporCard.addEventListener('click', function() {
        //         raporSection.classList.toggle('hidden');
        //     });
        // }
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/dashboard/ustadz.blade.php ENDPATH**/ ?>