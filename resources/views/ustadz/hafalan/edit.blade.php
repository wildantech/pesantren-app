@extends('layouts.tailwind')

@section('title', 'Edit Hafalan Santri')

@section('content')
<div class="container mx-auto px-4 py-8"> {{-- Added responsive padding --}}
    <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-2xl mx-auto md:p-8"> {{-- Adjusted padding for medium screens --}}
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Edit Hafalan Santri</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
                <strong class="font-bold">Oops!</strong>
                <span class="block sm:inline">Ada beberapa masalah dengan input Anda.</span>
                <ul class="mt-3 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tampilkan informasi kelas yang diampu Ustadz --}}
        <div class="mb-5 p-4 bg-blue-50 rounded-lg border border-blue-200">
            <p class="text-blue-800 text-lg font-semibold">
                Anda mengampu kelas: <span class="font-bold">{{ $kelasUstadz->nama_kelas ?? 'Tidak Terdefinisi' }}</span>
            </p>
            <p class="text-blue-600 text-sm mt-1">
                Hafalan yang tersedia dan santri yang dapat dipilih adalah untuk kelas ini.
            </p>
        </div>

        <form action="{{ route('hafalan_santri.update', $hafalanSantri->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT') {{-- Gunakan metode PUT untuk update --}}

            <div class="mb-5">
                <label for="santri_id" class="block text-gray-700 text-sm font-semibold mb-2">Pilih Santri:</label>
                <select name="santri_id" id="santri_id" class="shadow-sm appearance-none border rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('santri_id') border-red-500 @enderror" required>
                    <option value="">Pilih Santri di Kelas {{ $kelasUstadz->nama_kelas ?? '' }}</option>
                    @foreach ($santri as $s)
                        <option value="{{ $s->id }}" {{ (old('santri_id', $hafalanSantri->santri_id) == $s->id) ? 'selected' : '' }}>{{ $s->nama_lengkap }}</option>
                    @endforeach
                </select>
                @error('santri_id')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="mata_pelajaran_id" class="block text-gray-700 text-sm font-semibold mb-2">Pilih Mata Pelajaran Hafalan:</label>
                <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="shadow-sm appearance-none border rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('mata_pelajaran_id') border-red-500 @enderror" required>
                    <option value="">Pilih Hafalan untuk Kelas {{ $kelasUstadz->nama_kelas ?? '' }}</option>
                    @foreach ($mataPelajaranHafalan as $mapel)
                        <option value="{{ $mapel->id }}" {{ (old('mata_pelajaran_id', $hafalanSantri->mata_pelajaran_id) == $mapel->id) ? 'selected' : '' }}>{{ $mapel->nama_mapel }}</option>
                    @endforeach
                </select>
                @error('mata_pelajaran_id')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="progress_point" class="block text-gray-700 text-sm font-semibold mb-2">Progres Poin:</label>
                <input type="number" name="progress_point" id="progress_point" value="{{ old('progress_point', $hafalanSantri->progress_point) }}" class="shadow-sm appearance-none border rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('progress_point') border-red-500 @enderror" min="0" required>
                @error('progress_point')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="tanggal_setoran" class="block text-gray-700 text-sm font-semibold mb-2">Tanggal Setoran:</label>
                <input type="date" name="tanggal_setoran" id="tanggal_setoran" value="{{ old('tanggal_setoran', \Carbon\Carbon::parse($hafalanSantri->tanggal_setoran)->format('Y-m-d')) }}" class="shadow-sm appearance-none border rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('tanggal_setoran') border-red-500 @enderror" required>
                @error('tanggal_setoran')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Update Hafalan
                </button>
                <a href="{{ route('hafalan_santri.index') }}" class="inline-block align-baseline font-semibold text-blue-600 hover:text-blue-800 transition duration-300 ease-in-out">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
