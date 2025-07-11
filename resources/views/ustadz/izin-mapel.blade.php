@extends('layouts.tailwind') {{-- Pastikan Anda menggunakan layout yang sesuai dengan Tailwind --}}

@section('title', 'Daftar Santri yang Izin Hari Ini')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h4 class="text-2xl font-bold text-gray-800 mb-6 text-center">Daftar Santri yang Izin Hari Ini</h4>

    @if($izinMapel->count())
        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Santri</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Kelas</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Mapel</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Jam Ke</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Tanggal</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($izinMapel as $izin)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $izin->perizinan->santri->nama_lengkap ?? 'N/A' }}</td> {{-- Menggunakan nama_lengkap --}}
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $izin->perizinan->santri->kelas->nama_kelas ?? 'N/A' }}</td> {{-- Menggunakan nama_kelas --}}
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $izin->mapel ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $izin->jam_ke ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ \Carbon\Carbon::parse($izin->tanggal)->translatedFormat('d M Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @php
                                    $statusClass = '';
                                    switch(strtolower($izin->status)) {
                                        case 'pending':
                                            $statusClass = 'bg-yellow-100 text-yellow-800';
                                            break;
                                        case 'disetujui':
                                            $statusClass = 'bg-green-100 text-green-800';
                                            break;
                                        case 'ditolak':
                                            $statusClass = 'bg-red-100 text-red-800';
                                            break;
                                        default:
                                            $statusClass = 'bg-gray-100 text-gray-800';
                                            break;
                                    }
                                @endphp
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                    {{ ucfirst($izin->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-center text-gray-600 py-4">Tidak ada santri yang izin hari ini.</p>
    @endif
</div>
@endsection
