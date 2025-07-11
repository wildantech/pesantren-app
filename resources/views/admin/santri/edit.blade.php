@extends('layouts.tailwind')

@section('title', 'Edit Data Santri')

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Edit Data Santri: {{ $santri->nama_lengkap }}</h1>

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

        <form action="{{ route('admin.santri.update', $santri->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT') {{-- Penting untuk metode UPDATE --}}

            <div class="mb-4">
                <label for="nisn" class="block text-gray-700 text-sm font-bold mb-2">NISN</label>
                <input type="text" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nisn') border-red-500 @enderror" id="nisn" name="nisn" value="{{ old('nisn', $santri->nisn) }}" required>
                @error('nisn') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="nama_lengkap" class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                <input type="text" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_lengkap') border-red-500 @enderror" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $santri->nama_lengkap) }}" required>
                @error('nama_lengkap') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="nama_panggilan" class="block text-gray-700 text-sm font-bold mb-2">Nama Panggilan</label>
                <input type="text" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_panggilan') border-red-500 @enderror" id="nama_panggilan" name="nama_panggilan" value="{{ old('nama_panggilan', $santri->nama_panggilan) }}">
                @error('nama_panggilan') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="tempat_lahir" class="block text-gray-700 text-sm font-bold mb-2">Tempat Lahir</label>
                <input type="text" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tempat_lahir') border-red-500 @enderror" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $santri->tempat_lahir) }}" required>
                @error('tempat_lahir') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="tanggal_lahir" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Lahir</label>
                <input type="date" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal_lahir') border-red-500 @enderror" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $santri->tanggal_lahir ? $santri->tanggal_lahir->format('Y-m-d') : '') }}" required>
                @error('tanggal_lahir') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="jenis_kelamin" class="block text-gray-700 text-sm font-bold mb-2">Jenis Kelamin</label>
                <select class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jenis_kelamin') border-red-500 @enderror" id="jenis_kelamin" name="jenis_kelamin" required>
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin', $santri->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin', $santri->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="agama" class="block text-gray-700 text-sm font-bold mb-2">Agama</label>
                <input type="text" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('agama') border-red-500 @enderror" id="agama" name="agama" value="{{ old('agama', $santri->agama) }}" required>
                @error('agama') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="alamat" class="block text-gray-700 text-sm font-bold mb-2">Alamat</label>
                <textarea class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('alamat') border-red-500 @enderror" id="alamat" name="alamat" rows="3" required>{{ old('alamat', $santri->alamat) }}</textarea>
                @error('alamat') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="no_hp_santri" class="block text-gray-700 text-sm font-bold mb-2">Nomor HP Santri</label>
                <input type="text" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('no_hp_santri') border-red-500 @enderror" id="no_hp_santri" name="no_hp_santri" value="{{ old('no_hp_santri', $santri->no_hp_santri) }}">
                @error('no_hp_santri') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="angkatan_masuk" class="block text-gray-700 text-sm font-bold mb-2">Angkatan Masuk</label>
                <input type="text" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('angkatan_masuk') border-red-500 @enderror" id="angkatan_masuk" name="angkatan_masuk" value="{{ old('angkatan_masuk', $santri->angkatan_masuk) }}" required>
                @error('angkatan_masuk') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="status_aktif" class="block text-gray-700 text-sm font-bold mb-2">Status Aktif</label>
                <select class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('status_aktif') border-red-500 @enderror" id="status_aktif" name="status_aktif" required>
                    <option value="Aktif" {{ old('status_aktif', $santri->status_aktif) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Non-aktif" {{ old('status_aktif', $santri->status_aktif) == 'Non-aktif' ? 'selected' : '' }}>Non-aktif</option>
                    <option value="Lulus" {{ old('status_aktif', $santri->status_aktif) == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                    <option value="Dikeluarkan" {{ old('status_aktif', $santri->status_aktif) == 'Dikeluarkan' ? 'selected' : '' }}>Dikeluarkan</option>
                </select>
                @error('status_aktif') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="kelas_id" class="block text-gray-700 text-sm font-bold mb-2">Kelas</label>
                <select class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kelas_id') border-red-500 @enderror" id="kelas_id" name="kelas_id">
                    <option value="">Pilih Kelas</option>
                    @foreach ($kelas as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id', $santri->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
                @error('kelas_id') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="asrama_id" class="block text-gray-700 text-sm font-bold mb-2">Asrama</label>
                <select class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('asrama_id') border-red-500 @enderror" id="asrama_id" name="asrama_id">
                    <option value="">Pilih Asrama</option>
                    @foreach ($asrama as $a)
                        <option value="{{ $a->id }}" {{ old('asrama_id', $santri->asrama_id) == $a->id ? 'selected' : '' }}>{{ $a->nama_asrama }}</option>
                    @endforeach
                </select>
                @error('asrama_id') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-6">
                <label for="foto_profil" class="block text-gray-700 text-sm font-bold mb-2">Foto Profil (Biarkan kosong jika tidak ingin mengubah)</label>
                <input type="file" class="block w-full text-gray-700 border border-gray-300 rounded-lg cursor-pointer bg-white focus:outline-none file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 @error('foto_profil') border-red-500 @enderror" id="foto_profil" name="foto_profil" accept="image/*">
                @if ($santri->foto_profil)
                    <img src="{{ asset('storage/' . $santri->foto_profil) }}" alt="Foto Profil" class="mt-4 max-w-[150px] h-auto rounded-md shadow-sm">
                @endif
                @error('foto_profil') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-center justify-end space-x-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-300 ease-in-out transform hover:scale-105">Update Santri</button>
                <a href="{{ route('admin.santri.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-3 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-300 ease-in-out transform hover:scale-105">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection