@extends('layouts.tailwind') {{-- Memastikan Anda menggunakan layout yang terkonfigurasi dengan Tailwind CSS --}}

@section('title', 'Izin Mapel Santri Hari Ini') {{-- Menambahkan judul halaman untuk SEO/browser --}}

@section('content')
<div class="container mx-auto px-4 py-8"> {{-- Menggunakan kelas container responsif Tailwind --}}
    <h4 class="text-2xl font-bold text-gray-800 mb-6">Izin Mapel Santri Hari Ini</h4> {{-- Menggunakan kelas Tailwind untuk h4 --}}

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

    @if($izinMapels->count())
        <div class="overflow-x-auto bg-white shadow-md rounded-lg"> {{-- Menambahkan wrapper untuk responsivitas tabel --}}
            <table class="min-w-full divide-y divide-gray-200"> {{-- Mengganti table table-striped table-sm --}}
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Santri</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam ke</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mapel</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alasan</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($izinMapels as $izin)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $izin->perizinan->santri->nama_lengkap }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $izin->jam_ke }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $izin->mapel }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $izin->perizinan->alasan_izin }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <form action="{{ route('ustadz.mapel.izinkan', $izin->id) }}" method="POST" class="inline-block"> {{-- Mengganti d-inline --}}
                                    @csrf
                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg text-xs transition duration-300 ease-in-out transform hover:scale-105">Setujui & Tandai Izin</button> {{-- Mengganti btn btn-success btn-sm --}}
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative" role="alert"> {{-- Mengganti alert alert-info --}}
            Tidak ada pengajuan izin mapel hari ini.
        </div>
    @endif
</div>
@endsection