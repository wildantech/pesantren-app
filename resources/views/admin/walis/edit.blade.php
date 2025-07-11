@extends('layouts.tailwind')

@section('title', 'Edit Data Wali Santri')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Edit Data Wali Santri: {{ $wali->nama_wali }}</h1>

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

        <form action="{{ route('admin.walis.update', $wali->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="nama_wali" class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                <input type="text" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_wali') border-red-500 @enderror" id="nama_wali" name="nama_wali" value="{{ old('nama_wali', $wali->nama_wali) }}" required>
                @error('nama_wali') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="no_hp_wali" class="block text-gray-700 text-sm font-bold mb-2">Nomor HP</label>
                <input type="text" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('no_hp_wali') border-red-500 @enderror" id="no_hp_wali" name="no_hp_wali" value="{{ old('no_hp_wali', $wali->no_hp_wali) }}" required>
                @error('no_hp_wali') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="email_wali" class="block text-gray-700 text-sm font-bold mb-2">Email (Opsional)</label>
                <input type="email" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email_wali') border-red-500 @enderror" id="email_wali" name="email_wali" value="{{ old('email_wali', $wali->email_wali) }}">
                @error('email_wali') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="alamat_wali" class="block text-gray-700 text-sm font-bold mb-2">Alamat</label>
                <textarea class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('alamat_wali') border-red-500 @enderror" id="alamat_wali" name="alamat_wali" rows="3" required>{{ old('alamat_wali', $wali->alamat_wali ?? '') }}</textarea>
                @error('alamat_wali') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label for="hubungan_dengan_santri" class="block text-gray-700 text-sm font-bold mb-2">Hubungan dengan Santri</label>
                <input type="text" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('hubungan_dengan_santri') border-red-500 @enderror" id="hubungan_dengan_santri" name="hubungan_dengan_santri" value="{{ old('hubungan_dengan_santri', $wali->hubungan_dengan_santri) }}" required>
                @error('hubungan_dengan_santri') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            
            <div class="mb-6">
                <label for="santri_id" class="block text-gray-700 text-sm font-bold mb-2">Santri yang Diasuh</label>
                <select class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('santri_id') border-red-500 @enderror" id="santri_id" name="santri_id" required>
                    <option value="">Pilih Santri</option>
                    @foreach ($santri as $s)
                        <option value="{{ $s->id }}" {{ old('santri_id', $wali->santri_id) == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} (NISN: {{ $s->nisn }})</option>
                    @endforeach
                </select>
                @error('santri_id') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>
            
            <div class="flex items-center justify-end space-x-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-300 ease-in-out transform hover:scale-105">Update Wali</button>
                <a href="{{ route('admin.walis.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-3 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-300 ease-in-out transform hover:scale-105">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection