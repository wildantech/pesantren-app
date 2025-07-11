@extends('layouts.tailwind')

@section('title', 'Input Hafalan Santri')

@section('content')
<div class="container mx-auto px-4 py-8 md:p-8"> {{-- Adjusted container for responsiveness --}}
    <div class="bg-white p-6 rounded-lg shadow-xl w-full"> {{-- Replaced container-card with Tailwind classes --}}
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Input Hafalan Santri Kelas {{ $kelas->nama_kelas }}</h1>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Sukses!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Gagal!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <div class="overflow-x-auto rounded-lg shadow-md">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-200">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Nama Santri</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Kelas</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Status Hafalan Kitab</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($santriInClass as $santri)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $santri->nama_lengkap }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $santri->kelas->nama_kelas ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                @forelse ($santri->hafalanSantri as $hafalan)
                                    <div>
                                        <strong>{{ $hafalan->jenisHafalanMaster->nama_mapel ?? 'Kitab Tidak Ditemukan' }}:</strong>
                                        {{ $hafalan->progress_point }} {{ $hafalan->jenisHafalanMaster->unit_type ?? 'Bait' }}
                                        ({{ number_format($hafalan->progress_percentage, 2) }}%)
                                        <span class="text-gray-400 text-xs">(Setor: {{ \Carbon\Carbon::parse($hafalan->tanggal_setoran)->format('d M Y') }})</span>
                                    </div>
                                @empty
                                    Belum ada progress hafalan kitab.
                                @endforelse
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('ustadz.hafalan_santri.edit_progress', $santri->id) }}" class="text-indigo-600 hover:text-indigo-900 transition duration-150 ease-in-out">Input/Edit Hafalan Kitab</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">Tidak ada santri di kelas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection