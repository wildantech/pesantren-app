@extends('layouts.tailwind') {{-- Pastikan Anda memiliki layout dasar Tailwind --}}

@section('title', 'Manajemen Kepengurusan Pondok')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-7xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Manajemen Kepengurusan Pondok</h1>

    @if (session('success'))
        <div class="mb-6 px-4 py-3 bg-green-100 border border-green-300 text-green-800 rounded shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded-lg shadow-sm flex justify-end">
        <a href="{{ route('admin.kepengurusan.create') }}" class="px-4 py-2 bg-custom-teal text-white text-sm font-semibold rounded-md hover:bg-custom-teal-darker transition">
            + Tambah Pengurus Baru
        </a>
    </div>

    @forelse ($kepengurusan as $pengurus)
        @if ($loop->first)
            <div class="overflow-x-auto rounded-lg shadow-md">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-200">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">No</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Nama Santri</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Divisi</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Jabatan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Masa Jabatan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Status Aktif</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
        @endif
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $pengurus->santri->nama_lengkap ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ ucfirst($pengurus->divisi) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ ucfirst($pengurus->jabatan) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $pengurus->masa_jabatan_mulai ? \Carbon\Carbon::parse($pengurus->masa_jabatan_mulai)->format('d M Y') : '-' }}
                                -
                                {{ $pengurus->masa_jabatan_selesai ? \Carbon\Carbon::parse($pengurus->masa_jabatan_selesai)->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($pengurus->is_active)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Non-aktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.kepengurusan.show', $pengurus->id) }}" class="px-3 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700 transition">Detail</a>
                                    <a href="{{ route('admin.kepengurusan.edit', $pengurus->id) }}" class="px-3 py-1 bg-yellow-400 text-white rounded text-xs hover:bg-yellow-500 transition">Edit</a>
                                    <form action="{{ route('admin.kepengurusan.destroy', $pengurus->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengurus ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700 transition">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
        @if ($loop->last)
                    </tbody>
                </table>
            </div>
        @endif
    @empty
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-4 text-center">
            <strong class="font-bold">Informasi!</strong>
            <span class="block sm:inline">Tidak ada data kepengurusan yang ditemukan.</span>
        </div>
    @endforelse

    <div class="mt-6">
        {{ $kepengurusan->links() }} {{-- Untuk pagination --}}
    </div>
</div>

<style>
    /* Definisi warna kustom Tailwind untuk konsistensi */
    .bg-custom-teal { background-color: #008080; }
    .text-custom-teal { color: #008080; }
    .hover\:bg-custom-teal-darker:hover { background-color: #006666; }
    .bg-custom-teal-light { background-color: #e0f2f2; }
    .hover\:bg-custom-teal-lighter:hover { background-color: #cce0e0; }
</style>
@endsection
