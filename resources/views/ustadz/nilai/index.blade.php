@extends('layouts.app')

@section('title', 'Input Nilai - Ustadz')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Pilih Mata Pelajaran untuk Penilaian</h1>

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

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Mata Pelajaran yang Anda Ajar</h6>
        </div>
        <div class="card-body">
            @if (isset($mataPelajaranDiajar) && $mataPelajaranDiajar->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Mata Pelajaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mataPelajaranDiajar as $mapel)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $mapel->nama_mapel }}</td>
                                <td>
                                    {{-- INI ADALAH TOMBOL MENUJU FORM INPUT NILAI --}}
                                    <a href="{{ route('ustadz.nilai.input_form', $mapel->id) }}" class="btn btn-sm btn-primary">Input Nilai</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center">Tidak ada mata pelajaran yang diajar ditemukan untuk Anda.</p>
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
