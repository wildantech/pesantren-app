@extends('layouts.tailwind')

@section('title', 'Ajukan Perizinan Baru')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Ajukan Perizinan Baru</h1>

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

    {{-- Mengganti x-form-card dengan div Tailwind yang setara --}}
    <div class="p-0"> {{-- Card body equivalent, padding handled by parent div --}}
        <form action="{{ route('admin.perizinan.store') }}" method="POST">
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
                <label for="jenis_izin" class="block text-gray-700 text-sm font-bold mb-2">Jenis Izin</label>
                <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('jenis_izin') border-red-500 @enderror" id="jenis_izin" name="jenis_izin" required>
                    <option value="">Pilih Jenis Izin</option>
                    @foreach ($jenis_izin_options as $jenis)
                        <option value="{{ $jenis }}" {{ old('jenis_izin') == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                    @endforeach
                </select>
                @error('jenis_izin')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="alasan_izin" class="block text-gray-700 text-sm font-bold mb-2">Alasan Izin</label>
                <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('alasan_izin') border-red-500 @enderror" id="alasan_izin" name="alasan_izin" rows="3" required>{{ old('alasan_izin') }}</textarea>
                @error('alasan_izin')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4"> {{-- Menggunakan grid untuk 2 kolom tanggal --}}
                <div>
                    <label for="tanggal_mulai_izin" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Mulai Izin</label>
                    <input type="date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('tanggal_mulai_izin') border-red-500 @enderror" id="tanggal_mulai_izin" name="tanggal_mulai_izin" value="{{ old('tanggal_mulai_izin', date('Y-m-d')) }}" required>
                    @error('tanggal_mulai_izin')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="tanggal_selesai_izin" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Selesai Izin (Opsional)</label>
                    <input type="date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('tanggal_selesai_izin') border-red-500 @enderror" id="tanggal_selesai_izin" name="tanggal_selesai_izin" value="{{ old('tanggal_selesai_izin') }}">
                    <p class="mt-1 text-sm text-gray-500">Biarkan kosong jika izin hanya 1 hari.</p>
                    @error('tanggal_selesai_izin')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="status_persetujuan" class="block text-gray-700 text-sm font-bold mb-2">Status Persetujuan</label>
                <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('status_persetujuan') border-red-500 @enderror" id="status_persetujuan" name="status_persetujuan" required>
                    <option value="Pending" {{ old('status_persetujuan') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Disetujui" {{ old('status_persetujuan') == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="Ditolak" {{ old('status_persetujuan') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
                @error('status_persetujuan')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="catatan_penyetuju" class="block text-gray-700 text-sm font-bold mb-2">Catatan Penyetuju (Opsional)</label>
                <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('catatan_penyetuju') border-red-500 @enderror" id="catatan_penyetuju" name="catatan_penyetuju" rows="3">{{ old('catatan_penyetuju') }}</textarea>
                @error('catatan_penyetuju')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3"> {{-- Menggunakan flexbox untuk tombol --}}
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                    Simpan Perizinan
                </button>
                <a href="{{ route('admin.perizinan.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection