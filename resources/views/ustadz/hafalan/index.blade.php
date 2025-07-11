@extends('layouts.tailwind') {{-- Memastikan menggunakan layout Tailwind CSS --}}

@section('title', 'Daftar Hafalan Santri') {{-- Menambahkan judul untuk halaman --}}

@section('content')
<div class="container mx-auto px-4 py-8"> {{-- Menggunakan kelas container responsif Tailwind --}}
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Daftar Hafalan Santri</h1>
            <a href="{{ route('hafalan_santri.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-5 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105">
                Tambah Hafalan Baru
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
                <strong class="font-bold">Berhasil!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" onclick="this.parentElement.style.display='none';"> {{-- Menambahkan cursor-pointer --}}
                    <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <title>Close</title>
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                    </svg>
                </span>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" onclick="this.parentElement.style.display='none';"> {{-- Menambahkan cursor-pointer --}}
                    <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <title>Close</title>
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                    </svg>
                </span>
            </div>
        @endif

        <div class="overflow-x-auto rounded-lg shadow-md">
            <table class="min-w-full bg-white border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider border-b border-gray-200 rounded-tl-lg">ID</th>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider border-b border-gray-200">Santri</th>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider border-b border-gray-200">Kelas Santri</th> {{-- Kolom baru --}}
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider border-b border-gray-200">Mata Pelajaran</th>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider border-b border-gray-200">Progres Poin</th>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider border-b border-gray-200">Tanggal Setoran</th>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider border-b border-gray-200">Diperbarui Oleh Ustadz</th>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider border-b border-gray-200 rounded-tr-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($hafalans as $hafalan)
                        <tr class="hover:bg-gray-50 transition duration-150 ease-in-out">
                            <td class="py-3 px-4 border-b border-gray-200 text-gray-700">{{ $hafalan->id }}</td>
                            <td class="py-3 px-4 border-b border-gray-200 text-gray-700">{{ $hafalan->santri->nama_lengkap ?? 'N/A' }}</td>
                            <td class="py-3 px-4 border-b border-gray-200 text-gray-700">{{ $hafalan->santri->kelas->nama_kelas ?? 'N/A' }}</td> {{-- Tampilkan nama kelas --}}
                            <td class="py-3 px-4 border-b border-gray-200 text-gray-700">{{ $hafalan->mataPelajaran->nama_mapel ?? 'N/A' }}</td>
                            <td class="py-3 px-4 border-b border-gray-200 text-gray-700">{{ $hafalan->progress_point }}</td>
                            <td class="py-3 px-4 border-b border-gray-200 text-gray-700">{{ \Carbon\Carbon::parse($hafalan->tanggal_setoran)->format('d-m-Y') }}</td>
                            <td class="py-3 px-4 border-b border-gray-200 text-gray-700">{{ $hafalan->lastUpdatedByUstadz->nama_lengkap ?? 'N/A' }}</td>
                            <td class="py-3 px-4 border-b border-gray-200 text-gray-700">
                                <div class="flex space-x-2">
                                    <a href="{{ route('hafalan_santri.show', $hafalan->id) }}" class="bg-green-500 hover:bg-green-600 text-white text-sm py-1 px-3 rounded-md transition duration-300 ease-in-out transform hover:scale-105">Lihat</a>
                                    <a href="{{ route('hafalan_santri.edit', $hafalan->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm py-1 px-3 rounded-md transition duration-300 ease-in-out transform hover:scale-105">Edit</a>
                                    <form action="{{ route('hafalan_santri.destroy', $hafalan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm py-1 px-3 rounded-md transition duration-300 ease-in-out transform hover:scale-105">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-4 px-4 text-center text-gray-500">Tidak ada data hafalan santri.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection