@extends('layouts.tailwind')

@section('title', 'Edit Data Konten Informasi')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Edit Data Konten Informasi: {{ $kontenInformasi->judul }}</h1>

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

    <form action="{{ route('admin.konten-informasi.update', $kontenInformasi->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="kategori_konten_id" class="block text-gray-700 text-sm font-bold mb-2">Kategori Konten</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('kategori_konten_id') border-red-500 @enderror" id="kategori_konten_id" name="kategori_konten_id">
                <option value="">Pilih Kategori (Opsional)</option>
                @foreach ($kategoriKonten as $kk)
                    <option value="{{ $kk->id }}" {{ old('kategori_konten_id', $kontenInformasi->kategori_konten_id) == $kk->id ? 'selected' : '' }}>{{ $kk->nama_kategori }}</option>
                @endforeach
            </select>
            @error('kategori_konten_id')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="judul" class="block text-gray-700 text-sm font-bold mb-2">Judul</label>
            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('judul') border-red-500 @enderror" id="judul" name="judul" value="{{ old('judul', $kontenInformasi->judul) }}" required>
            @error('judul')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="isi_konten" class="block text-gray-700 text-sm font-bold mb-2">Isi Konten</label>
            <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('isi_konten') border-red-500 @enderror" id="isi_konten" name="isi_konten" rows="8" required>{{ old('isi_konten', $kontenInformasi->isi_konten) }}</textarea>
            @error('isi_konten')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="gambar" class="block text-gray-700 text-sm font-bold mb-2">Gambar (Opsional)</label>
            @if ($kontenInformasi->gambar)
                <div class="mb-2">
                    Gambar saat ini: <br>
                    <img src="{{ asset('storage/' . $kontenInformasi->gambar) }}" alt="{{ $kontenInformasi->judul }}" class="max-w-[200px] h-auto rounded-md shadow">
                </div>
            @endif
            <input type="file" class="block w-full text-sm text-gray-700
                file:mr-4 file:py-2 file:px-4
                file:rounded-md file:border-0
                file:text-sm file:font-semibold
                file:bg-indigo-50 file:text-indigo-700
                hover:file:bg-indigo-100" id="gambar" name="gambar" accept="image/*">
            <p class="mt-1 text-sm text-gray-500">Biarkan kosong jika tidak ingin mengubah gambar.</p>
            @error('gambar')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="penulis_id" class="block text-gray-700 text-sm font-bold mb-2">Penulis</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('penulis_id') border-red-500 @enderror" id="penulis_id" name="penulis_id" required>
                <option value="">Pilih Penulis</option>
                @foreach ($penulis as $user)
                    <option value="{{ $user->id }}" {{ old('penulis_id', $kontenInformasi->penulis_id) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
            </select>
            @error('penulis_id')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-6">
            <label for="tanggal_publikasi" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Publikasi (Opsional)</label>
            <input type="date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('tanggal_publikasi') border-red-500 @enderror" id="tanggal_publikasi" name="tanggal_publikasi" value="{{ old('tanggal_publikasi', $kontenInformasi->tanggal_publikasi) }}">
            @error('tanggal_publikasi')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex items-center justify-between">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Update Konten
            </button>
            <a href="{{ route('admin.konten-informasi.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection