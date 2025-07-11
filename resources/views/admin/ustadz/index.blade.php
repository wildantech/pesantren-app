@extends('layouts.tailwind')

@section('title', 'Manajemen Ustadz')

@push('styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
        }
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
<div class="bg-white p-6 rounded-lg shadow-xl w-full">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Manajemen Data Ustadz</h1>

    @if (session('success'))
        <div class="mb-6 px-4 py-3 bg-green-100 border border-green-300 text-green-800 rounded shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded-lg shadow-sm flex justify-end">
        <a href="{{ route('admin.ustadz.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700 transition">
            + Tambah Ustadz Baru
        </a>
    </div>

    @if ($ustadz->isEmpty())
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-4">
            <strong class="font-bold">Informasi!</strong>
            <span class="block sm:inline">Belum ada data ustadz yang tersedia.</span>
        </div>
    @else
        <div class="overflow-x-auto rounded-lg shadow-md">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="rounded-tl-lg text-xs font-medium text-gray-600 uppercase tracking-wider px-6 py-3">No</th>
                        <th class="text-xs font-medium text-gray-600 uppercase tracking-wider px-6 py-3">NIP</th>
                        <th class="text-xs font-medium text-gray-600 uppercase tracking-wider px-6 py-3">Nama</th>
                        <th class="text-xs font-medium text-gray-600 uppercase tracking-wider px-6 py-3">Email</th>
                        <th class="text-xs font-medium text-gray-600 uppercase tracking-wider px-6 py-3">Spesialisasi</th>
                        <th class="text-xs font-medium text-gray-600 uppercase tracking-wider px-6 py-3">Status</th>
                        <th class="rounded-tr-lg text-xs font-medium text-gray-600 uppercase tracking-wider px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach ($ustadz as $u)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $u->nip }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $u->nama_lengkap }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $u->email ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $u->spesialisasi ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-block px-2 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-md">
                                {{ $u->status_aktif }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.ustadz.show', $u->id) }}"
                                   class="px-3 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700 transition">Detail</a>
                                <a href="{{ route('admin.ustadz.edit', $u->id) }}"
                                   class="px-3 py-1 bg-yellow-400 text-white rounded text-xs hover:bg-yellow-500 transition">Edit</a>
                                <form action="{{ route('admin.ustadz.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data?');" class="inline">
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
            {{ $ustadz->links() }}
        </div>
    @endif
</div>
@endsection