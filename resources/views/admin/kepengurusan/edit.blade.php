@extends('layouts.tailwind') {{-- Pastikan Anda memiliki layout dasar Tailwind --}}

@section('title', 'Edit Kepengurusan')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Edit Data Kepengurusan</h1>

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

        <form action="{{ route('admin.kepengurusan.update', $kepengurusan->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT') {{-- Gunakan metode PUT untuk update --}}

            <div class="mb-4">
                <label for="santri_id" class="block text-gray-700 text-sm font-bold mb-2">Santri</label>
                <select class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('santri_id') border-red-500 @enderror" id="santri_id" name="santri_id" required>
                    <option value="">Pilih Santri</option>
                    @foreach ($santri as $s)
                        <option value="{{ $s->id }}" {{ old('santri_id', $kepengurusan->santri_id) == $s->id ? 'selected' : '' }}>
                            {{ $s->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
                @error('santri_id')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="jabatan" class="block text-gray-700 text-sm font-bold mb-2">Jabatan</label>
                <select class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jabatan') border-red-500 @enderror" id="jabatan" name="jabatan" required>
                    <option value="">Pilih Jabatan</option>
                    @foreach ($jabatans as $jabatan)
                        <option value="{{ $jabatan }}" {{ old('jabatan', $kepengurusan->jabatan) == $jabatan ? 'selected' : '' }}>
                            {{ ucfirst($jabatan) }}
                        </option>
                    @endforeach
                </select>
                @error('jabatan')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="divisi" class="block text-gray-700 text-sm font-bold mb-2">Divisi</label>
                <select class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('divisi') border-red-500 @enderror" id="divisi" name="divisi" required>
                    <option value="">Pilih Divisi</option>
                    @foreach ($divisis as $divisi)
                        <option value="{{ $divisi }}" {{ old('divisi', $kepengurusan->divisi) == $divisi ? 'selected' : '' }}>
                            {{ ucfirst($divisi) }}
                        </option>
                    @endforeach
                </select>
                @error('divisi')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="tanggal_mulai" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Mulai</label>
                <input type="date" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal_mulai') border-red-500 @enderror" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', $kepengurusan->tanggal_mulai ? $kepengurusan->tanggal_mulai->format('Y-m-d') : '') }}" required>
                @error('tanggal_mulai')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="tanggal_selesai" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Selesai (Opsional)</label>
                <input type="date" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal_selesai') border-red-500 @enderror" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai', $kepengurusan->tanggal_selesai ? $kepengurusan->tanggal_selesai->format('Y-m-d') : '') }}">
                @error('tanggal_selesai')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6 flex items-center">
                <input type="checkbox" class="form-checkbox h-5 w-5 text-blue-600 rounded-md focus:ring-2 focus:ring-blue-500 @error('is_active') border-red-500 @enderror" id="is_active" name="is_active" value="1" {{ old('is_active', $kepengurusan->is_active) ? 'checked' : '' }}>
                <label for="is_active" class="ml-2 text-gray-700 text-sm font-bold">Status Aktif</label>
                @error('is_active')
                    <p class="text-red-500 text-xs italic ml-2">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="flex justify-end space-x-3">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-300 ease-in-out transform hover:scale-105">Update Kepengurusan</button>
                <a href="{{ route('admin.kepengurusan.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-3 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-300 ease-in-out transform hover:scale-105">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
