@extends('layouts.app') {{-- Pastikan Anda menggunakan layout yang sesuai --}}

@section('title', 'Manajemen Nilai Ustadz')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Manajemen Nilai Saya</h1>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- Informasi Ustadz (Opsional, jika ingin ditampilkan) --}}
    @if ($ustadz)
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Profil Ustadz</h6>
            </div>
            <div class="card-body">
                <p class="text-gray-800">Nama: <strong>{{ $ustadz->nama_lengkap ?? 'N/A' }}</strong></p>
                <p class="text-gray-800">Email: <strong>{{ $ustadz->user->email ?? 'N/A' }}</strong></p>
            </div>
        </div>
    @endif

    {{-- Daftar Mata Pelajaran yang Diajar --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Mata Pelajaran yang Saya Ajar</h6>
        </div>
        <div class="card-body">
            @if ($mataPelajaranDiajar->isEmpty())
                <div class="alert alert-info text-center">
                    Anda belum terdaftar mengajar mata pelajaran apapun.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nama Mata Pelajaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mataPelajaranDiajar as $mapel)
                            <tr>
                                <td>{{ $mapel->nama_mapel }}</td>
                                <td>
                                    <a href="{{ route('ustadz.nilai.input_form', $mapel->id) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-edit"></i> Input/Edit Nilai
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
</div>
@endsection

@push('scripts')
    {{-- Script DataTables --}}
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });
    </script>
@endpush
