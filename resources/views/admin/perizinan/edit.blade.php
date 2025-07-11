@extends('layouts.tailwind')

@section('title', 'Edit Data Perizinan Santri')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Edit Data Perizinan Santri</h1>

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

    <form action="{{ route('admin.perizinan.update', $perizinan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="santri_id" class="block text-gray-700 text-sm font-bold mb-2">Santri</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('santri_id') border-red-500 @enderror" id="santri_id" name="santri_id" required>
                <option value="">Pilih Santri</option>
                @foreach ($santri as $s)
                    <option value="{{ $s->id }}" {{ old('santri_id', $perizinan->santri_id) == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} (NISN: {{ $s->nisn }})</option>
                @endforeach
            </select>
            @error('santri_id')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="jenis_izin" class="block text-gray-700 text-sm font-bold mb-2">Jenis Izin</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('jenis_izin') border-red-500 @enderror" id="jenis_izin" name="jenis_izin" required>
                <option value="">Pilih Jenis Izin</option>
                @foreach ($jenis_izin_options as $jenis)
                    <option value="{{ $jenis }}" {{ old('jenis_izin', $perizinan->jenis_izin) == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                @endforeach
            </select>
            @error('jenis_izin')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="alasan_izin" class="block text-gray-700 text-sm font-bold mb-2">Alasan Izin</label>
            <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('alasan_izin') border-red-500 @enderror" id="alasan_izin" name="alasan_izin" rows="4" required>{{ old('alasan_izin', $perizinan->alasan_izin) }}</textarea>
            @error('alasan_izin')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="tanggal_mulai_izin" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Mulai Izin</label>
            <input type="date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('tanggal_mulai_izin') border-red-500 @enderror" id="tanggal_mulai_izin" name="tanggal_mulai_izin" value="{{ old('tanggal_mulai_izin', $perizinan->tanggal_mulai_izin) }}" required>
            @error('tanggal_mulai_izin')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="tanggal_selesai_izin" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Selesai Izin</label>
            <input type="date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('tanggal_selesai_izin') border-red-500 @enderror" id="tanggal_selesai_izin" name="tanggal_selesai_izin" value="{{ old('tanggal_selesai_izin', $perizinan->tanggal_selesai_izin) }}">
            @error('tanggal_selesai_izin')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="status_persetujuan" class="block text-gray-700 text-sm font-bold mb-2">Status Persetujuan</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('status_persetujuan') border-red-500 @enderror" id="status_persetujuan" name="status_persetujuan" required>
                @foreach ($status_persetujuan_options as $status)
                    <option value="{{ $status }}" {{ old('status_persetujuan', $perizinan->status_persetujuan) == $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
            @error('status_persetujuan')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-6">
            <label for="catatan_penyetuju" class="block text-gray-700 text-sm font-bold mb-2">Catatan Penyetuju (Opsional)</label>
            <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('catatan_penyetuju') border-red-500 @enderror" id="catatan_penyetuju" name="catatan_penyetuju" rows="3">{{ old('catatan_penyetuju', $perizinan->catatan_penyetuju) }}</textarea>
            @error('catatan_penyetuju')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex items-center justify-between">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Update Perizinan
            </button>
            <a href="{{ route('admin.perizinan.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection