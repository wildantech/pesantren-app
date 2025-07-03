<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pondok Pesantren Al-Hikmah</title>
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
        .login-card {
            background-color: #1A202C; /* Darker gray for card background */
            border: 1px solid #2D3748; /* Border for subtle depth */
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4); /* Stronger shadow */
            position: relative;
            overflow: hidden;
        }
        .login-card::before {
            content: '';
            position: absolute;
            top: -20%;
            left: -20%;
            width: 140%;
            height: 140%;
            background: radial-gradient(circle at center, rgba(67, 56, 202, 0.1) 0%, transparent 70%); /* Subtle radial gradient */
            animation: rotate-gradient 20s linear infinite;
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
            border-color: #6366F1; /* Indigo-500 on focus */
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
            outline: none;
        }
        .btn-primary {
            background-image: linear-gradient(to right, #6366F1, #8B5CF6); /* Indigo to Violet gradient */
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 8px 15px rgba(99, 102, 241, 0.4);
        }
        .link-text {
            color: #9CA3AF; /* Gray-400 */
            transition: color 0.3s ease;
        }
        .link-text:hover {
            color: #6366F1; /* Indigo-500 */
        }
    </style>
</head>
<body>
    <div class="login-card w-full max-w-md p-8 rounded-2xl relative z-10">
        <div class="text-center mb-8">
            <h2 class="text-4xl font-extrabold text-white mb-2">Selamat Datang Kembali</h2>
            <p class="text-gray-400 text-lg">Silakan masuk ke akun Anda</p>
        </div>

        <form method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?> <!-- PENTING: Pastikan baris ini ada! -->

            <div class="mb-6">
                <label for="email" class="block text-gray-300 text-sm font-semibold mb-2">Email Address</label>
                <input id="email" type="email" class="input-field w-full px-4 py-3 rounded-lg focus:ring-indigo-500" name="email" value="<?php echo e(old('email')); ?>" required autocomplete="email" autofocus placeholder="your@example.com">
                <?php $__errorArgs = ['email'];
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
                <label for="password" class="block text-gray-300 text-sm font-semibold mb-2">Password</label>
                <input id="password" type="password" class="input-field w-full px-4 py-3 rounded-lg focus:ring-indigo-500" name="password" required autocomplete="current-password" placeholder="••••••••">
                <?php $__errorArgs = ['password'];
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

            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <input class="form-checkbox h-5 w-5 text-indigo-600 transition duration-150 ease-in-out bg-gray-700 border-gray-600 rounded" type="checkbox" name="remember" id="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                    <label class="ml-2 block text-gray-400 text-sm" for="remember">
                        Ingat Saya
                    </label>
                </div>

                <?php if(Route::has('password.request')): ?>
                    <a class="link-text text-sm font-medium" href="<?php echo e(route('password.request')); ?>">
                        Lupa Password?
                    </a>
                <?php endif; ?>
            </div>

            <div class="mb-6">
                <button type="submit" class="btn-primary w-full text-white font-bold py-3 px-4 rounded-lg shadow-lg hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
                    Login
                </button>
            </div>
        </form>

        <div class="text-center text-gray-400 text-sm">
            Belum punya akun? <a href="<?php echo e(route('register.wali')); ?>" class="link-text font-medium">Daftar sebagai Wali</a>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\pesantren-app\resources\views/auth/login.blade.php ENDPATH**/ ?>