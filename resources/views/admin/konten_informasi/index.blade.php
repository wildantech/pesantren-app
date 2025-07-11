@extends('layouts.tailwind')

@section('title', 'Manajemen Data Konten Informasi')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-6xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Manajemen Data Konten Informasi</h1>

    @if (session('success'))
        <div class="mb-6 px-4 py-3 bg-green-100 border border-green-300 text-green-800 rounded shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded-lg shadow-sm flex justify-end">
        <a href="{{ route('admin.konten-informasi.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700 transition">
            + Tambah Konten Baru
        </a>
    </div>

    @forelse ($kontenInformasi as $ki)
        @if ($loop->first) {{-- Hanya tampilkan tabel jika ada data --}}
            <div class="overflow-x-auto rounded-lg shadow-md">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-200">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">No</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Judul</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Kategori</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Penulis</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Tanggal Publikasi</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Gambar</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
        @endif
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $ki->judul }}</td> {{-- Tidak pakai whitespace-nowrap agar bisa wrap --}}
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $ki->kategoriKonten->nama_kategori ?? 'Tidak Berkategori' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $ki->penulis->name ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ \Carbon\Carbon::parse($ki->tanggal_publikasi)->format('d-m-Y') ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                @if ($ki->gambar)
                                    <img src="{{ asset('storage/' . $ki->gambar) }}" alt="{{ $ki->judul }}" class="max-w-[100px] h-auto rounded-md shadow">
                                @else
                                    Tidak ada gambar
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.konten-informasi.show', $ki->id) }}" class="px-3 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700 transition">Detail</a>
                                    <a href="{{ route('admin.konten-informasi.edit', $ki->id) }}" class="px-3 py-1 bg-yellow-400 text-white rounded text-xs hover:bg-yellow-500 transition">Edit</a>
                                    <form action="{{ route('admin.konten-informasi.destroy', $ki->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data konten ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700 transition">
                                            Hapus
                                        </button>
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
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-4">
            <strong class="font-bold">Informasi!</strong>
            <span class="block sm:inline">Tidak ada data konten informasi.</span>
        </div>
    @endforelse

    <div class="mt-6">
        {{ $kontenInformasi->links() }}
    </div>
</div>
@endsection