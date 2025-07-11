<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Wali - Pondok Pesantren FATHUL HUDA</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter (default) dan Amiri (untuk sentuhan Arab) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #008080; /* Latar belakang hijau toska gelap, sama dengan tombol */
            color: #374151; /* Warna teks default gelap */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 1rem;
        }
        .register-card {
            background-color: #ffffff; /* Latar belakang putih, konsisten dengan welcome container */
            border: 1px solid #e2e8f0; /* Border tipis */
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 4px 10px -2px rgba(0, 0, 0, 0.06); /* Shadow konsisten */
            position: relative;
            overflow: hidden;
            border-radius: 1.5rem; /* Sudut lebih membulat */
            z-index: 10; /* Pastikan di atas pseudo-element */
        }
        .register-card::before {
            content: '';
            position: absolute;
            top: -20%;
            left: -20%;
            width: 140%;
            height: 140%;
            background: radial-gradient(circle at center, rgba(0, 128, 128, 0.1) 0%, transparent 70%); /* Hijau toska gelap */
            animation: rotate-gradient 25s linear infinite reverse;
            pointer-events: none;
            z-index: 0;
        }

        @keyframes rotate-gradient {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Warna kustom sesuai gambar yang dilampirkan (hijau toska gelap) */
        .bg-custom-teal { background-color: #008080; } /* Warna hijau toska gelap */
        .text-custom-teal { color: #008080; }
        .hover\:bg-custom-teal-darker:hover { background-color: #006666; } /* Hover state untuk hijau toska gelap */

        .input-field {
            background-color: #ffffff; /* Input background putih */
            border: 1px solid #d1d5db; /* Input border abu-abu muda */
            color: #374151; /* Warna teks input gelap */
            transition: all 0.3s ease;
            border-radius: 0.75rem; /* Sudut membulat */
            padding: 0.75rem 1rem; /* Padding konsisten */
        }
        .input-field:focus {
            border-color: #008080; /* Hijau toska gelap pada fokus */
            box-shadow: 0 0 0 3px rgba(0, 128, 128, 0.2); /* Soft hijau toska gelap shadow pada fokus */
            outline: none;
        }
        .btn-primary {
            background-color: #008080; /* Hijau toska gelap */
            color: #ffffff;
            font-weight: 600;
            border-radius: 0.5rem; /* Lebih membulat */
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-primary:hover {
            background-color: #006666; /* Hijau toska lebih gelap saat hover */
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(0, 128, 128, 0.4); /* Shadow teal pada hover */
        }
        .link-text {
            color: #008080; /* Hijau toska gelap */
            transition: color 0.3s ease;
            font-weight: 600; /* Lebih tebal */
        }
        .link-text:hover {
            color: #006666; /* Hijau toska lebih gelap saat hover */
        }
        .amiri-font {
            font-family: 'Amiri', serif;
        }
    </style>
</head>
<body>
    <div class="register-card w-full max-w-md p-8 rounded-2xl relative">
        <div class="text-center mb-8">
            <img src="{{ asset('images/rapor/logokiri.png') }}" alt="Logo Pondok" class="mx-auto h-20 w-20 object-contain rounded-full mb-4">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-2 amiri-font">تسجيل ولي الأمر</h2>
            <p class="text-gray-600 text-lg">Lengkapi data diri Anda sebagai wali santri</p>
        </div>

        <form method="POST" action="{{ route('register.wali') }}">
            @csrf

            <!-- Nama Wali -->
            <div class="mb-6">
                <label for="nama_wali" class="block text-gray-700 text-sm font-semibold mb-2">Nama Wali</label>
                <input id="nama_wali" type="text" class="input-field w-full px-4 py-3 rounded-lg focus:ring-custom-teal" name="nama_wali" value="{{ old('nama_wali') }}" required autocomplete="name" autofocus placeholder="Nama Lengkap Anda">
                @error('nama_wali')
                    <span class="text-red-500 text-sm mt-2 block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Hubungan dengan Santri -->
            <div class="mb-6">
                <label for="hubungan_dengan_santri" class="block text-gray-700 text-sm font-semibold mb-2">Hubungan dengan Santri</label>
                <select id="hubungan_dengan_santri" name="hubungan_dengan_santri" class="input-field w-full px-4 py-3 rounded-lg focus:ring-custom-teal" required>
                    <option value="">Pilih Hubungan</option>
                    <option value="Ayah" {{ old('hubungan_dengan_santri') == 'Ayah' ? 'selected' : '' }}>Ayah</option>
                    <option value="Ibu" {{ old('hubungan_dengan_santri') == 'Ibu' ? 'selected' : '' }}>Ibu</option>
                    <option value="Kakek" {{ old('hubungan_dengan_santri') == 'Kakek' ? 'selected' : '' }}>Kakek</option>
                    <option value="Nenek" {{ old('hubungan_dengan_santri') == 'Nenek' ? 'selected' : '' }}>Nenek</option>
                    <option value="Paman" {{ old('hubungan_dengan_santri') == 'Paman' ? 'selected' : '' }}>Paman</option>
                    <option value="Bibi" {{ old('hubungan_dengan_santri') == 'Bibi' ? 'selected' : '' }}>Bibi</option>
                    <option value="Wali Lain" {{ old('hubungan_dengan_santri') == 'Wali Lain' ? 'selected' : '' }}>Wali Lain</option>
                </select>
                @error('hubungan_dengan_santri')
                    <span class="text-red-500 text-sm mt-2 block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- No. HP Wali -->
            <div class="mb-6">
                <label for="no_hp_wali" class="block text-gray-700 text-sm font-semibold mb-2">No. HP Wali</label>
                <input id="no_hp_wali" type="tel" class="input-field w-full px-4 py-3 rounded-lg focus:ring-custom-teal" name="no_hp_wali" value="{{ old('no_hp_wali') }}" required placeholder="Contoh: 081234567890">
                @error('no_hp_wali')
                    <span class="text-red-500 text-sm mt-2 block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Alamat Wali -->
            <div class="mb-6">
                <label for="alamat_wali" class="block text-gray-700 text-sm font-semibold mb-2">Alamat Wali</label>
                <textarea id="alamat_wali" class="input-field w-full px-4 py-3 rounded-lg focus:ring-custom-teal" name="alamat_wali" rows="3" placeholder="Alamat lengkap Anda">{{ old('alamat_wali') }}</textarea>
                @error('alamat_wali')
                    <span class="text-red-500 text-sm mt-2 block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Email Wali -->
            <div class="mb-6">
                <label for="email_wali" class="block text-gray-700 text-sm font-semibold mb-2">Email Wali</label>
                <input id="email_wali" type="email" class="input-field w-full px-4 py-3 rounded-lg focus:ring-custom-teal" name="email_wali" value="{{ old('email_wali') }}" required autocomplete="email" placeholder="your@example.com">
                @error('email_wali')
                    <span class="text-red-500 text-sm mt-2 block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Password Wali -->
            <div class="mb-6">
                <label for="password_wali" class="block text-gray-700 text-sm font-semibold mb-2">Password</label>
                <input id="password_wali" type="password" class="input-field w-full px-4 py-3 rounded-lg focus:ring-custom-teal" name="password_wali" required autocomplete="new-password" placeholder="••••••••">
                @error('password_wali')
                    <span class="text-red-500 text-sm mt-2 block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Konfirmasi Password Wali -->
            <div class="mb-6">
                <label for="password_wali-confirm" class="block text-gray-700 text-sm font-semibold mb-2">Konfirmasi Password</label>
                <input id="password_wali-confirm" type="password" class="input-field w-full px-4 py-3 rounded-lg focus:ring-custom-teal" name="password_wali_confirmation" required autocomplete="new-password" placeholder="••••••••">
            </div>

            <!-- NISN Anak -->
            <div class="mb-6">
                <label for="nisn_anak" class="block text-gray-700 text-sm font-semibold mb-2">NIS Santri</label>
                <input id="nisn_anak" type="text" class="input-field w-full px-4 py-3 rounded-lg focus:ring-custom-teal" name="nisn_anak" value="{{ old('nisn_anak') }}" required placeholder="Nomor Induk Siswa Nasional Anak">
                @error('nisn_anak')
                    <span class="text-red-500 text-sm mt-2 block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-6">
                <button type="submit" class="btn-primary w-full text-white font-bold py-3 px-4 rounded-lg shadow-lg hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-custom-teal focus:ring-opacity-50">
                    Daftar Sekarang
                </button>
            </div>
        </form>

        <div class="text-center text-gray-600 text-sm">
            Sudah punya akun? <a href="{{ route('login') }}" class="link-text font-medium">Login di sini</a>
        </div>
    </div>
</body>
</html>
