<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $__env->yieldContent('title', 'Pesantren App'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
        }

        /* Toggle Sidebar */
        #sidebar-wrapper {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        #main-layout-wrapper.toggled #sidebar-wrapper {
            transform: translateX(0);
        }
        #main-layout-wrapper.toggled #page-content-wrapper {
            margin-left: 16rem;
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="overflow-x-hidden">

    <div id="main-layout-wrapper" class="flex min-h-screen w-full relative">

        
        <?php echo $__env->make('partials.sidebar-tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <div id="page-content-wrapper" class="flex-1 transition-all duration-300">

            
            <div id="top-navbar-wrapper" class="bg-teal-600 relative z-10 text-white shadow flex items-center justify-between px-6 py-4 sticky top-0"
                 style="background-image: url('<?php echo e(asset('images/batik_texture.png')); ?>'); background-repeat: repeat; background-size: auto; opacity: 0.95;">

                <button id="menu-toggle" class="z-10">
                    <img src="<?php echo e(asset('images/logo-pondok .png')); ?>" alt="Logo Pondok"
                         class="w-12 h-12 object-contain"
                         onerror="this.onerror=null;this.src='https://placehold.co/50x50/cccccc/333333?text=Logo';" />
                </button>

                <h1 class="text-xl font-bold z-10">
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(Auth::user()->hasRole('Admin')): ?> Dashboard Admin
                        <?php elseif(Auth::user()->hasRole('Ustadz')): ?> Dashboard Ustadz
                        <?php elseif(Auth::user()->hasRole('Wali Santri')): ?> Dashboard Wali Santri
                        <?php elseif(Auth::user()->hasRole('Santri')): ?> Dashboard Santri
                        <?php else: ?> Dashboard
                        <?php endif; ?>
                    <?php else: ?>
                        Pesantren App
                    <?php endif; ?>
                </h1>

                <div class="z-10">
                    <form id="logout-form-navbar" action="<?php echo e(route('logout')); ?>" method="POST" class="hidden"><?php echo csrf_field(); ?></form>
                    <button onclick="event.preventDefault(); document.getElementById('logout-form-navbar').submit();"
                            class="text-sm hover:underline">
                        <?php if(auth()->guard()->check()): ?> <?php echo e(Auth::user()->name); ?> • Logout <?php else: ?> Tamu <?php endif; ?>
                    </button>
                </div>

                <div class="absolute inset-0 bg-black opacity-30 z-[1]"></div>
            </div>

            <div id="content-area" class="p-6">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
    </div>

    <script>
        const layout = document.getElementById("main-layout-wrapper");
        const toggleButton = document.getElementById("menu-toggle");
        toggleButton.onclick = () => layout.classList.toggle("toggled");
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\pesantren-app\resources\views/layouts/tailwind.blade.php ENDPATH**/ ?>