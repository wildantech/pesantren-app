@extends('layouts.tailwind') {{-- Pastikan Anda memiliki layout dasar Tailwind --}}

@section('title', 'Tambah Pengurus Baru')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Tambah Pengurus Baru</h1>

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

    <form action="{{ route('admin.kepengurusan.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="santri_id" class="block text-gray-700 text-sm font-bold mb-2">Pilih Santri</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-custom-teal @error('santri_id') border-red-500 @enderror" id="santri_id" name="santri_id" required>
                <option value="">-- Pilih Santri --</option>
                @foreach ($santriAll as $santri)
                    <option value="{{ $santri->id }}" {{ old('santri_id') == $santri->id ? 'selected' : '' }}>
                        {{ $santri->nama_lengkap }} ({{ ucfirst($santri->jenis_kelamin ?? 'N/A') }}) - Kelas: {{ $santri->kelas->nama_kelas ?? 'N/A' }}
                    </option>
                @endforeach
            </select>
            @error('santri_id')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="divisi" class="block text-gray-700 text-sm font-bold mb-2">Divisi</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-custom-teal @error('divisi') border-red-500 @enderror" id="divisi" name="divisi" required>
                <option value="">-- Pilih Divisi --</option>
                @foreach ($divisiOptions as $divisi)
                    <option value="{{ $divisi }}" {{ old('divisi') == $divisi ? 'selected' : '' }}>{{ ucfirst($divisi) }}</option>
                @endforeach
            </select>
            @error('divisi')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="jabatan" class="block text-gray-700 text-sm font-bold mb-2">Jabatan</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-custom-teal @error('jabatan') border-red-500 @enderror" id="jabatan" name="jabatan" required>
                <option value="">-- Pilih Jabatan --</option>
                @foreach ($jabatanOptions as $jabatan)
                    <option value="{{ $jabatan }}" {{ old('jabatan') == $jabatan ? 'selected' : '' }}>{{ ucfirst($jabatan) }}</option>
                @endforeach
            </select>
            @error('jabatan')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="masa_jabatan_mulai" class="block text-gray-700 text-sm font-bold mb-2">Masa Jabatan Mulai (Opsional)</label>
            <input type="date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-custom-teal @error('masa_jabatan_mulai') border-red-500 @enderror" id="masa_jabatan_mulai" name="masa_jabatan_mulai" value="{{ old('masa_jabatan_mulai') }}">
            @error('masa_jabatan_mulai')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="masa_jabatan_selesai" class="block text-gray-700 text-sm font-bold mb-2">Masa Jabatan Selesai (Opsional)</label>
            <input type="date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-custom-teal @error('masa_jabatan_selesai') border-red-500 @enderror" id="masa_jabatan_selesai" name="masa_jabatan_selesai" value="{{ old('masa_jabatan_selesai') }}">
            @error('masa_jabatan_selesai')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6 flex items-center">
            <input type="checkbox" class="form-checkbox h-5 w-5 text-custom-teal rounded focus:ring-custom-teal @error('is_active') border-red-500 @enderror" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
            <label for="is_active" class="ml-2 block text-gray-700 text-sm font-bold">Aktifkan Pengurus Ini (Jika aktif, pengurus lain dengan jabatan & divisi yang sama akan dinonaktifkan)</label>
            @error('is_active')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-custom-teal hover:bg-custom-teal-darker text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Simpan Pengurus
            </button>
            <a href="{{ route('admin.kepengurusan.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Batal
            </a>
        </div>
    </form>
</div>

<style>
    /* Definisi warna kustom Tailwind untuk konsistensi */
    .bg-custom-teal { background-color: #008080; }
    .text-custom-teal { color: #008080; }
    .hover\:bg-custom-teal-darker:hover { background-color: #006666; }
</style>
@endsection
