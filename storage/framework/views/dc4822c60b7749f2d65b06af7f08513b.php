<!DOCTYPE html>
<html lang="id">
<head>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <meta charset="UTF-8">
    <title><?php echo $__env->yieldContent('title', 'Pesantren App'); ?></title>
    <?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
        <?php echo e(session('error')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
    :root {
        --main-bg-color: #f8f9fa; /* Light gray */
        --primary-color: #0d6efd; /* Bootstrap primary blue */
        --secondary-color-text: #ffffff; /* Putih untuk teks sidebar */
        --blue-sidebar-bg: #008080; /* WARNA BARU: Biru untuk sidebar */
        --blue-sidebar-hover: #0a58ca; /* WARNA BARU: Biru lebih gelap untuk hover sidebar */
        --sidebar-width: 15rem; /* Lebar sidebar */
        --navbar-height: 5rem; /* Tinggi navbar atas, sedikit lebih tebal */
        /* Path ke gambar batik Anda, pastikan ini benar */
        /* Jika batik Anda berwarna terang, Anda mungkin perlu mengganti gambarnya dengan versi gelap/monokrom */
        --batik-texture: url('<?php echo e(asset("images/batik_texture.png")); ?>');
    }

    body {
        overflow-x: hidden; /* Mencegah scrollbar horizontal pada body */
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        background-color: var(--main-bg-color);
    }

    #main-layout-wrapper {
        display: flex;
        width: 100%;
        min-height: 100vh;
        transition: margin-left 0.3s ease;
    }

    /* Sidebar Styles */
    #sidebar-wrapper {
        width: var(--sidebar-width);
        min-width: var(--sidebar-width);
        height: 100vh;
        background-color: var(--blue-sidebar-bg); /* Menggunakan warna biru */
        color: var(--secondary-color-text); /* Warna teks putih */
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1020;
        transform: translateX(calc(-1 * var(--sidebar-width)));
        transition: transform 0.3s ease;
        box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        overflow-y: auto;
        overflow-x: hidden;
        display: flex;
        flex-direction: column;
    }

    #sidebar-wrapper .sidebar-heading {
        padding: 1.5rem 1.25rem;
        font-size: 1.4rem;
        font-weight: bold;
        text-transform: uppercase;
        color: #ffffff; /* Warna teks heading putih */
        border-bottom: 1px solid rgba(255, 255, 255, 0.2); /* Border lebih terang */
        text-align: center;
        white-space: nowrap;
    }

    #sidebar-wrapper .list-group {
        width: 100%;
        background-color: transparent;
        padding-bottom: 1rem;
        flex-grow: 1;
    }

    .list-group-item {
        background-color: transparent !important;
        color: var(--secondary-color-text) !important;
        border: none !important;
        padding: 1rem 1.5rem;
        transition: all 0.2s ease;
        white-space: nowrap;
        display: flex;
        align-items: center;
        text-decoration: none;
    }

    .list-group-item i {
        margin-right: 0.75rem;
        font-size: 1.1rem;
    }

    .list-group-item:hover,
    .list-group-item.active {
        background-color: var(--blue-sidebar-hover) !important; /* Warna hover biru lebih gelap */
        color: #ffffff !important; /* Teks tetap putih */
    }

    .list-group-item-action:hover {
        color: #ffffff !important; /* Teks tetap putih */
    }

    /* Page Content Wrapper Styles */
    #page-content-wrapper {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        margin-left: 0;
        background-color: var(--main-bg-color);
    }

    /* Top Navbar Styles */
    #top-navbar-wrapper {
        width: 100%;
        height: var(--navbar-height);
        background-color: 	#20B2AA; /* Contoh: Biru tua, cocok dengan logo */
        border-bottom: 1px solid rgba(255, 255, 255, 0.1); /* Border lebih terang */
        display: flex;
        align-items: center;
        padding: 0 1.5rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2); /* Bayangan lebih gelap */
        position: sticky;
        top: 0;
        z-index: 1000;
        /* Tambahkan style batik */
        background-image: var(--batik-texture);
        background-repeat: repeat;
        background-size: auto;
        opacity: 0.9; /* Sedikit transparan agar tidak terlalu mencolok, sesuaikan */
        position: relative; /* Penting untuk z-index teks agar di atas batik */
    }

    /* Tambahkan pseudo-element untuk overlay gelap agar tulisan lebih jelas */
    #top-navbar-wrapper::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.3);
        z-index: 1; /* Di bawah teks, di atas gambar batik */
    }

    #top-navbar-wrapper .navbar-brand,
    #top-navbar-wrapper .menu-toggle-btn,
    #top-navbar-wrapper .ms-auto {
        position: relative; /* Pastikan elemen-elemen ini di atas overlay */
        z-index: 2; /* Lebih tinggi dari overlay */
    }

    #top-navbar-wrapper .navbar-brand {
        font-weight: bold;
        font-size: 1.4rem;
        color: #ffffff;
    }

    #top-navbar-wrapper .menu-toggle-btn {
        background: none;
        border: none;
        cursor: pointer;
        padding: 0.5rem;
        transition: all 0.2s ease; /* Transisi untuk hover */
        margin-right: 1rem;
        display: initial;
        /* Gaya untuk gambar logo */
        width: 120px;
        height: 120px;
        display: flex; /* Gunakan flex untuk centering gambar jika perlu */
        align-items: center;
        justify-content: center;
        /* Perubahan: Hapus background-color dan border-radius */
        /* background-color: rgba(255, 255, 255, 0.1); */
        /* border-radius: 8px; */
        overflow: hidden; /* Memastikan gambar tidak keluar dari batas bulat */
    }

    #top-navbar-wrapper .menu-toggle-btn:hover {
        /* Perubahan: Efek hover lebih terang */
        background-color: rgba(255,255,255,0.1); /* Tambahkan kembali sedikit efek hover transparan */
        border-radius: 8px; /* Tambahkan kembali border-radius saat hover jika diinginkan */
    }

    #top-navbar-wrapper .menu-toggle-btn img {
        width: 80%;
        height: 80%;
        object-fit: contain; /* Menjaga rasio aspek gambar */
        display: block;
    }

    #content-area {
        flex-grow: 1;
        padding: 1.5rem;
    }

    /* Toggled state: Sidebar muncul, konten digeser / ada overlay */
    #main-layout-wrapper.toggled #sidebar-wrapper {
        transform: translateX(0); /* Sidebar muncul */
    }

    #main-layout-wrapper.toggled #page-content-wrapper::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5); /* Overlay gelap saat sidebar muncul */
        z-index: 1010; /* Di atas konten tapi di bawah sidebar */
    }

    /* Desktop specific behavior for toggled sidebar */
    @media (min-width: 768px) {
        #main-layout-wrapper.toggled #page-content-wrapper {
            margin-left: var(--sidebar-width); /* Geser konten ke kanan saat sidebar muncul */
        }
        #main-layout-wrapper.toggled #page-content-wrapper::before {
            /* Sembunyikan overlay di desktop saat sidebar muncul, karena konten hanya digeser */
            display: none;
        }
    }

    /* Warna ikon dan teks dropdown di navbar menjadi putih */
    #top-navbar-wrapper .ms-auto .btn-link {
        color: #ffffff !important;
    }
    #top-navbar-wrapper .ms-auto .dropdown-menu {
        background-color: #ffffff; /* Latar belakang dropdown menu tetap putih */
        color: #212529; /* Teks dropdown menu tetap gelap */
    }
</style>


</head>
<body>
    <div id="main-layout-wrapper">
        <?php echo $__env->make('partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div id="page-content-wrapper">
            <div id="top-navbar-wrapper">
                <button class="menu-toggle-btn" id="menu-toggle">
                    
                    <img src="<?php echo e(asset('images/logo-pondok .png')); ?>" alt="Logo Pondok" onerror="this.onerror=null;this.src='https://placehold.co/40x40/cccccc/333333?text=Logo';" />
                </button>

                
                <span class="navbar-brand me-auto">
                    <?php if(Auth::check()): ?>
                        <?php if(Auth::user()->hasRole('Admin')): ?>
                            Dashboard Admin
                        <?php elseif(Auth::user()->hasRole('Ustadz')): ?>
                            Dashboard Ustadz
                        <?php elseif(Auth::user()->hasRole('Wali Santri')): ?>
                            Dashboard Wali Santri
                        <?php elseif(Auth::user()->hasRole('Santri')): ?>
                            Dashboard Santri
                        <?php else: ?>
                            Dashboard
                        <?php endif; ?>
                    <?php else: ?>
                        Pesantren App
                    <?php endif; ?>
                </span>

                <div class="ms-auto">
                    <div class="dropdown">
                        <button class="btn btn-link text-decoration-none dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false" style="color: #212529;">
                            <i class="fas fa-user-circle"></i>
                            
                            <?php if(Auth::check()): ?>
                                <?php echo e(Auth::user()->name); ?>

                            <?php else: ?>
                                Tamu
                            <?php endif; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                            <li><a class="dropdown-item" href="<?php echo e(route('profile.edit')); ?>">Profil</a></li> 
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                
                                <a class="dropdown-item" href="#"
                                   onclick="event.preventDefault(); document.getElementById('logout-form-navbar').submit();">
                                    Logout
                                </a>
                                <form id="logout-form-navbar" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                                    <?php echo csrf_field(); ?>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div id="content-area">
                <div class="container-fluid py-4 px-4">
                    <?php echo $__env->yieldContent('content'); ?>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        var el = document.getElementById("main-layout-wrapper");
        var toggleButton = document.getElementById("menu-toggle");
        var sidebar = document.getElementById('sidebar-wrapper');

        toggleButton.onclick = function () {
            el.classList.toggle("toggled");
        };

        document.addEventListener('click', function(event) {
            var isClickInsideSidebar = sidebar.contains(event.target);
            var isClickOnToggleButton = toggleButton.contains(event.target);

            if (!isClickInsideSidebar && !isClickOnToggleButton && el.classList.contains('toggled')) {
                el.classList.remove('toggled');
            }
        });
    </script>

    
    <?php echo $__env->yieldPushContent('scripts'); ?> 


</body>
</html>
<?php /**PATH C:\laragon\www\pesantren-app\resources\views/layouts/app.blade.php ENDPATH**/ ?>