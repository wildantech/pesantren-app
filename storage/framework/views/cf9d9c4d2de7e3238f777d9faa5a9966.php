<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Wali - Pondok Pesantren FATHUL HUDA</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0F172A; /* Dark Slate Blue */
            color: #E2E8F0; /* Light Gray */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .register-card {
            background-color: #1A202C; /* Darker gray for card background */
            border: 1px solid #2D3748; /* Border for subtle depth */
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4); /* Stronger shadow */
            position: relative;
            overflow: hidden;
        }
        .register-card::before {
            content: '';
            position: absolute;
            top: -20%;
            left: -20%;
            width: 140%;
            height: 140%;
            background: radial-gradient(circle at center, rgba(139, 92, 246, 0.1) 0%, transparent 70%); /* Subtle radial gradient */
            animation: rotate-gradient 25s linear infinite reverse; /* Reversed animation */
            pointer-events: none;
            z-index: 0;
        }

        @keyframes rotate-gradient {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .input-field {
            background-color: #2D3748; /* Input background */
            border: 1px solid #4A5568; /* Input border */
            color: #E2E8F0;
            transition: all 0.3s ease;
        }
        .input-field:focus {
            border-color: #8B5CF6; /* Violet-500 on focus */
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.3);
            outline: none;
        }
        .btn-primary {
            background-image: linear-gradient(to right, #8B5CF6, #EC4899); /* Violet to Pink gradient */
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 8px 15px rgba(139, 92, 246, 0.4);
        }
        .link-text {
            color: #9CA3AF; /* Gray-400 */
            transition: color 0.3s ease;
        }
        .link-text:hover {
            color: #EC4899; /* Pink-500 */
        }
    </style>
</head>
<body>
    <div class="register-card w-full max-w-md p-8 rounded-2xl relative z-10">
        <div class="text-center mb-8">
            <h2 class="text-4xl font-extrabold text-white mb-2">Daftar Akun Wali</h2>
            <p class="text-gray-400 text-lg">Lengkapi data diri Anda sebagai wali santri</p>
        </div>

        <!-- Form action akan mengarah ke rute register.wali yang Anda definisikan di web.php -->
        <form method="POST" action="<?php echo e(route('register.wali')); ?>">
            <?php echo csrf_field(); ?>

            <!-- Nama Wali -->
            <div class="mb-6">
                <label for="nama_wali" class="block text-gray-300 text-sm font-semibold mb-2">Nama Wali</label>
                <input id="nama_wali" type="text" class="input-field w-full px-4 py-3 rounded-lg focus:ring-violet-500" name="nama_wali" value="<?php echo e(old('nama_wali')); ?>" required autocomplete="name" autofocus placeholder="Nama Lengkap Anda">
                <?php $__errorArgs = ['nama_wali'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-400 text-sm mt-2 block" role="alert">
                        <strong><?php echo e($message); ?></strong>
                    </span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Hubungan dengan Santri -->
            <div class="mb-6">
                <label for="hubungan_dengan_santri" class="block text-gray-300 text-sm font-semibold mb-2">Hubungan dengan Santri</label>
                <select id="hubungan_dengan_santri" name="hubungan_dengan_santri" class="input-field w-full px-4 py-3 rounded-lg focus:ring-violet-500" required>
                    <option value="">Pilih Hubungan</option>
                    <option value="Ayah" <?php echo e(old('hubungan_dengan_santri') == 'Ayah' ? 'selected' : ''); ?>>Ayah</option>
                    <option value="Ibu" <?php echo e(old('hubungan_dengan_santri') == 'Ibu' ? 'selected' : ''); ?>>Ibu</option>
                    <option value="Kakek" <?php echo e(old('hubungan_dengan_santri') == 'Kakek' ? 'selected' : ''); ?>>Kakek</option>
                    <option value="Nenek" <?php echo e(old('hubungan_dengan_santri') == 'Nenek' ? 'selected' : ''); ?>>Nenek</option>
                    <option value="Paman" <?php echo e(old('hubungan_dengan_santri') == 'Paman' ? 'selected' : ''); ?>>Paman</option>
                    <option value="Bibi" <?php echo e(old('hubungan_dengan_santri') == 'Bibi' ? 'selected' : ''); ?>>Bibi</option>
                    <option value="Wali Lain" <?php echo e(old('hubungan_dengan_santri') == 'Wali Lain' ? 'selected' : ''); ?>>Wali Lain</option>
                </select>
                <?php $__errorArgs = ['hubungan_dengan_santri'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-400 text-sm mt-2 block" role="alert">
                        <strong><?php echo e($message); ?></strong>
                    </span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- No. HP Wali -->
            <div class="mb-6">
                <label for="no_hp_wali" class="block text-gray-300 text-sm font-semibold mb-2">No. HP Wali</label>
                <input id="no_hp_wali" type="tel" class="input-field w-full px-4 py-3 rounded-lg focus:ring-violet-500" name="no_hp_wali" value="<?php echo e(old('no_hp_wali')); ?>" required placeholder="Contoh: 081234567890">
                <?php $__errorArgs = ['no_hp_wali'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-400 text-sm mt-2 block" role="alert">
                        <strong><?php echo e($message); ?></strong>
                    </span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Alamat Wali -->
            <div class="mb-6">
                <label for="alamat_wali" class="block text-gray-300 text-sm font-semibold mb-2">Alamat Wali</label>
                <textarea id="alamat_wali" class="input-field w-full px-4 py-3 rounded-lg focus:ring-violet-500" name="alamat_wali" rows="3" placeholder="Alamat lengkap Anda"><?php echo e(old('alamat_wali')); ?></textarea>
                <?php $__errorArgs = ['alamat_wali'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-400 text-sm mt-2 block" role="alert">
                        <strong><?php echo e($message); ?></strong>
                    </span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Email Wali -->
            <div class="mb-6">
                <label for="email_wali" class="block text-gray-300 text-sm font-semibold mb-2">Email Wali</label>
                <input id="email_wali" type="email" class="input-field w-full px-4 py-3 rounded-lg focus:ring-violet-500" name="email_wali" value="<?php echo e(old('email_wali')); ?>" required autocomplete="email" placeholder="your@example.com">
                <?php $__errorArgs = ['email_wali'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-400 text-sm mt-2 block" role="alert">
                        <strong><?php echo e($message); ?></strong>
                    </span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Password Wali -->
            <div class="mb-6">
                <label for="password_wali" class="block text-gray-300 text-sm font-semibold mb-2">Password</label>
                <input id="password_wali" type="password" class="input-field w-full px-4 py-3 rounded-lg focus:ring-violet-500" name="password_wali" required autocomplete="new-password" placeholder="••••••••">
                <?php $__errorArgs = ['password_wali'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-400 text-sm mt-2 block" role="alert">
                        <strong><?php echo e($message); ?></strong>
                    </span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Konfirmasi Password Wali -->
            <div class="mb-6">
                <label for="password_wali-confirm" class="block text-gray-300 text-sm font-semibold mb-2">Konfirmasi Password</label>
                <input id="password_wali-confirm" type="password" class="input-field w-full px-4 py-3 rounded-lg focus:ring-violet-500" name="password_wali_confirmation" required autocomplete="new-password" placeholder="••••••••">
            </div>

            <!-- NISN Anak -->
            <div class="mb-6">
                <label for="nisn_anak" class="block text-gray-300 text-sm font-semibold mb-2">NIS Santri</label>
                <input id="nisn_anak" type="text" class="input-field w-full px-4 py-3 rounded-lg focus:ring-violet-500" name="nisn_anak" value="<?php echo e(old('nisn_anak')); ?>" required placeholder="Nomor Induk Siswa Nasional Anak">
                <?php $__errorArgs = ['nisn_anak'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-400 text-sm mt-2 block" role="alert">
                        <strong><?php echo e($message); ?></strong>
                    </span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="mb-6">
                <button type="submit" class="btn-primary w-full text-white font-bold py-3 px-4 rounded-lg shadow-lg hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-violet-500 focus:ring-opacity-50">
                    Daftar Sekarang
                </button>
            </div>
        </form>

        <div class="text-center text-gray-400 text-sm">
            Sudah punya akun? <a href="<?php echo e(route('login')); ?>" class="link-text font-medium">Login di sini</a>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\pesantren-app\resources\views/auth/register_wali.blade.php ENDPATH**/ ?>