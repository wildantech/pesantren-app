@extends('layouts.tailwind')

@section('title', 'Tambah Asrama Baru')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Tambah Asrama Baru</h1>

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

    <form action="{{ route('admin.asrama.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="nama_asrama" class="block text-gray-700 text-sm font-bold mb-2">Nama Asrama</label>
            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('nama_asrama') border-red-500 @enderror" id="nama_asrama" name="nama_asrama" value="{{ old('nama_asrama') }}" required>
            @error('nama_asrama')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="jenis_asrama" class="block text-gray-700 text-sm font-bold mb-2">Jenis Asrama</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('jenis_asrama') border-red-500 @enderror" id="jenis_asrama" name="jenis_asrama" required>
                <option value="">Pilih Jenis</option>
                <option value="Putra" {{ old('jenis_asrama') == 'Putra' ? 'selected' : '' }}>Putra</option>
                <option value="Putri" {{ old('jenis_asrama') == 'Putri' ? 'selected' : '' }}>Putri</option>
            </select>
            @error('jenis_asrama')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        {{-- Kapasitas disembunyikan tapi nilai default 30 tetap dikirim --}}
        <div class="mb-4 hidden">
            <label for="kapasitas" class="block text-gray-700 text-sm font-bold mb-2">Kapasitas</label>
            <input type="number" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="kapasitas" name="kapasitas" value="30" min="1">
        </div>
        <div class="mb-6">
            <label for="lokasi" class="block text-gray-700 text-sm font-bold mb-2">Lokasi</label>
            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('lokasi') border-red-500 @enderror" id="lokasi" name="lokasi" value="{{ old('lokasi') }}">
            @error('lokasi')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex items-center justify-between">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Simpan Asrama
            </button>
            <a href="{{ route('admin.asrama.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection