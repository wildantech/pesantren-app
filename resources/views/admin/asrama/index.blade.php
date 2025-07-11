@extends('layouts.tailwind')

@section('title', 'Manajemen Data Asrama')

@push('styles')
    {{-- Tailwind CSS sudah dimuat di layouts.tailwind, tidak perlu dimuat ulang --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
        }
        /* Menggunakan kembali gaya tabel dari patokan */
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            background-color: #edf2f7;
        }
    </style>
@endpush

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full mx-auto my-8"> {{-- Menggunakan kelas dari patokan --}}
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Manajemen Data Asrama</h1>

    @if (session('success'))
        <div class="mb-6 px-4 py-3 bg-green-100 border border-green-300 text-green-800 rounded shadow-sm">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-6 px-4 py-3 bg-red-100 border border-red-400 text-red-700 rounded shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded-lg shadow-sm flex justify-end"> {{-- Mirip dengan div tambah ustadz --}}
        <a href="{{ route('admin.asrama.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700 transition">
            + Tambah Asrama Baru
        </a>
    </div>

    @if ($asrama->isEmpty())
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-4">
            <strong class="font-bold">Informasi!</strong>
            <span class="block sm:inline">Belum ada data asrama yang tersedia.</span>
        </div>
    @else
        <div class="overflow-x-auto rounded-lg shadow-md"> {{-- Untuk tabel responsif dan shadow --}}
            <table class="min-w-full divide-y divide-gray-200"> {{-- Menggunakan kelas tabel dari patokan --}}
                <thead class="bg-gray-200">
                    <tr>
                        <th class="rounded-tl-lg text-xs font-medium text-gray-600 uppercase tracking-wider px-6 py-3">No</th>
                        <th class="text-xs font-medium text-gray-600 uppercase tracking-wider px-6 py-3">Nama Asrama</th>
                        <th class="text-xs font-medium text-gray-600 uppercase tracking-wider px-6 py-3">Jenis Asrama</th>
                        <th class="text-xs font-medium text-gray-600 uppercase tracking-wider px-6 py-3">Lokasi</th>
                        <th class="rounded-tr-lg text-xs font-medium text-gray-600 uppercase tracking-wider px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach ($asrama as $a)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $a->nama_asrama }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $a->jenis_asrama }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $a->lokasi ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm">
                            <div class="flex flex-wrap gap-2"> {{-- Menggunakan flexbox untuk tombol aksi --}}
                                <a href="{{ route('admin.asrama.show', $a->id) }}"
                                   class="px-3 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700 transition">Detail</a>
                                <a href="{{ route('admin.asrama.edit', $a->id) }}"
                                   class="px-3 py-1 bg-yellow-400 text-white rounded text-xs hover:bg-yellow-500 transition">Edit</a>
                                <form action="{{ route('admin.asrama.destroy', $a->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus asrama ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $asrama->links() }} {{-- Pagination Laravel --}}
        </div>
    @endif
</div>
@endsection