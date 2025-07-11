<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Akun Anda</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter (default) dan Amiri (untuk sentuhan Arab) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #008080; /* Latar belakang hijau toska gelap, sama dengan tombol */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 1rem;
        }
        .login-container {
            background-color: #ffffff;
            border-radius: 1.5rem; /* Sudut lebih membulat */
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 4px 10px -2px rgba(0, 0, 0, 0.06);
            padding: 3rem 2rem;
            text-align: center;
            max-width: 450px;
            width: 100%;
        }
        .amiri-font {
            font-family: 'Amiri', serif;
        }
        /* Warna kustom sesuai gambar yang dilampirkan (hijau toska gelap) */
        .bg-custom-teal { background-color: #008080; } /* Warna hijau toska gelap */
        .text-custom-teal { color: #008080; }
        .hover\:bg-custom-teal-darker:hover { background-color: #006666; } /* Hover state untuk hijau toska gelap */

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            border-radius: 0.75rem; /* Input fields with rounded corners */
            border: 1px solid #d1d5db; /* Light gray border */
            padding: 0.75rem 1rem;
            width: 100%;
            font-size: 1rem;
            line-height: 1.5;
            color: #374151;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="text"]:focus {
            outline: none;
            border-color: #008080; /* Hijau toska gelap pada fokus */
            box-shadow: 0 0 0 3px rgba(0, 128, 128, 0.2); /* Soft hijau toska gelap shadow pada fokus */
        }
        .btn-primary-custom {
            background-color: #008080; /* Hijau toska gelap */
            color: #ffffff;
            font-weight: 600;
            border-radius: 0.5rem; /* Lebih membulat */
            padding: 0.75rem 1.5rem;
            transition: background-color 0.3s ease, transform 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-primary-custom:hover {
            background-color: #006666; /* Hijau toska lebih gelap saat hover */
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="mb-6">
            
            <img src="<?php echo e(asset('images/rapor/logokiri.png')); ?>" alt="Logo Pondok" class="mx-auto h-20 w-20 object-contain rounded-full mb-4">
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2 amiri-font">تسجيل الدخول</h1>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Masuk ke Akun Anda</h2>
        </div>

        <form method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>

            <div class="mb-4 text-left">
                <label for="email" class="block text-gray-700 text-sm font-semibold mb-2">Email:</label>
                <input type="email" name="email" id="email" class="form-input" value="<?php echo e(old('email')); ?>" required autofocus>
                <?php $__errorArgs = ['email'];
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

            <div class="mb-6 text-left">
                <label for="password" class="block text-gray-700 text-sm font-semibold mb-2">Password:</label>
                <input type="password" name="password" id="password" class="form-input" required autocomplete="current-password">
                <?php $__errorArgs = ['password'];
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

            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember" class="h-4 w-4 text-custom-teal focus:ring-custom-teal border-gray-300 rounded">
                    <label for="remember" class="ml-2 block text-sm text-gray-900">
                        Ingat Saya
                    </label>
                </div>
                
                
            </div>

            <div>
                <button type="submit" class="w-full btn-primary-custom">
                    Masuk
                </button>
            </div>
        </form>

        <p class="mt-6 text-gray-600 text-sm">
            Belum punya akun? <a href="<?php echo e(route('register')); ?>" class="text-custom-teal hover:text-custom-teal-darker font-semibold">Daftar Sekarang</a>
        </p>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\pesantren-app\resources\views/auth/login.blade.php ENDPATH**/ ?>