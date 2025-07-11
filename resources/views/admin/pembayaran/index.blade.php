{{-- resources/views/admin/pembayaran/index.blade.php --}}

@extends('layouts.tailwind') {{-- Menggunakan layout Tailwind --}}

@section('title', 'Manajemen Data Pembayaran')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-7xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Manajemen Data Pembayaran</h1>

    @if (session('success'))
        <div class="mb-6 px-4 py-3 bg-green-100 border border-green-300 text-green-800 rounded shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded-lg shadow-sm flex justify-between items-center">
        <a href="{{ route('admin.pembayaran.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700 transition">
            + Tambah Pembayaran Baru
        </a>
        <a href="{{ route('admin.rekap.pembayaran.index') }}" class="px-4 py-2 bg-blue-500 text-white text-sm font-semibold rounded-md hover:bg-blue-600 transition">
            Rekap Pembayaran
        </a>
    </div>

    @forelse ($pembayaran as $pb)
        @if ($loop->first) {{-- Hanya tampilkan tabel jika ada data --}}
            <div class="overflow-x-auto rounded-lg shadow-md">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-200">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">No</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Nama Santri</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Jenis Pembayaran</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Jumlah</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Tanggal</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Periode</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Bukti</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Metode</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Keterangan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
        @endif
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $pb->santri->nama_lengkap ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $pb->jenis_pembayaran }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Rp {{ number_format($pb->jumlah_bayar, 2, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ \Carbon\Carbon::parse($pb->tanggal_bayar)->format('d-m-Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $pb->periode ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $pb->status_pembayaran ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                @if($pb->bukti_pembayaran)
                                    <a href="{{ asset('storage/' . $pb->bukti_pembayaran) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">Lihat</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $pb->metode_pembayaran ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $pb->keterangan ?? '-' }}</td> {{-- Tidak pakai whitespace-nowrap agar bisa wrap --}}
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.pembayaran.show', $pb->id) }}"
                                       class="px-3 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700 transition">Detail</a>
                                    <a href="{{ route('admin.pembayaran.edit', $pb->id) }}"
                                       class="px-3 py-1 bg-yellow-400 text-white rounded text-xs hover:bg-yellow-500 transition">Edit</a>
                                    <a href="{{ route('admin.pembayaran.cetak', $pb->id) }}" class="px-3 py-1 bg-gray-600 text-white rounded text-xs hover:bg-gray-700 transition" target="_blank">Cetak</a>

                                    <form action="{{ route('admin.pembayaran.destroy', $pb->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pembayaran ini?');" class="inline">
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
            <span class="block sm:inline">Tidak ada data pembayaran.</span>
        </div>
    @endforelse

    <div class="mt-6 flex justify-end"> {{-- Untuk menempatkan pagination di kanan --}}
        {{ $pembayaran->links() }}
    </div>
</div>
@endsection