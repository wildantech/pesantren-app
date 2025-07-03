@extends('layouts.app') {{-- Pastikan Anda menggunakan layout yang sesuai dengan Bootstrap/SB Admin --}}

@section('title', 'Cek Pembayaran Anak')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Cek Pembayaran Anak Saya</h1>

    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if ($santri)
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Santri</h6>
            </div>
            <div class="card-body">
                <p class="text-gray-800">Nama Lengkap: <strong>{{ $santri->nama_lengkap ?? 'N/A' }}</strong></p>
                <p class="text-gray-800">NISN: <strong>{{ $santri->nisn ?? 'N/A' }}</strong></p>
            </div>
        </div>
    @endif

    {{-- Bagian Daftar Pembayaran --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pembayaran</h6>
        </div>
        <div class="card-body">
            {{-- KOREKSI: Menggunakan $pembayarans (jamak) --}}
            @if ($pembayarans->isEmpty())
                <div class="alert alert-info text-center">
                    Belum ada data pembayaran tersedia untuk anak Anda.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Jenis Pembayaran</th>
                                <th>Jumlah Bayar</th>
                                <th>Tanggal Bayar</th>
                                <th>Metode Pembayaran</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- KOREKSI: Menggunakan $pembayarans untuk iterasi --}}
                            @foreach ($pembayarans as $pembayaranItem)
                            <tr>
                                <td>{{ $pembayaranItem->jenis_pembayaran ?? '-' }}</td>
                                <td>Rp {{ number_format($pembayaranItem->jumlah_bayar ?? 0, 0, ',', '.') }}</td>
                                <td>{{ \Carbon\Carbon::parse($pembayaranItem->tanggal_bayar)->format('d-m-Y') }}</td>
                                <td>{{ $pembayaranItem->metode_pembayaran ?? '-' }}</td>
                                <td>{{ $pembayaranItem->keterangan ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Tombol Kembali --}}
    <a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3">Kembali ke Dashboard Wali</a>
</div>
@endsection

@push('scripts')
    {{-- Script DataTables jika diperlukan --}}
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });
    </script>
@endpush
