{{-- resources/views/santri/kehadiran.blade.php --}}
@extends('layouts.tailwind') {{-- Pastikan Anda menggunakan layout yang sesuai dengan Tailwind --}}

@section('title', 'Riwayat Kehadiran Santri')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Riwayat Kehadiran Saya</h1>

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Tampilkan informasi santri jika ada --}}
    @if (isset($santri) && $santri->nama_lengkap)
        <div class="bg-white shadow-md rounded-lg mb-6">
            <div class="bg-gray-200 py-3 px-4 rounded-t-lg">
                <h6 class="font-bold text-indigo-700">Informasi Santri</h6>
            </div>
            <div class="p-4">
                <p class="text-gray-800 mb-2">Nama Santri: <strong class="font-semibold">{{ $santri->nama_lengkap }}</strong></p>
                <p class="text-gray-800">Kelas: <strong class="font-semibold">{{ $santri->kelas->nama_kelas ?? 'N/A' }}</strong></p>
            </div>
        </div>
    @endif

    {{-- Bagian Daftar Kehadiran --}}
    <div class="bg-white shadow-md rounded-lg mb-6">
        <div class="bg-gray-200 py-3 px-4 rounded-t-lg flex items-center justify-between">
            <h6 class="font-bold text-indigo-700">Daftar Kehadiran</h6>
        </div>
        <div class="p-4">
            @if ($kehadiranPribadi->isEmpty())
                <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
                    <strong class="font-bold">Informasi!</strong>
                    <span class="block sm:inline">Belum ada riwayat kehadiran yang tersedia untuk Anda.</span>
                </div>
            @else
                <div class="overflow-x-auto rounded-lg shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Tanggal</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Mata Pelajaran</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($kehadiranPribadi as $kehadiranItem)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ \Carbon\Carbon::parse($kehadiranItem->tanggal)->format('d-m-Y') }}</td>
                                    {{-- PENTING: Akses mata pelajaran melalui jadwalPelajaran --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $kehadiranItem->jadwalPelajaran->mataPelajaran->nama_mapel ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @php
                                            $statusText = '';
                                            $statusClass = '';
                                            switch($kehadiranItem->status_kehadiran) {
                                                case 'H':
                                                    $statusText = 'Hadir';
                                                    $statusClass = 'bg-green-100 text-green-800';
                                                    break;
                                                case 'I':
                                                    $statusText = 'Izin';
                                                    $statusClass = 'bg-yellow-100 text-yellow-800';
                                                    break;
                                                case 'S':
                                                    $statusText = 'Sakit';
                                                    $statusClass = 'bg-orange-100 text-orange-800';
                                                    break;
                                                case 'A':
                                                    $statusText = 'Alpha';
                                                    $statusClass = 'bg-red-100 text-red-800';
                                                    break;
                                                case 'T':
                                                    $statusText = 'Telat';
                                                    $statusClass = 'bg-purple-100 text-purple-800';
                                                    break;
                                                default:
                                                    $statusText = $kehadiranItem->status_kehadiran;
                                                    $statusClass = 'bg-gray-100 text-gray-800';
                                                    break;
                                            }
                                        @endphp
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="flex justify-center md:justify-start mt-6">
        <a href="{{ route('santri.dashboard') }}" class="px-5 py-2 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500 transition duration-300 ease-in-out transform hover:scale-105">Kembali ke Dashboard</a>
    </div>
</div>
@endsection