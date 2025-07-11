@extends('layouts.tailwind')

@section('title', 'Tambah Nilai Santri')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Tambah Nilai Santri</h1>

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

    <form action="{{ route('admin.nilai.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="santri_id" class="block text-gray-700 text-sm font-bold mb-2">Santri</label>
            <select name="santri_id" id="santri_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('santri_id') border-red-500 @enderror" required>
                <option value="">-- Pilih Santri --</option>
                @foreach($santri as $s)
                    <option value="{{ $s->id }}" {{ old('santri_id') == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }}</option>
                @endforeach
            </select>
            @error('santri_id')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="mata_pelajaran_id" class="block text-gray-700 text-sm font-bold mb-2">Mata Pelajaran</label>
            <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('mata_pelajaran_id') border-red-500 @enderror" required>
                <option value="">-- Pilih Mata Pelajaran --</option>
                @foreach($mapel as $m)
                    <option value="{{ $m->id }}" {{ old('mata_pelajaran_id') == $m->id ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
                @endforeach
            </select>
            @error('mata_pelajaran_id')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4"> {{-- Menggunakan grid untuk 3 kolom nilai --}}
            <div>
                <label for="nilai_hafalan" class="block text-gray-700 text-sm font-bold mb-2">Nilai Hafalan</label>
                <input type="number" name="nilai_hafalan" id="nilai_hafalan" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('nilai_hafalan') border-red-500 @enderror" value="{{ old('nilai_hafalan') }}" required min="0" max="100">
                @error('nilai_hafalan')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="nilai_pembacaan" class="block text-gray-700 text-sm font-bold mb-2">Nilai Pembacaan</label>
                <input type="number" name="nilai_pembacaan" id="nilai_pembacaan" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('nilai_pembacaan') border-red-500 @enderror" value="{{ old('nilai_pembacaan') }}" required min="0" max="100">
                @error('nilai_pembacaan')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="nilai_pemahaman" class="block text-gray-700 text-sm font-bold mb-2">Nilai Pemahaman</label>
                <input type="number" name="nilai_pemahaman" id="nilai_pemahaman" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('nilai_pemahaman') border-red-500 @enderror" value="{{ old('nilai_pemahaman') }}" required min="0" max="100">
                @error('nilai_pemahaman')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="semester" class="block text-gray-700 text-sm font-bold mb-2">Semester</label>
            <input type="text" name="semester" id="semester" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('semester') border-red-500 @enderror" value="{{ old('semester') }}" required placeholder="Contoh: Ganjil">
            @error('semester')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="tahun_ajaran" class="block text-gray-700 text-sm font-bold mb-2">Tahun Ajaran</label>
            <input type="text" name="tahun_ajaran" id="tahun_ajaran" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('tahun_ajaran') border-red-500 @enderror" value="{{ old('tahun_ajaran') }}" required placeholder="Contoh: 2023/2024">
            @error('tahun_ajaran')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="catatan_ustadz" class="block text-gray-700 text-sm font-bold mb-2">Catatan (Opsional)</label>
            <textarea name="catatan_ustadz" id="catatan_ustadz" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('catatan_ustadz') border-red-500 @enderror" rows="3">{{ old('catatan_ustadz') }}</textarea>
            @error('catatan_ustadz')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Simpan
            </button>
            <a href="{{ route('admin.nilai.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection