

<?php $__env->startSection('title', 'Buat Jadwal Pengurus'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Buat Jadwal untuk Jabatan <?php echo e(ucfirst($pengurusAktif->jabatan)); ?></h1>
    <p class="text-center text-gray-600 mb-6">Sebagai pengurus divisi <?php echo e(ucfirst($pengurusAktif->divisi)); ?>, Anda dapat membuat jadwal berikut:</p>

    <?php if($errors->any()): ?>
        <div class="mb-6 px-4 py-3 bg-red-100 border border-red-400 text-red-700 rounded relative">
            <strong class="font-bold">Terjadi kesalahan!</strong>
            <ul class="mt-2 list-disc list-inside">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('santri.pengurus.jadwal.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        
        <div class="mb-4">
            <label for="hari" class="block text-gray-700 text-sm font-bold mb-2">Hari Jadwal</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 <?php $__errorArgs = ['hari'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="hari" name="hari" required>
                <option value="">-- Pilih Hari --</option>
                <?php $__currentLoopData = $daysOfWeek; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($day); ?>" <?php echo e(old('hari') == $day ? 'selected' : ''); ?>><?php echo e($day); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['hari'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-red-500 text-xs italic mt-1"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        
        <div class="mb-4">
            <label for="jenis_jadwal" class="block text-gray-700 text-sm font-bold mb-2">Jenis Jadwal</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 <?php $__errorArgs = ['jenis_jadwal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="jenis_jadwal" name="jenis_jadwal" required>
                <option value="">-- Pilih Jenis Jadwal --</option>
                <?php $__currentLoopData = $availableJadwalTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($type); ?>" <?php echo e(old('jenis_jadwal') == $type ? 'selected' : ''); ?>><?php echo e($type); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['jenis_jadwal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-red-500 text-xs italic mt-1"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        
        <div class="mb-4" id="waktu_opsi_container" style="display: none;">
            <label for="waktu_opsi" class="block text-gray-700 text-sm font-bold mb-2">Waktu</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 <?php $__errorArgs = ['waktu_opsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="waktu_opsi" name="waktu_opsi">
                <option value="">-- Pilih Waktu --</option>
                
            </select>
            <?php $__errorArgs = ['waktu_opsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-red-500 text-xs italic mt-1"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        
        <div class="mb-4">
            <label for="assigned_members" class="block text-gray-700 text-sm font-bold mb-2">
                Pilih Anggota yang Ditugaskan
            </label>
            <select multiple class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 <?php $__errorArgs = ['assigned_members'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="assigned_members" name="assigned_members[]">
                <option value="">-- Pilih Anggota --</option>
                <?php $__currentLoopData = $membersToSelect; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($member['id']); ?>" <?php echo e(in_array($member['id'], old('assigned_members', [])) ? 'selected' : ''); ?>>
                        <?php echo e($member['nama_lengkap']); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['assigned_members'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-red-500 text-xs italic mt-1"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <p class="text-xs text-gray-500 mt-1">Tekan CTRL (Windows) atau Command (Mac) untuk memilih lebih dari satu.</p>
        </div>

        <div class="mb-4">
            <label for="deskripsi" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi (Opsional)</label>
            <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 <?php $__errorArgs = ['deskripsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="deskripsi" name="deskripsi" rows="4" placeholder="Contoh: Imam Sholat Subuh, Piket Bersih-bersih Masjid"><?php echo e(old('deskripsi')); ?></textarea>
            <?php $__errorArgs = ['deskripsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-red-500 text-xs italic mt-1"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="mb-6">
            <label for="lokasi" class="block text-gray-700 text-sm font-bold mb-2">Lokasi (Opsional)</label>
            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 <?php $__errorArgs = ['lokasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="lokasi" name="lokasi" value="<?php echo e(old('lokasi')); ?>" placeholder="Contoh: Masjid Utama, Dapur Putra">
            <?php $__errorArgs = ['lokasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-red-500 text-xs italic mt-1"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Simpan Jadwal
            </button>
            <a href="<?php echo e(route('santri.pengurus.jadwal.index')); ?>" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jenisJadwalSelect = document.getElementById('jenis_jadwal');
        const waktuOpsiContainer = document.getElementById('waktu_opsi_container');
        const waktuOpsiSelect = document.getElementById('waktu_opsi');

        // Data opsi waktu dari PHP ke JavaScript
        const waktuSholatOptions = <?php echo json_encode($waktuSholatOptions, 15, 512) ?>;
        const waktuDapurOptions = <?php echo json_encode($waktuDapurOptions, 15, 512) ?>;
        const waktuKebersihanOptions = <?php echo json_encode($waktuKebersihanOptions, 15, 512) ?>;
        const pengurusJabatan = "<?php echo e($pengurusAktif->jabatan); ?>";

        function updateWaktuOpsi() {
            const selectedJenisJadwal = jenisJadwalSelect.value;
            let optionsToDisplay = [];
            let showContainer = false;

            // Kosongkan opsi yang ada
            waktuOpsiSelect.innerHTML = '<option value="">-- Pilih Waktu --</option>';

            if (selectedJenisJadwal === 'Adzan') {
                optionsToDisplay = waktuSholatOptions;
                showContainer = true;
            } else if (pengurusJabatan === 'dapur' && (selectedJenisJadwal === 'Jadwal Piket Dapur' || selectedJenisJadwal === 'Menu Makanan')) {
                optionsToDisplay = waktuDapurOptions;
                showContainer = true;
            } else if (pengurusJabatan === 'kebersihan' && (selectedJenisJadwal === 'Jadwal Piket Kebersihan Pondok' || selectedJenisJadwal === 'Jadwal Piket Kebersihan MA')) {
                optionsToDisplay = waktuKebersihanOptions;
                showContainer = true;
            }
            // Untuk keamanan (Jadwal Jaga Malam), showContainer akan tetap false, sehingga container disembunyikan

            if (showContainer) {
                optionsToDisplay.forEach(function(waktu) {
                    const option = document.createElement('option');
                    option.value = waktu;
                    option.textContent = waktu;
                    // Pertahankan nilai old() jika ada
                    if ("<?php echo e(old('waktu_opsi')); ?>" === waktu) {
                        option.selected = true;
                    }
                    waktuOpsiSelect.appendChild(option);
                });
                waktuOpsiContainer.style.display = 'block';
            } else {
                waktuOpsiContainer.style.display = 'none';
            }
        }

        // Panggil saat halaman dimuat (untuk old() value)
        updateWaktuOpsi();

        // Panggil saat jenis jadwal berubah
        jenisJadwalSelect.addEventListener('change', updateWaktuOpsi);
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/santri/pengurus/jadwal/create.blade.php ENDPATH**/ ?>