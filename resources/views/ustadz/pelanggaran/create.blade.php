@extends('layouts.tailwind') {{-- Asumsi layout Anda --}}

@section('title', 'Tambah Pelanggaran')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Tambah Data Pelanggaran</h1>

    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        {{-- Pastikan action mengarah ke route yang benar untuk Ustadz --}}
        <form action="{{ route('ustadz.pelanggaran.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="santri_id" class="block text-gray-700 text-sm font-bold mb-2">Santri:</label>
                <select name="santri_id" id="santri_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('santri_id') border-red-500 @enderror" required>
                    <option value="">Pilih Santri</option>
                    @foreach ($santri as $s)
                        <option value="{{ $s->id }}" {{ old('santri_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->nama_lengkap }} (NISN: {{ $s->nisn }})
                        </option>
                    @endforeach
                </select>
                @error('santri_id')
                    <p class="text-red-500 text-xs italic">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="tanggal_pelanggaran" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Pelanggaran:</label>
                <input type="date" name="tanggal_pelanggaran" id="tanggal_pelanggaran" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('tanggal_pelanggaran') border-red-500 @enderror" value="{{ old('tanggal_pelanggaran', date('Y-m-d')) }}" required>
                @error('tanggal_pelanggaran')
                    <p class="text-red-500 text-xs italic">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="jenis_pelanggaran" class="block text-gray-700 text-sm font-bold mb-2">Jenis Pelanggaran:</label>
                <select name="jenis_pelanggaran" id="jenis_pelanggaran" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('jenis_pelanggaran') border-red-500 @enderror" required>
                    <option value="">Pilih Jenis Pelanggaran</option>
                    @foreach ($jenis_pelanggaran_options as $option)
                        <option value="{{ $option }}" {{ old('jenis_pelanggaran') == $option ? 'selected' : '' }}>
                            {{ $option }}
                        </option>
                    @endforeach
                </select>
                @error('jenis_pelanggaran')
                    <p class="text-red-500 text-xs italic">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="deskripsi_pelanggaran" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Pelanggaran:</label>
                <textarea name="deskripsi_pelanggaran" id="deskripsi_pelanggaran" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('deskripsi_pelanggaran') border-red-500 @enderror" required>{{ old('deskripsi_pelanggaran') }}</textarea>
                @error('deskripsi_pelanggaran')
                    <p class="text-red-500 text-xs italic">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="poin_pelanggaran" class="block text-gray-700 text-sm font-bold mb-2">Poin Pelanggaran:</label>
                <input type="number" name="poin_pelanggaran" id="poin_pelanggaran" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('poin_pelanggaran') border-red-500 @enderror" value="{{ old('poin_pelanggaran') }}" required min="0">
                @error('poin_pelanggaran')
                    <p class="text-red-500 text-xs italic">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="tindakan_disipliner" class="block text-gray-700 text-sm font-bold mb-2">Tindakan Disipliner (Opsional):</label>
                <input type="text" name="tindakan_disipliner" id="tindakan_disipliner" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('tindakan_disipliner') border-red-500 @enderror" value="{{ old('tindakan_disipliner') }}">
                @error('tindakan_disipliner')
                    <p class="text-red-500 text-xs italic">{{ $message }}</p>
                @enderror
            </div>

            {{-- Dropdown untuk Ustadz Pencatat: HANYA TAMPIL UNTUK ADMIN --}}
            @if (Auth::check() && Auth::user()->hasRole('Admin'))
            <div class="mb-4">
                <label for="ustadz_pencatat_id" class="block text-gray-700 text-sm font-bold mb-2">Ustadz Pencatat:</label>
                <select name="ustadz_pencatat_id" id="ustadz_pencatat_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('ustadz_pencatat_id') border-red-500 @enderror" required>
                    <option value="">Pilih Ustadz Pencatat</option>
                    @foreach ($ustadzOptions as $ustadz)
                        <option value="{{ $ustadz->id }}" {{ old('ustadz_pencatat_id') == $ustadz->id ? 'selected' : '' }}>
                            {{ $ustadz->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
                @error('ustadz_pencatat_id')
                    <p class="text-red-500 text-xs italic">{{ $message }}</p>
                @enderror
            </div>
            @else
            {{-- Jika bukan admin, nilai ustadz_pencatat_id akan diambil dari Auth::user() di controller --}}
            {{-- Tidak perlu input tersembunyi karena sudah di-handle di controller --}}
            @endif

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Simpan Pelanggaran
                </button>
                <a href="{{ route('ustadz.pelanggaran.index') }}" class="inline-block align-baseline font-bold text-sm text-gray-600 hover:text-gray-800">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
