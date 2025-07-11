@extends('layouts.tailwind') {{-- Pastikan Anda menggunakan layout yang sesuai dengan Tailwind --}}

@section('title', 'Pilih Jadwal Presensi')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Pilih Jadwal</h2>

    <div class="space-y-4"> {{-- Mengganti list-group dengan space-y-4 untuk jarak antar item --}}
        @forelse ($jadwals as $jadwal)
            <div class="flex justify-between items-center bg-white p-4 rounded-lg shadow-md hover:bg-gray-50 transition duration-150 ease-in-out"> {{-- Mengganti list-group-item dan styling --}}
                <span class="text-gray-800 font-medium">{{ $jadwal->mataPelajaran->nama_mapel ?? 'N/A' }} - {{ $jadwal->kelas->nama_kelas ?? 'N/A' }}</span>
                <a href="{{ route('ustadz.presensi.form', ['jadwal' => $jadwal->id, 'mata_pelajaran_id' => $jadwal->mata_pelajaran_id]) }}" class="px-3 py-1 bg-blue-600 text-white text-sm font-semibold rounded-md hover:bg-blue-700 transition duration-300 ease-in-out transform hover:scale-105">Isi Presensi</a> {{-- Mengganti btn btn-sm btn-primary --}}
            </div>
        @empty
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center"> {{-- Mengganti list-group-item dan alert-info --}}
                Tidak ada jadwal tersedia.
            </div>
        @endforelse
    </div>

    <div class="flex justify-center md:justify-start mt-6">
        <a href="{{ route('ustadz.dashboard') }}" class="px-5 py-2 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500 transition duration-300 ease-in-out transform hover:scale-105">Kembali ke Dashboard</a>
    </div>
</div>
@endsection
