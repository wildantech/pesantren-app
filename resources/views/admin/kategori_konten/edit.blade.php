@extends('layouts.tailwind')

@section('title', 'Edit Kategori Konten')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Edit Data Kategori Konten: {{ $kategoriKonten->nama_kategori }}</h1>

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

    <form action="{{ route('admin.kategori-konten.update', $kategoriKonten->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="nama_kategori" class="block text-gray-700 text-sm font-bold mb-2">Nama Kategori</label>
            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('nama_kategori') border-red-500 @enderror" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $kategoriKonten->nama_kategori) }}" required>
            @error('nama_kategori')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-6">
            <label for="deskripsi" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
            <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('deskripsi') border-red-500 @enderror" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $kategoriKonten->deskripsi) }}</textarea>
            @error('deskripsi')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex items-center justify-between">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Update Kategori
            </button>
            <a href="{{ route('admin.kategori-konten.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection