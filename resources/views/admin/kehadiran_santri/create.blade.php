@extends('layouts.tailwind')

@section('title', 'Tambah Data Kehadiran Santri Baru')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Tambah Data Kehadiran Santri Baru</h1>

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

    <form action="{{ route('admin.kehadiran.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="santri_id" class="block text-gray-700 text-sm font-bold mb-2">Santri</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('santri_id') border-red-500 @enderror" id="santri_id" name="santri_id" required>
                <option value="">Pilih Santri</option>
                @foreach ($santri as $s)
                    <option value="{{ $s->id }}" {{ old('santri_id') == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} (NISN: {{ $s->nisn }})</option>
                @endforeach
            </select>
            @error('santri_id')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="tanggal" class="block text-gray-700 text-sm font-bold mb-2">Tanggal</label>
            <input type="date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('tanggal') border-red-500 @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
            @error('tanggal')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="status_kehadiran" class="block text-gray-700 text-sm font-bold mb-2">Status Kehadiran</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('status_kehadiran') border-red-500 @enderror" id="status_kehadiran" name="status_kehadiran" required>
                <option value="">Pilih Status</option>
                @foreach ($status_kehadiran as $status)
                    <option value="{{ $status }}" {{ old('status_kehadiran') == $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
            @error('status_kehadiran')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-6">
            <label for="keterangan" class="block text-gray-700 text-sm font-bold mb-2">Keterangan</label>
            <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('keterangan') border-red-500 @enderror" id="keterangan" name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
            @error('keterangan')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex items-center justify-between">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Simpan Kehadiran
            </button>
            <a href="{{ route('admin.kehadiran.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection