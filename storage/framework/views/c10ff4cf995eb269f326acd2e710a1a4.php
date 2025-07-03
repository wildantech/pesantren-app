<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pondok Pesantren - Beranda</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0F172A; /* Dark Slate Blue */
            color: #E2E8F0; /* Light Gray */
        }
        .hero-section {
            background-image: linear-gradient(to bottom right, rgba(29, 78, 216, 0.7), rgba(17, 24, 39, 0.9)), url('https://placehold.co/1920x1080/1E3A8A/FFFFFF?text=Pondok+Pesantren+FATHUL HUDA'); /* Dark blue gradient overlay on placeholder */
            background-size: cover;
            background-position: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 50% 50%, rgba(255,255,255,0.05) 0%, transparent 70%);
            animation: pulse-light 15s infinite alternate;
            pointer-events: none;
        }

        @keyframes pulse-light {
            0% { transform: scale(1); opacity: 0.05; }
            100% { transform: scale(1.2); opacity: 0.1; }
        }

        /* Custom scrollbar for a cleaner look */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #1A202C;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #4F46E5; /* Indigo-600 */
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #6366F1; /* Indigo-500 */
        }

        /* Keyframe animations for fade-in effect */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-down {
            animation: fadeInDown 0.8s ease-out forwards;
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }
        .delay-600 { animation-delay: 0.6s; }
    </style>
</head>
<body class="antialiased">
    <!-- Navbar -->
    <nav class="bg-gray-900 bg-opacity-80 backdrop-blur-sm p-4 shadow-xl rounded-b-2xl fixed w-full z-50 top-0">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-white text-3xl font-extrabold tracking-wide rounded-lg p-2 transition-colors hover:text-blue-400">FATHUL HUDA</a>
            <div class="space-x-4">
                <a href="<?php echo e(route('login')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-full shadow-lg transition-all duration-300 transform hover:scale-105 hover:shadow-blue-500/50">Login</a>
                <!-- Perubahan di sini: Mengarahkan ke register-wali -->
                <a href="<?php echo e(route('register.wali')); ?>" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-2 px-6 rounded-full shadow-lg transition-all duration-300 transform hover:scale-105 hover:shadow-purple-500/50">Register Wali</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section text-center py-24 md:py-36 lg:py-56 rounded-b-3xl shadow-2xl mx-4 mt-20">
        <div class="container mx-auto px-4 relative z-10">
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-black mb-6 leading-tight tracking-tight animate-fade-in-up">Membentuk Insan Unggul, Berakhlak Qur'ani</h1>
            <p class="text-lg md:text-xl lg:text-2xl mb-10 max-w-4xl mx-auto text-gray-200 animate-fade-in-up delay-200">Menyatukan tradisi dan inovasi untuk melahirkan generasi pemimpin masa depan yang berlandaskan iman dan ilmu.</p>
            <a href="#tentang-kami" class="inline-block bg-gradient-to-r from-yellow-400 to-orange-500 hover:from-yellow-500 hover:to-orange-600 text-gray-900 font-bold py-4 px-10 rounded-full shadow-xl transition-all duration-300 transform hover:scale-105 hover:shadow-yellow-500/50 text-xl animate-fade-in-up delay-400">Jelajahi Sekarang</a>
        </div>
    </header>

    <main class="container mx-auto px-4 py-16">
        <!-- Tentang Kami Section -->
        <section id="tentang-kami" class="bg-gray-800 p-8 md:p-12 rounded-2xl shadow-2xl mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-blue-400 mb-8 text-center">Tentang Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="order-2 md:order-1">
                    <p class="text-gray-300 leading-relaxed text-lg mb-6">Pondok Pesantren FATHUL HUDA   berdiri di atas fondasi nilai-nilai Islam yang kokoh, bertekad mencetak individu yang tidak hanya cakap secara akademis, tetapi juga memiliki integritas moral dan spiritual yang tinggi. Kami percaya bahwa pendidikan adalah kunci untuk membangun peradaban.</p>
                    <p class="text-gray-300 leading-relaxed text-lg">Melalui pendekatan holistik, kami mengintegrasikan kurikulum agama dan umum, memastikan setiap santri mendapatkan bekal yang komprehensif untuk menghadapi dinamika kehidupan modern tanpa kehilangan jati diri keislaman.</p>
                </div>
                <div class="flex justify-center order-1 md:order-2">
                    <img src="https://placehold.co/500x350/2C3E50/E0E0E0?text=Visi+Misi+Pondok" alt="Visi Misi Pondok" class="rounded-xl shadow-lg w-full max-w-lg transform hover:scale-102 transition-transform duration-300">
                </div>
            </div>
        </section>

        <!-- Program Unggulan Section -->
        <section id="program-unggulan" class="bg-gray-800 p-8 md:p-12 rounded-2xl shadow-2xl mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-blue-400 mb-8 text-center">Program Unggulan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-gray-900 p-8 rounded-xl shadow-lg text-center border border-gray-700 hover:border-blue-500 transition-all duration-300 transform hover:-translate-y-2">
                    <div class="text-5xl text-blue-500 mb-4">📖</div>
                    <h3 class="text-2xl font-semibold text-white mb-3">Tahfidz Intensif</h3>
                    <p class="text-gray-400">Program hafalan Al-Qur'an dengan bimbingan khusus dan target capaian yang terukur.</p>
                </div>
                <div class="bg-gray-900 p-8 rounded-xl shadow-lg text-center border border-gray-700 hover:border-green-500 transition-all duration-300 transform hover:-translate-y-2">
                    <div class="text-5xl text-green-500 mb-4">💡</div>
                    <h3 class="text-2xl font-semibold text-white mb-3">Kajian Kitab Kontemporer</h3>
                    <p class="text-gray-400">Mengkaji literatur Islam klasik dan modern untuk pemahaman yang mendalam.</p>
                </div>
                <div class="bg-gray-900 p-8 rounded-xl shadow-lg text-center border border-gray-700 hover:border-purple-500 transition-all duration-300 transform hover:-translate-y-2">
                    <div class="text-5xl text-purple-500 mb-4">🌐</div>
                    <h3 class="text-2xl font-semibold text-white mb-3">Pengembangan Digital</h3>
                    <p class="text-gray-400">Membekali santri dengan keterampilan teknologi dan literasi digital.</p>
                </div>
                <div class="bg-gray-900 p-8 rounded-xl shadow-lg text-center border border-gray-700 hover:border-yellow-500 transition-all duration-300 transform hover:-translate-y-2">
                    <div class="text-5xl text-yellow-500 mb-4">🗣️</div>
                    <h3 class="text-2xl font-semibold text-white mb-3">Bahasa Asing Aktif</h3>
                    <p class="text-gray-400">Pembelajaran intensif Bahasa Arab dan Inggris untuk komunikasi global.</p>
                </div>
                <div class="bg-gray-900 p-8 rounded-xl shadow-lg text-center border border-gray-700 hover:border-red-500 transition-all duration-300 transform hover:-translate-y-2">
                    <div class="text-5xl text-red-500 mb-4">🌱</div>
                    <h3 class="text-2xl font-semibold text-white mb-3">Enterpreneurship</h3>
                    <p class="text-gray-400">Membekali santri dengan jiwa kewirausahaan dan keterampilan praktis.</p>
                </div>
                <div class="bg-gray-900 p-8 rounded-xl shadow-lg text-center border border-gray-700 hover:border-teal-500 transition-all duration-300 transform hover:-translate-y-2">
                    <div class="text-5xl text-teal-500 mb-4">🧘</div>
                    <h3 class="text-2xl font-semibold text-white mb-3">Pembinaan Karakter</h3>
                    <p class="text-gray-400">Fokus pada pembentukan akhlak mulia dan kepribadian Islami yang kuat.</p>
                </div>
            </div>
        </section>

        <!-- Fasilitas Section -->
        <section id="fasilitas" class="bg-gray-800 p-8 md:p-12 rounded-2xl shadow-2xl mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-blue-400 mb-8 text-center">Fasilitas Modern</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="p-6 bg-gray-900 rounded-xl shadow-md border border-gray-700 hover:border-indigo-500 transition-all duration-300">
                    <img src="https://placehold.co/400x250/334155/CBD5E1?text=Masjid+Modern" alt="Masjid Modern" class="rounded-lg mb-4 w-full h-48 object-cover shadow-inner">
                    <h3 class="text-xl font-semibold text-white mb-2">Masjid Berteknologi</h3>
                    <p class="text-gray-400 text-sm">Masjid dengan fasilitas audio-visual modern untuk kajian dan ibadah.</p>
                </div>
                <div class="p-6 bg-gray-900 rounded-xl shadow-md border border-gray-700 hover:border-indigo-500 transition-all duration-300">
                    <img src="https://placehold.co/400x250/334155/CBD5E1?text=Asrama+Nyaman" alt="Asrama Nyaman" class="rounded-lg mb-4 w-full h-48 object-cover shadow-inner">
                    <h3 class="text-xl font-semibold text-white mb-2">Asrama Berkonsep Smart Living</h3>
                    <p class="text-gray-400 text-sm">Asrama yang nyaman dengan akses internet dan lingkungan yang kondusif.</p>
                </div>
                <div class="p-6 bg-gray-900 rounded-xl shadow-md border border-gray-700 hover:border-indigo-500 transition-all duration-300">
                    <img src="https://placehold.co/400x250/334155/CBD5E1?text=Perpustakaan+Digital" alt="Perpustakaan Digital" class="rounded-lg mb-4 w-full h-48 object-cover shadow-inner">
                    <h3 class="text-xl font-semibold text-white mb-2">Perpustakaan Digital & Fisik</h3>
                    <p class="text-gray-400 text-sm">Koleksi buku lengkap dan akses ke sumber daya digital global.</p>
                </div>
                <div class="p-6 bg-gray-900 rounded-xl shadow-md border border-gray-700 hover:border-indigo-500 transition-all duration-300">
                    <img src="https://placehold.co/400x250/334155/CBD5E1?text=Lab+Komputer" alt="Laboratorium Komputer" class="rounded-lg mb-4 w-full h-48 object-cover shadow-inner">
                    <h3 class="text-xl font-semibold text-white mb-2">Laboratorium Komputer Modern</h3>
                    <p class="text-gray-400 text-sm">Fasilitas lengkap untuk pembelajaran coding dan desain grafis.</p>
                </div>
                <div class="p-6 bg-gray-900 rounded-xl shadow-md border border-gray-700 hover:border-indigo-500 transition-all duration-300">
                    <img src="https://placehold.co/400x250/334155/CBD5E1?text=Sport+Center" alt="Sport Center" class="rounded-lg mb-4 w-full h-48 object-cover shadow-inner">
                    <h3 class="text-xl font-semibold text-white mb-2">Sport Center & Rekreasi</h3>
                    <p class="text-gray-400 text-sm">Area olahraga indoor/outdoor dan ruang rekreasi santri.</p>
                </div>
                <div class="p-6 bg-gray-900 rounded-xl shadow-md border border-gray-700 hover:border-indigo-500 transition-all duration-300">
                    <img src="https://placehold.co/400x250/334155/CBD5E1?text=Klinik+Kesehatan" alt="Klinik Kesehatan" class="rounded-lg mb-4 w-full h-48 object-cover shadow-inner">
                    <h3 class="text-xl font-semibold text-white mb-2">Klinik Kesehatan Terpadu</h3>
                    <p class="text-gray-400 text-sm">Layanan kesehatan dasar dengan tenaga medis profesional.</p>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-10 rounded-t-3xl mx-4 mb-4 shadow-inner">
        <div class="container mx-auto text-center px-4">
            <p class="text-lg font-semibold mb-2">Pondok Pesantren FATHUL HUDA</p>
            <p>&copy; <?php echo e(date('Y')); ?> Hak Cipta Dilindungi Undang-Undang.</p>
            <p class="text-sm mt-2">Jl. Inovasi No. 456, Cyber City, Digital Land, Indonesia</p>
            <div class="flex justify-center space-x-6 mt-4">
                <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">Facebook</a>
                <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">Instagram</a>
                <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">YouTube</a>
            </div>
        </div>
    </footer>
</body>
</html>
<?php /**PATH C:\laragon\www\pesantren-app\resources\views/welcome.blade.php ENDPATH**/ ?>