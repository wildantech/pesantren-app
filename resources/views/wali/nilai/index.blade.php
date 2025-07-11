@extends('layouts.tailwind')
@section('title', 'Nilai Anak')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Lihat Nilai Anak</h1>

    <div class="bg-white shadow-md rounded-lg p-6">
        @if ($nilai->count())
            <div class="overflow-x-auto rounded-lg shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Mata Pelajaran</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Hafalan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Pembacaan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Pemahaman</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Catatan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Semester</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Tahun Ajaran</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach ($nilai as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if ($item->nilai_hafalan !== null && $item->nilai_hafalan !== '')
                                    @php
                                        $classType = '';
                                        if ((float)$item->nilai_hafalan >= 85) {
                                            $classType = 'bg-green-100 text-green-800';
                                        } elseif ((float)$item->nilai_hafalan >= 70) {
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
                                @if ($item->nilai_pembacaan !== null && $item->nilai_pembacaan !== '')
                                    @php
                                        $classType = '';
                                        if ((float)$item->nilai_pembacaan >= 85) {
                                            $classType = 'bg-green-100 text-green-800';
                                        } elseif ((float)$item->nilai_pembacaan >= 70) {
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
                                @if ($item->nilai_pemahaman !== null && $item->nilai_pemahaman !== '')
                                    @php
                                        $classType = '';
                                        if ((float)$item->nilai_pemahaman >= 85) {
                                            $classType = 'bg-green-100 text-green-800';
                                        } elseif ((float)$item->nilai_pemahaman >= 70) {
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
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->semester }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->tahun_ajaran }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
                <strong class="font-bold">Informasi!</strong>
                <span class="block sm:inline">Belum ada data nilai tersedia.</span>
            </div>
        @endif
    </div>
</div>
@endsection