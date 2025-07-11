@extends('layouts.tailwind')

@section('title', 'Kehadiran Anak')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Riwayat Kehadiran Anak</h1>

    <div class="bg-white shadow-md rounded-lg p-6">
        @if ($kehadiran->count())
            <div class="overflow-x-auto rounded-lg shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Nama Santri</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Tanggal</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Mata Pelajaran</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach ($kehadiran as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $item->santri->nama_lengkap ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->jadwalPelajaran->mataPelajaran->nama_mapel ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @php
                                        $statusText = '';
                                        $statusClass = '';
                                        switch($item->status_kehadiran) {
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
                                                $statusText = $item->status_kehadiran;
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
        @else
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
                <strong class="font-bold">Informasi!</strong>
                <span class="block sm:inline">Belum ada data kehadiran yang tersedia.</span>
            </div>
        @endif
    </div>

    <div class="flex justify-center md:justify-start mt-6">
        <a href="{{ route('dashboard') }}" class="px-5 py-2 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500 transition duration-300 ease-in-out transform hover:scale-105">Kembali ke Dashboard</a>
    </div>
</div>
@endsection