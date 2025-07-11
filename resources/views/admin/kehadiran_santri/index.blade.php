@extends('layouts.tailwind')

@section('title', 'Rekapitulasi Kehadiran per Mapel')

{{-- Jika ada gaya khusus yang hanya berlaku di halaman ini, letakkan di sini --}}
@push('styles')
    {{-- Contoh: Jika Anda memiliki gaya tabel yang sangat spesifik dan berbeda dari gaya global --}}
    {{-- <style>
        .custom-table th, .custom-table td {
            padding: 1rem;
            border: 2px solid #ccc;
        }
    </style> --}}
@endpush

@section('content')
    {{-- Mengubah max-w-4xl menjadi max-w-6xl untuk tabel yang lebih lebar --}}
    <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-6xl mx-auto my-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Rekapitulasi Kehadiran per Mapel</h1>

        <div class="mb-6 p-4 bg-gray-50 rounded-lg shadow-sm border border-gray-200">
            <form action="{{ route('admin.kehadiran.index') }}" method="GET" class="flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-4">
                <label for="tanggal" class="font-medium text-gray-700 whitespace-nowrap">Pilih Tanggal:</label>
                <input type="date" id="tanggal" name="tanggal"
                       value="{{ $tanggalFilter }}"
                       class="flex-grow border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-gray-700">
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                    Filter
                </button>
            </form>
        </div>

        @if ($rekapPerMapel->isEmpty())
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Informasi!</strong>
                <span class="block sm:inline">Tidak ada data kehadiran untuk tanggal ini.</span>
            </div>
        @else
            <div class="overflow-x-auto rounded-lg shadow-md">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-200">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Mata Pelajaran</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Jumlah Santri</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Hadir</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Izin</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Sakit</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Alpha</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Telat</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($rekapPerMapel as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->nama_mapel }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->jumlah_santri_terlibat }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->total_hadir }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->total_izin }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->total_sakit }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->total_alpha }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->total_telat }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection