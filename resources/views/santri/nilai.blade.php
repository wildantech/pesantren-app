@extends('layouts.tailwind') {{-- Pastikan Anda menggunakan layout yang sesuai dengan Tailwind --}}

@section('title', 'Nilai Akademik Santri')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Nilai Akademik Saya</h1>

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    @if (!$santri)
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative text-center mb-4" role="alert">
            <strong class="font-bold">Perhatian!</strong>
            <span class="block sm:inline">Data santri tidak ditemukan untuk akun ini.</span>
        </div>
    @elseif ($nilais->isEmpty())
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center mb-4" role="alert">
            <strong class="font-bold">Informasi!</strong>
            <span class="block sm:inline">Belum ada nilai tersedia untuk Anda.</span>
        </div>
    @else
        <div class="bg-white shadow-md rounded-lg mb-6">
            <div class="bg-gray-200 py-3 px-4 rounded-t-lg">
                <h6 class="font-bold text-indigo-700">Rincian Nilai</h6>
            </div>
            <div class="p-4">
                <div class="overflow-x-auto rounded-lg shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">#</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Mata Pelajaran</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Semester</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Tahun Ajaran</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Hafalan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Pembacaan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Pemahaman</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Catatan Ustadz</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($nilais as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->semester ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->tahun_ajaran ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        {{-- Logika untuk Nilai Hafalan menggunakan Tailwind Badges --}}
                                        @if ($item->nilai_hafalan !== null && $item->nilai_hafalan !== '')
                                            @php
                                                $displayValue = (float)$item->nilai_hafalan;
                                                $classType = '';
                                                if ($displayValue >= 85) {
                                                    $classType = 'bg-green-100 text-green-800';
                                                } elseif ($displayValue >= 70) {
                                                    $classType = 'bg-yellow-100 text-yellow-800';
                                                } else {
                                                    $classType = 'bg-red-100 text-red-800';
                                                }
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $classType }}">
                                                {{ $item->nilai_hafalan }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        {{-- Logika untuk Nilai Pembacaan menggunakan Tailwind Badges --}}
                                        @if ($item->nilai_pembacaan !== null && $item->nilai_pembacaan !== '')
                                            @php
                                                $displayValue = (float)$item->nilai_pembacaan;
                                                $classType = '';
                                                if ($displayValue >= 85) {
                                                    $classType = 'bg-green-100 text-green-800';
                                                } elseif ($displayValue >= 70) {
                                                    $classType = 'bg-yellow-100 text-yellow-800';
                                                } else {
                                                    $classType = 'bg-red-100 text-red-800';
                                                }
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $classType }}">
                                                {{ $item->nilai_pembacaan }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        {{-- Logika untuk Nilai Pemahaman menggunakan Tailwind Badges --}}
                                        @if ($item->nilai_pemahaman !== null && $item->nilai_pemahaman !== '')
                                            @php
                                                $displayValue = (float)$item->nilai_pemahaman;
                                                $classType = '';
                                                if ($displayValue >= 85) {
                                                    $classType = 'bg-green-100 text-green-800';
                                                } elseif ($displayValue >= 70) {
                                                    $classType = 'bg-yellow-100 text-yellow-800';
                                                } else {
                                                    $classType = 'bg-red-100 text-red-800';
                                                }
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $classType }}">
                                                {{ $item->nilai_pemahaman }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->catatan_ustadz ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <div class="flex justify-center md:justify-start mt-6">
        <a href="{{ route('santri.dashboard') }}" class="px-5 py-2 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500 transition duration-300 ease-in-out transform hover:scale-105">Kembali ke Dashboard</a>
    </div>
</div>
@endsection