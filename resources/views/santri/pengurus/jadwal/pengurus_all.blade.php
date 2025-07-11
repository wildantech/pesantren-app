@extends('layouts.tailwind')

@section('title', 'Semua Jadwal Pengurus')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Semua Jadwal Pengurus</h1>

    @if (session('success'))
        <div class="mb-6 px-4 py-3 bg-green-100 border border-green-400 text-green-700 rounded relative">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-6 px-4 py-3 bg-red-100 border border-red-400 text-red-700 rounded relative">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif
    @if (session('info'))
        <div class="mb-6 px-4 py-3 bg-blue-100 border border-blue-400 text-blue-700 rounded relative">
            <strong class="font-bold">Informasi!</strong>
            <span class="block sm:inline">{{ session('info') }}</span>
        </div>
    @endif

    @if ($jadwals->isEmpty())
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
            <strong class="font-bold">Informasi!</strong>
            <span class="block sm:inline">Tidak ada jadwal pengurus yang ditemukan.</span>
        </div>
    @else
        <div class="overflow-x-auto rounded-lg shadow-md">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-200">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Tanggal</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Waktu</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Jenis Jadwal</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Dibuat Oleh</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Anggota Ditugaskan</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Deskripsi</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Lokasi</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach ($jadwals as $jadwal)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ \Carbon\Carbon::parse($jadwal->waktu)->format('H:i') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $jadwal->jenis_jadwal }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $jadwal->kepengurusan->santri->nama_lengkap ?? 'N/A' }}
                                ({{ ucfirst($jadwal->kepengurusan->jabatan ?? 'N/A') }})
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                @if ($jadwal->santriAnggota->isNotEmpty())
                                    <ul class="list-disc list-inside">
                                        @foreach ($jadwal->santriAnggota as $santriAnggota)
                                            <li>{{ $santriAnggota->nama_lengkap }}</li>
                                        @endforeach
                                    </ul>
                                @elseif ($jadwal->ustadzAnggota->isNotEmpty())
                                    <ul class="list-disc list-inside">
                                        @foreach ($jadwal->ustadzAnggota as $ustadzAnggota)
                                            <li>{{ $ustadzAnggota->nama_lengkap }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($jadwal->deskripsi, 50) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $jadwal->lokasi ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                {{-- Tambahkan tombol edit/delete jika diperlukan, mungkin hanya untuk pengurus yang membuat jadwal --}}
                                <span class="text-gray-500 text-xs">Tidak ada aksi</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            {{ $jadwals->links() }}
        </div>
    @endif
</div>
@endsection
