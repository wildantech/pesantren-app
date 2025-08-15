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

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded-lg shadow-sm flex justify-between items-center">
        {{-- Tombol Tambah Pembayaran Baru (dinamis untuk Admin/Bendahara) --}}
        <a href="{{ Auth::user()->isAdmin() ? route('admin.pembayaran.create') : route('bendahara.pembayaran.create') }}"
           class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700 transition">
            + Tambah Pembayaran Baru
        </a>
        {{-- Tombol Rekap Pembayaran (hanya untuk Admin) --}}
        @if(Auth::user()->isAdmin())
        <a href="{{ route('admin.rekap.pembayaran.index') }}" class="px-4 py-2 bg-blue-500 text-white text-sm font-semibold rounded-md hover:bg-blue-600 transition">
            Rekap Pembayaran
        </a>
        @endif
    </div>

    {{-- Form Pencarian --}}
    <div class="mb-6">
        <form action="{{ Auth::user()->isAdmin() ? route('admin.pembayaran.index') : route('bendahara.pembayaran.index') }}" method="GET" class="flex items-center space-x-2">
            <input type="text" name="search" placeholder="Cari santri, jenis pembayaran, atau status..." value="{{ request('search') }}" class="px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm flex-grow">
            <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-md shadow-sm transition duration-300 ease-in-out">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ Auth::user()->isAdmin() ? route('admin.pembayaran.index') : route('bendahara.pembayaran.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-md shadow-sm transition duration-300 ease-in-out">
                    Reset
                </a>
            @endif
        </form>
    </div>

    @forelse ($pembayaran as $pb) {{-- Variabel singular $pembayaran --}}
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
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Rp {{ number_format($pb->jumlah_bayar, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ \Carbon\Carbon::parse($pb->tanggal_bayar)->format('d-m-Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $pb->periode ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                <span class="relative inline-block px-3 py-1 font-semibold leading-tight">
                                    <span aria-hidden="true" class="absolute inset-0 {{ $pb->status_pembayaran == 'lunas' ? 'bg-green-200' : ($pb->status_pembayaran == 'pending' ? 'bg-yellow-200' : 'bg-red-200') }} opacity-50 rounded-full"></span>
                                    <span class="relative capitalize">{{ $pb->status_pembayaran ?? '-' }}</span>
                                </span>
                            </td>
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
                                    {{-- Tombol Detail --}}
                                    <a href="{{ Auth::user()->isAdmin() ? route('admin.pembayaran.show', $pb->id) : route('bendahara.pembayaran.show', $pb->id) }}"
                                       class="px-3 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700 transition">Detail</a>

                                    {{-- Tombol Cetak (mengarahkan ke halaman kwitansi HTML) --}}
                                    <a href="{{ Auth::user()->isAdmin() ? route('admin.pembayaran.kwitansi', $pb->id) : route('bendahara.pembayaran.kwitansi', $pb->id) }}"
                                       target="_blank" {{-- Buka di tab baru --}}
                                       class="px-3 py-1 bg-green-600 text-white rounded text-xs hover:bg-green-700 transition">Cetak</a>
                                    
                                    {{-- Tombol Edit (dinamis untuk Admin/Bendahara) --}}
                                    <a href="{{ Auth::user()->isAdmin() ? route('admin.pembayaran.edit', $pb->id) : route('bendahara.pembayaran.edit', $pb->id) }}"
                                       class="px-3 py-1 bg-yellow-400 text-white rounded text-xs hover:bg-yellow-500 transition">Edit</a>
                                    
                                    {{-- Tombol Hapus (dinamis untuk Admin/Bendahara) --}}
                                    <form action="{{ Auth::user()->isAdmin() ? route('admin.pembayaran.destroy', $pb->id) : route('bendahara.pembayaran.destroy', $pb->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pembayaran ini?');" 
                                          class="inline">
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
        {{ $pembayaran->links() }} {{-- Variabel singular $pembayaran --}}
    </div>
</div>
@endsection
