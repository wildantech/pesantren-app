@extends('layouts.tailwind') {{-- Pastikan Anda menggunakan layout yang sesuai dengan Tailwind --}}

@section('title', 'Jadwal Pelajaran Saya')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Jadwal Pelajaran Saya</h1>

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    @if ($santri)
        <div class="bg-white shadow-md rounded-lg mb-6">
            <div class="bg-gray-200 py-3 px-4 rounded-t-lg">
                <h6 class="font-bold text-indigo-700">Informasi Santri</h6>
            </div>
            <div class="p-4">
                <p class="text-gray-800 mb-2">Nama Lengkap: <strong class="font-semibold">{{ $santri->nama_lengkap ?? 'N/A' }}</strong></p>
                <p class="text-gray-800">Kelas: <strong class="font-semibold">{{ $santri->kelas->nama_kelas ?? 'N/A' }}</strong></p>
            </div>
        </div>
    @endif

    {{-- Bagian Daftar Jadwal Pelajaran --}}
    <div class="bg-white shadow-md rounded-lg mb-6">
        <div class="bg-gray-200 py-3 px-4 rounded-t-lg flex items-center justify-between">
            <h6 class="font-bold text-indigo-700">Daftar Jadwal Pelajaran</h6>
        </div>
        <div class="p-4">
            @if ($jadwal->isEmpty())
                <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
                    <strong class="font-bold">Informasi!</strong>
                    <span class="block sm:inline">Belum ada jadwal pelajaran yang tersedia untuk Anda.</span>
                </div>
            @else
                {{-- Iterasi berdasarkan hari --}}
                @foreach ($jadwal as $hari => $jadwalPerHari)
                    <h5 class="text-xl font-bold text-gray-700 mb-3 mt-6">{{ ucfirst($hari) }}</h5> {{-- Judul untuk setiap hari --}}
                    <div class="overflow-x-auto rounded-lg shadow-sm mb-8">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Jam Mulai</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Jam Selesai</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Mata Pelajaran</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Ustadz Pengajar</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Ruang Kelas</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @foreach ($jadwalPerHari as $item) {{-- Iterasi setiap item jadwal di hari itu --}}
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->ustadz->nama_lengkap ?? '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->ruang_kelas ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    {{-- Tombol Kembali --}}
    <div class="flex justify-center md:justify-start mt-6">
        <a href="{{ route('santri.dashboard') }}" class="px-5 py-2 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500 transition duration-300 ease-in-out transform hover:scale-105">Kembali ke Dashboard</a>
    </div>
</div>
@endsection