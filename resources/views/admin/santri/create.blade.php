<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tambah Santri Baru')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen py-8">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-lg">
            <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Tambah Santri Baru</h1>

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-md mb-4" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md mb-4" role="alert">
                    <strong class="font-bold">Terjadi kesalahan!</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.santri.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <fieldset class="border border-gray-300 p-6 rounded-lg shadow-sm">
                    <legend class="text-lg font-semibold text-gray-700 px-2 ml-4">Informasi Profil Santri</legend>
                    <p class="text-sm text-gray-600 mb-4">Ini adalah detail pribadi dan akademik santri.</p>

                    <div class="mb-4">
                        <label for="nisn" class="block text-gray-700 text-sm font-bold mb-2">NISN</label>
                        <input type="text" name="nisn" id="nisn" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nisn') border-red-500 @enderror" value="{{ old('nisn', $newNisn) }}" readonly required>
                        @error('nisn') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="nama_lengkap" class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap Santri</label>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_lengkap') border-red-500 @enderror" value="{{ old('nama_lengkap') }}" required>
                        @error('nama_lengkap') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="nama_panggilan" class="block text-gray-700 text-sm font-bold mb-2">Nama Panggilan</label>
                        <input type="text" name="nama_panggilan" id="nama_panggilan" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_panggilan') border-red-500 @enderror" value="{{ old('nama_panggilan') }}">
                        @error('nama_panggilan') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email Santri</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror"
                            required>
                        @error('email')
                            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="tempat_lahir" class="block text-gray-700 text-sm font-bold mb-2">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tempat_lahir') border-red-500 @enderror" value="{{ old('tempat_lahir') }}" required>
                        @error('tempat_lahir') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="tanggal_lahir" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal_lahir') border-red-500 @enderror" value="{{ old('tanggal_lahir') }}" required>
                        @error('tanggal_lahir') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="jenis_kelamin" class="block text-gray-700 text-sm font-bold mb-2">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jenis_kelamin') border-red-500 @enderror" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="agama" class="block text-gray-700 text-sm font-bold mb-2">Agama</label>
                        <input type="text" name="agama" id="agama"
                               class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight bg-gray-100"
                               value="Islam" readonly>
                    </div>
                    <div class="mb-4">
                        <label for="alamat" class="block text-gray-700 text-sm font-bold mb-2">Alamat</label>
                        <textarea name="alamat" id="alamat" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('alamat') border-red-500 @enderror" rows="3" required>{{ old('alamat') }}</textarea>
                        @error('alamat') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="no_hp_santri" class="block text-gray-700 text-sm font-bold mb-2">No. HP Santri</label>
                        <input type="text" name="no_hp_santri" id="no_hp_santri" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('no_hp_santri') border-red-500 @enderror" value="{{ old('no_hp_santri') }}">
                        @error('no_hp_santri') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="angkatan_masuk" class="block text-gray-700 text-sm font-bold mb-2">Angkatan Masuk</label>
                        <select name="angkatan_masuk" id="angkatan_masuk" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('angkatan_masuk') border-red-500 @enderror" required>
                            <option value="">Pilih Tahun</option>
                            @for($tahun = 2020; $tahun <= date('Y') + 5; $tahun++) {{-- Sesuaikan rentang tahun --}}
                                <option value="{{ $tahun }}" {{ old('angkatan_masuk') == $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                            @endfor
                        </select>
                        @error('angkatan_masuk') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="status_aktif" class="block text-gray-700 text-sm font-bold mb-2">Status Aktif</label>
                        <select name="status_aktif" id="status_aktif" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('status_aktif') border-red-500 @enderror" required>
                            <option value="Aktif" {{ old('status_aktif', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option> {{-- Default to Aktif --}}
                            <option value="Non-aktif" {{ old('status_aktif') == 'Non-aktif' ? 'selected' : '' }}>Non-aktif</option>
                            <option value="Lulus" {{ old('status_aktif') == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                            <option value="Dikeluarkan" {{ old('status_aktif') == 'Dikeluarkan' ? 'selected' : '' }}>Dikeluarkan</option>
                        </select>
                        @error('status_aktif') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="kelas_id" class="block text-gray-700 text-sm font-bold mb-2">Kelas</label>
                        <select name="kelas_id" id="kelas_id" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kelas_id') border-red-500 @enderror">
                            <option value="">Pilih Kelas</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                        @error('kelas_id') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="asrama_id" class="block text-gray-700 text-sm font-bold mb-2">Asrama</label>
                        <select name="asrama_id" id="asrama_id" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('asrama_id') border-red-500 @enderror">
                            <option value="">Pilih Asrama</option>
                            @foreach($asrama as $a)
                                <option value="{{ $a->id }}" {{ old('asrama_id') == $a->id ? 'selected' : '' }}>{{ $a->nama_asrama }}</option>
                            @endforeach
                        </select>
                        @error('asrama_id') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="foto_profil" class="block text-gray-700 text-sm font-bold mb-2">Foto Profil</label>
                        <input type="file" name="foto_profil" id="foto_profil" class="block w-full text-gray-700 border border-gray-300 rounded-lg cursor-pointer bg-white focus:outline-none file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 @error('foto_profil') border-red-500 @enderror">
                        @error('foto_profil') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
                    </div>
                </fieldset>

                <div class="flex items-center justify-end space-x-4">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-300 ease-in-out transform hover:scale-105">Simpan Santri & Buat Akun</button>
                    <a href="{{ route('admin.santri.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-3 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-300 ease-in-out transform hover:scale-105">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>