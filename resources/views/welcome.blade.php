<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di Pondok Pesantren Fathul Huda</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter (default) dan Amiri (untuk sentuhan Arab) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff; /* Latar belakang putih */
            margin: 0;
            padding: 0;
        }
        .amiri-font {
            font-family: 'Amiri', serif;
        }
        /* Warna kustom sesuai gambar yang dilampirkan (hijau toska gelap) */
        .bg-custom-teal { background-color: #008080; } /* Warna hijau toska gelap */
        .text-custom-teal { color: #008080; }
        .hover\:bg-custom-teal-darker:hover { background-color: #006666; } /* Hover state untuk hijau toska gelap */

        .header-main {
            padding: 1rem 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .hero-section {
            background-image: url('https://placehold.co/1920x600/008080/ffffff?text=Pondok+Fathul+Huda+Building'); /* Gambar latar belakang hero dengan warna baru */
            background-size: cover;
            background-position: center;
            height: 500px; /* Tinggi hero section */
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
            position: relative;
        }
        .hero-overlay {
            background-color: rgba(0,0,0,0.4); /* Overlay gelap untuk teks */
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 2rem;
            text-align: center;
        }
        .content-section {
            background-color: #ffffff;
            padding: 3rem 0; /* Padding vertikal untuk section */
            max-width: 1200px; /* Lebar konten lebih besar */
            width: 100%;
            margin: 2rem auto; /* Margin atas dan bawah untuk memisahkan dari hero */
        }
        .section-heading {
            color: #1a202c;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: left; /* Heading rata kiri */
            padding-left: 1rem; /* Padding kiri untuk teks */
        }
        .section-subheading {
            color: #4a5568;
            font-size: 1.125rem; /* text-lg */
            margin-bottom: 2rem;
            text-align: left;
            padding-left: 1rem;
        }
        .news-item {
            background-color: #ffffff; /* Latar belakang putih */
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            overflow: hidden; /* Pastikan gambar tidak keluar dari sudut membulat */
            transition: transform 0.2s ease-in-out;
        }
        .news-item:hover {
            transform: translateY(-5px);
        }
        .news-item img {
            width: 100%;
            height: 200px; /* Tinggi gambar berita */
            object-fit: cover;
        }
        .news-content {
            padding: 1.5rem;
        }
        .btn-primary-custom {
            background-color: #008080; /* Hijau toska gelap */
            color: #ffffff;
            font-weight: 600;
            border-radius: 0.5rem;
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
        .btn-secondary-custom {
            background-color: #4c51bf; /* Ungu gelap (tetap sebagai pembeda) */
            color: #ffffff;
            font-weight: 600;
            border-radius: 0.5rem;
            padding: 0.75rem 1.5rem;
            transition: background-color 0.3s ease, transform 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-secondary-custom:hover {
            background-color: #434190; /* Ungu lebih gelap saat hover */
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    {{-- Main Header / Navigation Bar --}}
    <header class="header-main bg-custom-teal"> {{-- Menggunakan warna hijau toska gelap --}}
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center">
                <img src="{{ asset('images/rapor/logokiri.png') }}" alt="Logo Pondok" class="h-10 w-10 object-contain rounded-full mr-3">
                <a href="/" class="text-white text-2xl font-bold">PONDOK FATHUL HUDA</a>
            </div>
            <nav class="hidden md:block">
                <ul class="flex space-x-6">
                    <li><a href="#" class="text-white hover:text-gray-200 transition font-semibold">Beranda</a></li>
                    <li><a href="#" class="text-white hover:text-gray-200 transition font-semibold">Tentang Kami</a></li>
                    <li><a href="#" class="text-white hover:text-gray-200 transition font-semibold">Program</a></li>
                    <li><a href="#" class="text-white hover:text-gray-200 transition font-semibold">Fasilitas</a></li>
                    <li><a href="#" class="text-white hover:text-gray-200 transition font-semibold">Berita & Kegiatan</a></li>
                    <li><a href="#" class="text-white hover:text-gray-200 transition font-semibold">Kontak</a></li>
                </ul>
            </nav>
            <div class="flex items-center space-x-4">
                <button class="text-white text-lg md:hidden"><i class="fas fa-bars"></i></button> {{-- Mobile menu icon --}}
                <a href="#" class="text-white text-lg hidden md:block"><i class="fas fa-search"></i></a>
                {{-- Tombol Masuk dan Daftar --}}
                <a href="{{ route('login') }}" class="bg-white text-custom-teal px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition duration-300 ease-in-out">
                    Masuk
                </a>
                <a href="{{ route('register.wali') }}" class="bg-white text-custom-teal px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition duration-300 ease-in-out">
                    Daftar Wali
                </a>
            </div>
        </div>
    </header>

    {{-- Hero Section --}}
    <section class="hero-section">
        <div class="hero-overlay">
            <h1 class="text-5xl md:text-6xl font-extrabold mb-4 amiri-font">بوابة العلم والإيمان</h1>
            <p class="text-xl md:text-2xl font-semibold mb-6">Pondok Pesantren Fathul Huda: Membangun Generasi Unggul Berakhlak Mulia</p>
            <div class="flex flex-col md:flex-row items-center justify-center space-y-6 md:space-y-0 md:space-x-12 mt-8">
                <img src="https://placehold.co/200x250/cccccc/000000?text=Tokoh+Pondok" alt="Tokoh Pondok" class="rounded-lg shadow-lg h-64 w-auto object-cover">
                <p class="text-lg leading-relaxed max-w-xl text-left">
                    "Pondok Pesantren Fathul Huda adalah lembaga pendidikan Islam terpadu yang berlokasi di Balikpapan, Kalimantan Timur. Kami berkomitmen untuk mencetak generasi muslim yang berakhlak mulia, berilmu amaliah, dan mandiri, siap menghadapi tantangan global dengan bekal keimanan yang kokoh."
                </p>
            </div>
        </div>
    </section>

    {{-- Content Sections --}}
    <div class="content-section mx-auto px-4">
        {{-- About Pondok Section --}}
        <div class="mb-16">
            <h3 class="text-3xl section-heading amiri-font">عن المعهد</h3>
            <p class="text-gray-700 leading-relaxed text-lg mb-4">
                Pondok Pesantren Fathul Huda adalah lembaga pendidikan Islam terpadu yang berlokasi di Balikpapan, Kalimantan Timur. Kami berkomitmen untuk mencetak generasi muslim yang berakhlak mulia, berilmu amaliah, dan mandiri, siap menghadapi tantangan global dengan bekal keimanan yang kokoh.
            </p>
            <p class="text-gray-700 leading-relaxed text-lg">
                Dengan kurikulum yang komprehensif, mulai dari studi Al-Qur'an dan Hadits, Fiqih, Bahasa Arab, hingga ilmu pengetahuan umum, kami berupaya mengembangkan potensi santri secara holistik. Lingkungan pondok yang kondusif mendukung proses belajar mengajar yang efektif dan pembentukan karakter Islami.
            </p>
        </div>

        {{-- Visi & Misi Section --}}
        <div class="mb-16">
            <h3 class="text-3xl section-heading amiri-font">رؤيتنا ورسالتنا</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
                <div class="bg-white p-6 rounded-lg">
                    <h4 class="text-2xl font-bold text-gray-800 mb-3 amiri-font">الرؤية (Visi)</h4>
                    <p class="text-gray-700 leading-relaxed">
                        Menjadi pusat pendidikan Islam terkemuka yang melahirkan ulama, pemimpin, dan cendekiawan muslim yang berintegritas, berdaya saing global, dan berkontribusi positif bagi masyarakat.
                    </p>
                </div>
                <div class="bg-white p-6 rounded-lg">
                    <h4 class="text-2xl font-bold text-gray-800 mb-3 amiri-font">الرسالة (Misi)</h4>
                    <ul class="list-disc list-inside text-gray-700 leading-relaxed space-y-2">
                        <li>Menyelenggarakan pendidikan agama dan umum yang berkualitas tinggi.</li>
                        <li>Mengembangkan potensi intelektual, spiritual, dan keterampilan santri.</li>
                        <li>Menanamkan nilai-nilai Islam Ahlusunnah wal Jama'ah dalam setiap aspek kehidupan.</li>
                        <li>Menciptakan lingkungan belajar yang kondusif, aman, dan inspiratif.</li>
                        <li>Membekali santri dengan kemandirian dan jiwa kepemimpinan.</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Latest Activities/News Section --}}
        <div class="mb-16">
            <h3 class="text-3xl section-heading amiri-font">أحدث الأنشطة والأخبار</h3>
            <p class="section-subheading">Ikuti perkembangan terbaru dan kegiatan seru di Pondok Fathul Huda.</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                {{-- Contoh Berita/Kegiatan 1 --}}
                <div class="news-item">
                    <img src="https://placehold.co/400x250/008080/ffffff?text=Kegiatan+1" alt="Kegiatan Pondok 1">
                    <div class="news-content">
                        <h4 class="text-xl font-bold text-gray-800 mb-2">Peringatan Maulid Nabi Muhammad SAW</h4>
                        <p class="text-gray-600 text-sm mb-3">20 Rabiul Awal 1446 H</p>
                        <p class="text-gray-700 text-base leading-relaxed mb-4">
                            Acara peringatan Maulid Nabi berlangsung meriah dengan tausiyah, sholawat, dan santunan anak yatim.
                        </p>
                        <a href="#" class="text-custom-teal hover:bg-custom-teal-darker transition text-sm font-semibold inline-block">Baca Selengkapnya &rarr;</a>
                    </div>
                </div>
                {{-- Contoh Berita/Kegiatan 2 --}}
                <div class="news-item">
                    <img src="https://placehold.co/400x250/006666/ffffff?text=Kegiatan+2" alt="Kegiatan Pondok 2">
                    <div class="news-content">
                        <h4 class="text-xl font-bold text-gray-800 mb-2">Lomba Tahfidz Antar Santri</h4>
                        <p class="text-gray-600 text-sm mb-3">15 Muharram 1446 H</p>
                        <p class="text-gray-700 text-base leading-relaxed mb-4">
                            Kompetisi hafalan Al-Qur'an tahunan berjalan sukses, menunjukkan semangat santri dalam menghafal.
                        </p>
                        <a href="#" class="text-custom-teal hover:bg-custom-teal-darker transition text-sm font-semibold inline-block">Baca Selengkapnya &rarr;</a>
                    </div>
                </div>
                {{-- Contoh Berita/Kegiatan 3 --}}
                <div class="news-item">
                    <img src="https://placehold.co/400x250/008080/ffffff?text=Berita+Pondok" alt="Berita Pondok 1">
                    <div class="news-content">
                        <h4 class="text-xl font-bold text-gray-800 mb-2">Pembangunan Gedung Baru Asrama Putri</h4>
                        <p class="text-gray-600 text-sm mb-3">01 Safar 1446 H</p>
                        <p class="text-gray-700 text-base leading-relaxed mb-4">
                            Progress pembangunan asrama putri mencapai 70%, diharapkan selesai akhir tahun ini.
                        </p>
                        <a href="#" class="text-custom-teal hover:bg-custom-teal-darker transition text-sm font-semibold inline-block">Baca Selengkapnya &rarr;</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Contact Us Section --}}
        <div class="mb-16">
            <h3 class="text-3xl section-heading amiri-font">اتصل بنا</h3>
            <p class="section-subheading">Kami siap membantu Anda. Jangan ragu untuk menghubungi kami.</p>
            <div class="text-gray-700 leading-relaxed mt-8 text-lg">
                <p class="mb-2 flex items-center"><i class="fas fa-map-marker-alt mr-3 text-custom-teal"></i> <strong>Alamat:</strong> Jl. Contoh No. 123, Desa Damai, Kota Balikpapan, Kalimantan Timur</p>
                <p class="mb-2 flex items-center"><i class="fas fa-envelope mr-3 text-custom-teal"></i> <strong>Email:</strong> info@fathulhuda.ponpes.id</p>
                <p class="mb-2 flex items-center"><i class="fas fa-phone mr-3 text-custom-teal"></i> <strong>Telepon:</strong> (021) 12345678</p>
                <p class="mt-4">
                    Untuk informasi lebih lanjut atau pendaftaran, silakan hubungi kami melalui kontak di atas.
                </p>
            </div>
        </div>

        {{-- Login/Register Buttons (di bagian bawah konten) --}}
        <div class="space-y-4 pt-8 border-t border-gray-200">
            <a href="{{ route('login') }}" class="block w-full btn-primary-custom">
                Masuk ke Sistem
            </a>
            <a href="{{ route('register') }}" class="block w-full btn-secondary-custom">
                Daftar Akun Baru
            </a>
        </div>
    </div>
</body>
</html>
