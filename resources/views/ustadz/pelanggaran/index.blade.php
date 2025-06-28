@extends('layouts.app')

@section('title', 'Catat Pelanggaran - Ustadz')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Catat & Kelola Pelanggaran Santri</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pelanggaran</h6>
            <a href="#" class="btn btn-primary btn-sm">Catat Pelanggaran Baru</a> {{-- Link ke form catat pelanggaran baru --}}
        </div>
        <div class="card-body">
            @if (isset($pelanggarans) && $pelanggarans->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Santri</th>
                                <th>Jenis Pelanggaran</th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pelanggarans as $pelanggaran)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $pelanggaran->santri->nama_lengkap ?? 'N/A' }}</td> {{-- Asumsi Pelanggaran punya relasi ke Santri --}}
                                <td>{{ $pelanggaran->jenis_pelanggaran }}</td>
                                <td>{{ $pelanggaran->tanggal }}</td>
                                <td>{{ $pelanggaran->keterangan }}</td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-info">Detail</a>
                                    <a href="#" class="btn btn-sm btn-warning">Edit</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center">Belum ada data pelanggaran yang tercatat.</p>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });
    </script>
@endpush

@push('styles')
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endpush