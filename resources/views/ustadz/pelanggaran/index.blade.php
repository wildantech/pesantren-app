@extends('layouts.tailwind') {{-- Pastikan Anda menggunakan layout yang sesuai dengan Tailwind --}}

@section('title', 'Catat Pelanggaran - Ustadz')

@section('content')
<div class="container mx-auto px-4 py-8"> {{-- Menggunakan kelas container responsif Tailwind --}}
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Catat & Kelola Pelanggaran Santri</h1> {{-- Mengganti h3, mb-4, text-gray-800 --}}

    <div class="bg-white shadow-md rounded-lg mb-6"> {{-- Mengganti card shadow mb-4 --}}
        <div class="bg-gray-200 py-3 px-4 rounded-t-lg flex justify-between items-center"> {{-- Mengganti card-header, d-flex, justify-content-between, align-items-center --}}
            <h6 class="font-bold text-indigo-700">Daftar Pelanggaran</h6> {{-- Mengganti m-0 font-weight-bold text-primary --}}
          <a href="{{ route('admin.pelanggaran.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700 transition">
            + Catat Pelanggaran Baru
        </a>{{-- Mengganti btn btn-primary btn-sm --}}
        </div>
        <div class="p-4"> {{-- Mengganti card-body --}}
            @if (isset($pelanggarans) && $pelanggarans->isNotEmpty())
                <div class="overflow-x-auto rounded-lg shadow-sm"> {{-- Mengganti table-responsive --}}
                    <table class="min-w-full divide-y divide-gray-200" id="dataTable"> {{-- Mengganti table table-bordered, id, width, cellspacing --}}
                        <thead class="bg-gray-100"> {{-- Mengganti thead-light --}}
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">#</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Santri</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Jenis Pelanggaran</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Tanggal</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Keterangan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($pelanggarans as $pelanggaran)
                            <tr class="hover:bg-gray-50"> {{-- Menambahkan hover effect --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $pelanggaran->santri->nama_lengkap ?? 'N/A' }}</td> {{-- Asumsi Pelanggaran punya relasi ke Santri --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $pelanggaran->jenis_pelanggaran }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $pelanggaran->tanggal }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $pelanggaran->keterangan }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2"> {{-- Menggunakan flexbox untuk tombol aksi --}}
                                        <a href="#" class="bg-blue-500 hover:bg-blue-600 text-white text-sm py-1 px-3 rounded-md transition duration-300 ease-in-out transform hover:scale-105">Detail</a> {{-- Mengganti btn btn-sm btn-info --}}
                                        <a href="#" class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm py-1 px-3 rounded-md transition duration-300 ease-in-out transform hover:scale-105">Edit</a> {{-- Mengganti btn btn-sm btn-warning --}}
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center text-gray-600 py-4">Belum ada data pelanggaran yang tercatat.</p> {{-- Mengganti p.text-center --}}
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
    {{-- Menggunakan CDN untuk DataTables --}}
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/dataTables.tailwindcss.min.js"></script> {{-- Menggunakan DataTables Tailwind CSS integration --}}
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });
    </script>
@endpush

@push('styles')
    {{-- Menggunakan CDN untuk DataTables Tailwind CSS --}}
    <link href="https://cdn.datatables.net/1.10.21/css/dataTables.tailwindcss.min.css" rel="stylesheet">
@endpush
