{{-- resources/views/admin/santri/edit.blade.php --}}

@extends('layouts.tailwind') {{-- Pastikan ini sesuai dengan layout utama Anda --}}

@section('title', 'Edit Data Santri')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-4xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Edit Data Santri</h1>

    @if ($errors->any())
        <div class="mb-6 px-4 py-3 bg-red-100 border border-red-400 text-red-700 rounded relative">
            <strong class="font-bold">Terjadi kesalahan!</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form untuk Update Santri --}}
    <form action="{{ route('admin.santri.update', $santri->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') {{-- Penting: Gunakan method PUT untuk update --}}

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Kolom Kiri --}}
            <div>
                <div class="mb-4">
                    <label for="nisn" class="block text-gray-700 text-sm font-bold mb-2">NISN</label>
                    <input type="text" id="nisn" name="nisn" value="{{ old('nisn', $santri->nisn) }}"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('nisn') border-red-500 @enderror" readonly>
                    @error('nisn')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label for="nama_lengkap" class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $santri->nama_lengkap) }}"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('nama_lengkap') border-red-500 @enderror" required>
                    @error('nama_lengkap')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label for="nama_panggilan" class="block text-gray-700 text-sm font-bold mb-2">Nama Panggilan</label>
                    <input type="text" id="nama_panggilan" name="nama_panggilan" value="{{ old('nama_panggilan', $santri->nama_panggilan) }}"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('nama_panggilan') border-red-500 @enderror">
                    @error('nama_panggilan')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label for="tempat_lahir" class="block text-gray-700 text-sm font-bold mb-2">Tempat Lahir</label>
                    <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $santri->tempat_lahir) }}"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('tempat_lahir') border-red-500 @enderror" required>
                    @error('tempat_lahir')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label for="tanggal_lahir" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $santri->tanggal_lahir ? \Carbon\Carbon::parse($santri->tanggal_lahir)->format('Y-m-d') : '') }}"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('tanggal_lahir') border-red-500 @enderror" required>
                    @error('tanggal_lahir')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label for="jenis_kelamin" class="block text-gray-700 text-sm font-bold mb-2">Jenis Kelamin</label>
                    <select id="jenis_kelamin" name="jenis_kelamin"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('jenis_kelamin') border-red-500 @enderror" required>
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin', $santri->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $santri->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label for="agama" class="block text-gray-700 text-sm font-bold mb-2">Agama</label>
                    <input type="text" id="agama" name="agama" value="{{ old('agama', $santri->agama) }}"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('agama') border-red-500 @enderror" required>
                    @error('agama')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Kolom Kanan --}}
            <div>
                <div class="mb-4">
                    <label for="alamat" class="block text-gray-700 text-sm font-bold mb-2">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3"
                              class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('alamat') border-red-500 @enderror" required>{{ old('alamat', $santri->alamat) }}</textarea>
                    @error('alamat')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label for="no_hp_santri" class="block text-gray-700 text-sm font-bold mb-2">Nomor HP Santri</label>
                    <input type="text" id="no_hp_santri" name="no_hp_santri" value="{{ old('no_hp_santri', $santri->no_hp_santri) }}"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('no_hp_santri') border-red-500 @enderror" required>
                    @error('no_hp_santri')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label for="angkatan_masuk" class="block text-gray-700 text-sm font-bold mb-2">Angkatan Masuk</label>
                    <input type="text" id="angkatan_masuk" name="angkatan_masuk" value="{{ old('angkatan_masuk', $santri->angkatan_masuk) }}"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('angkatan_masuk') border-red-500 @enderror" required>
                    @error('angkatan_masuk')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label for="status_aktif" class="block text-gray-700 text-sm font-bold mb-2">Status Aktif</label>
                    <select id="status_aktif" name="status_aktif"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('status_aktif') border-red-500 @enderror" required>
                        <option value="Aktif" {{ old('status_aktif', $santri->status_aktif) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Non-aktif" {{ old('status_aktif', $santri->status_aktif) == 'Non-aktif' ? 'selected' : '' }}>Non-aktif</option>
                        <option value="Lulus" {{ old('status_aktif', $santri->status_aktif) == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                        <option value="Dikeluarkan" {{ old('status_aktif', $santri->status_aktif) == 'Dikeluarkan' ? 'selected' : '' }}>Dikeluarkan</option>
                    </select>
                    @error('status_aktif')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label for="kelas_id" class="block text-gray-700 text-sm font-bold mb-2">Kelas</label>
                    <select id="kelas_id" name="kelas_id"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('kelas_id') border-red-500 @enderror">
                        <option value="">Pilih Kelas</option>
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}" {{ old('kelas_id', $santri->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                    @error('kelas_id')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label for="asrama_id" class="block text-gray-700 text-sm font-bold mb-2">Asrama</label>
                    <select id="asrama_id" name="asrama_id"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('asrama_id') border-red-500 @enderror">
                        <option value="">Pilih Asrama</option>
                        @foreach ($asrama as $a)
                            <option value="{{ $a->id }}" {{ old('asrama_id', $santri->asrama_id) == $a->id ? 'selected' : '' }}>{{ $a->nama_asrama }}</option>
                        @endforeach
                    </select>
                    @error('asrama_id')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label for="foto_profil" class="block text-gray-700 text-sm font-bold mb-2">Foto Profil</label>
                    @if($santri->foto_profil)
                        <img src="{{ asset($santri->foto_profil) }}" alt="Foto Profil Santri" class="w-24 h-24 object-cover rounded-full mb-2">
                        <p class="text-sm text-gray-600 mb-2">Foto saat ini.</p>
                    @endif
                    <input type="file" id="foto_profil" name="foto_profil"
                           class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 @error('foto_profil') border-red-500 @enderror">
                    @error('foto_profil')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between mt-6">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Update Santri
            </button>
            <a href="{{ route('admin.santri.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
