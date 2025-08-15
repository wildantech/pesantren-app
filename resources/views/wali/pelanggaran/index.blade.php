@extends('layouts.tailwind')

@section('title', 'Riwayat Pelanggaran Anak')

@section('content')
<div class="container mx-auto px-4 py-8"> {{-- Menggunakan padding Y yang sama dengan halaman perizinan --}}
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Riwayat Pelanggaran Anak</h1> {{-- Menyesuaikan judul --}}

    {{-- Flash Messages (Opsional, bisa ditambahkan jika ada) --}}
    {{-- @if (session('success'))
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
    @endif --}}

    {{-- Kontainer Utama Tabel Pelanggaran --}}
    <div class="bg-white shadow-md rounded-lg mb-6">
        <div class="bg-gray-200 py-3 px-4 rounded-t-lg">
            <h6 class="font-bold text-indigo-700">Daftar Pelanggaran Santri</h6> {{-- Judul bagian tabel --}}
        </div>
        <div class="p-4">
            @if ($pelanggarans->isEmpty())
                <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
                    <strong class="font-bold">Informasi!</strong>
                    <span class="block sm:inline">Belum ada pelanggaran yang tercatat untuk anak Anda.</span>
                </div>
            @else
                <div class="overflow-x-auto rounded-lg shadow-sm"> {{-- Wrapper untuk scroll horizontal dan shadow --}}
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Santri</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Tanggal</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Jenis</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Deskripsi</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Poin</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Tindakan Disipliner</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($pelanggarans as $p)
                                <tr class="hover:bg-gray-50">
                                    {{-- Menggunakan null-safe operator (?->) untuk relasi santri --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $p->santri?->nama_lengkap ?? '-' }}</td>
                                    {{-- Mengakses tanggal_pelanggaran, pastikan di-cast di model Pelanggaran --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $p->tanggal_pelanggaran?->format('d M Y') ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $p->jenis_pelanggaran }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $p->deskripsi_pelanggaran }}</td> {{-- Hapus whitespace-nowrap untuk deskripsi --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $p->poin_pelanggaran }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($p->tindakan_disipliner)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                {{ $p->tindakan_disipliner }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                Belum Ditindak
                                            </span>
                                        @endif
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
        <a href="{{ route('dashboard') }}" class="px-5 py-2 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500 transition duration-300 ease-in-out transform hover:scale-105">Kembali ke Dashboard Wali</a>
    </div>
</div>
@endsection
