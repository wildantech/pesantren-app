@extends('layouts.tailwind')

@section('title', 'Ajukan Izin')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h4 class="text-2xl font-bold text-gray-800 mb-6 text-center">Ajukan Izin</h4>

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

        <form action="{{ route('wali.perizinan.simpan') }}" method="POST" class="space-y-6">
            @csrf

            <div class="mb-4">
                <label for="santri_id" class="block text-gray-700 text-sm font-bold mb-2">Pilih Santri</label>
                <select name="santri_id" id="santri_id" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('santri_id') border-red-500 @enderror" required>
                    <option value="">-- Pilih Santri --</option>
                    @foreach($santriList as $santri)
                        <option value="{{ $santri->id }}" {{ old('santri_id') == $santri->id ? 'selected' : '' }}>
                            {{ $santri->nama_lengkap }}</option>
                    @endforeach
                </select>
                @error('santri_id') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="jenis_izin" class="block text-gray-700 text-sm font-bold mb-2">Jenis Izin</label>
                <select name="jenis_izin" id="jenis_izin" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jenis_izin') border-red-500 @enderror" required>
                    <option value="">-- Pilih --</option>
                    @foreach($jenis_izin_options as $option)
                        <option value="{{ $option }}" {{ old('jenis_izin') == $option ? 'selected' : '' }}>{{ $option }}</option>
                    @endforeach
                </select>
                @error('jenis_izin') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="alasan_izin" class="block text-gray-700 text-sm font-bold mb-2">Alasan</label>
                <textarea name="alasan_izin" id="alasan_izin" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('alasan_izin') border-red-500 @enderror" rows="3" required>{{ old('alasan_izin') }}</textarea>
                @error('alasan_izin') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="tanggal_mulai_izin" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai_izin" id="tanggal_mulai_izin" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal_mulai_izin') border-red-500 @enderror" value="{{ old('tanggal_mulai_izin') }}" required>
                @error('tanggal_mulai_izin') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label for="tanggal_selesai_izin" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai_izin" id="tanggal_selesai_izin" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal_selesai_izin') border-red-500 @enderror" value="{{ old('tanggal_selesai_izin') }}" required>
                @error('tanggal_selesai_izin') <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-300 ease-in-out transform hover:scale-105">Ajukan</button>
            </div>
        </form>
    </div>
</div>
@endsection