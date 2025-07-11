@extends('layouts.tailwind') {{-- Pastikan Anda menggunakan layout 'tailwind' --}}

@section('title', 'Manajemen Data Wali Santri')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Manajemen Data Wali Santri</h1>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Sukses!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded-lg shadow-sm flex justify-end">
            <a href="{{ route('admin.walis.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700 transition">
                + Tambah Wali Baru
            </a>
        </div>

        @forelse ($walis as $wali)
            @if ($loop->first) {{-- Hanya tampilkan tabel jika ada data --}}
                <div class="overflow-x-auto rounded-lg shadow-md">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-200">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">No</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Nama Wali</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Nomor HP</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Email</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Alamat</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Santri Diasuh</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Hubungan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
            @endif
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $wali->nama_wali }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $wali->no_hp_wali }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $wali->email_wali ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $wali->alamat_wali ?? '-' }}</td> {{-- Removed whitespace-nowrap to allow wrapping --}}
                                
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    @forelse ($wali->santri as $santri)
                                        • {{ $santri->nama_lengkap }}<br>
                                    @empty
                                        <em class="text-gray-500">- Tidak ada santri -</em>
                                    @endforelse
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $wali->hubungan_dengan_santri }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.walis.show', $wali->id) }}" class="px-3 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700 transition">Detail</a>
                                        <a href="{{ route('admin.walis.edit', $wali->id) }}" class="px-3 py-1 bg-yellow-400 text-white rounded text-xs hover:bg-yellow-500 transition">Edit</a>
                                        <form action="{{ route('admin.walis.destroy', $wali->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?');" class="inline">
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
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-4">
                <strong class="font-bold">Informasi!</strong>
                <span class="block sm:inline">Tidak ada data wali santri.</span>
            </div>
        @endforelse

        <div class="mt-6 flex justify-center">
            {{ $walis->links() }}
        </div>
    </div>
</div>
@endsection