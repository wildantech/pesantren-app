@extends('layouts.tailwind')

@section('title', 'Edit Jadwal Pengurus')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Edit Jadwal Pengurus</h1>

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

        <form action="{{ route('santri.pengurus.jadwal.update', $jadwalPengurus->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Tanggal Jadwal --}}
            <div class="mb-4">
                <label for="tanggal" class="block text-gray-700 text-sm font-bold mb-2">Tanggal:</label>
                <input type="date" name="tanggal" id="tanggal"
                       class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal') border-red-500 @enderror"
                       value="{{ old('tanggal', \Carbon\Carbon::parse($jadwalPengurus->tanggal)->format('Y-m-d')) }}" required>
                @error('tanggal')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Waktu Jadwal --}}
            <div class="mb-4">
                <label for="waktu" class="block text-gray-700 text-sm font-bold mb-2">Waktu:</label>
                <input type="time" name="waktu" id="waktu"
                       class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('waktu') border-red-500 @enderror"
                       value="{{ old('waktu', \Carbon\Carbon::parse($jadwalPengurus->waktu)->format('H:i')) }}" required>
                @error('waktu')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>
{{-- Hari Jadwal --}}
<div class="mb-4">
    <label for="hari" class="block text-gray-700 text-sm font-bold mb-2">Hari:</label>
    <select name="hari" id="hari"
            class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('hari') border-red-500 @enderror" required>
        <option value="">Pilih Hari</option>
        @foreach ($daysOfWeek as $hari)
            <option value="{{ $hari }}" {{ old('hari', $jadwalPengurus->hari) == $hari ? 'selected' : '' }}>
                {{ $hari }}
            </option>
        @endforeach
    </select>
    @error('hari')
        <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
    @enderror
</div>
            {{-- Jenis Jadwal --}}
            <div class="mb-4">
                <label for="jenis_jadwal" class="block text-gray-700 text-sm font-bold mb-2">Jenis Jadwal:</label>
                <select name="jenis_jadwal" id="jenis_jadwal"
                        class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jenis_jadwal') border-red-500 @enderror" required>
                    <option value="">Pilih Jenis Jadwal</option>
                    @foreach ($jenisJadwalOptions as $option)
                        <option value="{{ $option }}" {{ old('jenis_jadwal', $jadwalPengurus->jenis_jadwal) == $option ? 'selected' : '' }}>
                            {{ $option }}
                        </option>
                    @endforeach
                </select>
                @error('jenis_jadwal')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi (Opsional) --}}
            <div class="mb-4">
                <label for="deskripsi" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi (Opsional):</label>
                <textarea name="deskripsi" id="deskripsi" rows="3"
                          class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi', $jadwalPengurus->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Lokasi (Opsional) --}}
            <div class="mb-4">
                <label for="lokasi" class="block text-gray-700 text-sm font-bold mb-2">Lokasi (Opsional):</label>
                <input type="text" name="lokasi" id="lokasi"
                       class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('lokasi') border-red-500 @enderror"
                       value="{{ old('lokasi', $jadwalPengurus->lokasi) }}">
                @error('lokasi')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pilih Santri Anggota --}}
            <div class="mb-4">
                <label for="santri_anggota_ids" class="block text-gray-700 text-sm font-bold mb-2">Santri Anggota:</label>
                <select name="santri_anggota_ids[]" id="santri_anggota_ids" multiple="multiple"
                        class="select2 shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('santri_anggota_ids') border-red-500 @enderror">
                    @foreach ($allSantri as $santri)
                        <option value="{{ $santri->id }}"
                            {{ in_array($santri->id, old('santri_anggota_ids', $jadwalPengurus->santriAnggota->pluck('id')->toArray())) ? 'selected' : '' }}>
                            {{ $santri->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
                @error('santri_anggota_ids')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pilih Ustadz Anggota --}}
            <div class="mb-4">
                <label for="ustadz_anggota_ids" class="block text-gray-700 text-sm font-bold mb-2">Ustadz Anggota:</label>
                <select name="ustadz_anggota_ids[]" id="ustadz_anggota_ids" multiple="multiple"
                        class="select2 shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('ustadz_anggota_ids') border-red-500 @enderror">
                    @foreach ($allUstadz as $ustadz)
                        <option value="{{ $ustadz->id }}"
                            {{ in_array($ustadz->id, old('ustadz_anggota_ids', $jadwalPengurus->ustadzAnggota->pluck('id')->toArray())) ? 'selected' : '' }}>
                            {{ $ustadz->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
                @error('ustadz_anggota_ids')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-300 ease-in-out transform hover:scale-105">
                    Perbarui Jadwal
                </button>
                <a href="{{ route('santri.pengurus.jadwal.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-3 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-300 ease-in-out transform hover:scale-105">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@push('styles')
    {{-- Select2 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('scripts')
    {{-- jQuery (dibutuhkan oleh Select2) --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- Select2 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: 'Pilih anggota...',
                allowClear: true // Memungkinkan untuk menghapus pilihan
            });
        });
    </script>
@endpush
@endsection
