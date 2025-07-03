@extends('layouts.app') {{-- Pastikan Anda menggunakan layout yang sesuai dengan Bootstrap --}}

@section('title', 'Nilai Akademik Santri')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Nilai Akademik Saya</h1>

    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if (!$santri)
        <div class="alert alert-warning text-center">
            Data santri tidak ditemukan untuk akun ini.
        </div>
    @elseif ($nilais->isEmpty())
        <div class="alert alert-info text-center">
            Belum ada nilai tersedia untuk Anda.
        </div>
    @else
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Rincian Nilai</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Mata Pelajaran</th>
                                <th>Semester</th>
                                <th>Tahun Ajaran</th>
                                <th>Hafalan</th>
                                <th>Pembacaan</th>
                                <th>Pemahaman</th>
                                <th>Catatan Ustadz</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($nilais as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                                    <td>{{ $item->semester ?? '-' }}</td>
                                    <td>{{ $item->tahun_ajaran ?? '-' }}</td>
                                    <td>
                                        {{-- Logika untuk Nilai Hafalan menggunakan Bootstrap Badges --}}
                                        @if ($item->nilai_hafalan !== null && $item->nilai_hafalan !== '')
                                            @php
                                                $displayValue = (float)$item->nilai_hafalan;
                                                $classType = '';
                                                if ($displayValue >= 85) {
                                                    $classType = 'success';
                                                } elseif ($displayValue >= 70) {
                                                    $classType = 'warning';
                                                } else {
                                                    $classType = 'danger';
                                                }
                                            @endphp
                                            <span class="badge bg-{{ $classType }}">
                                                {{ $item->nilai_hafalan }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        {{-- Logika untuk Nilai Pembacaan menggunakan Bootstrap Badges --}}
                                        @if ($item->nilai_pembacaan !== null && $item->nilai_pembacaan !== '')
                                            @php
                                                $displayValue = (float)$item->nilai_pembacaan;
                                                $classType = '';
                                                if ($displayValue >= 85) {
                                                    $classType = 'success';
                                                } elseif ($displayValue >= 70) {
                                                    $classType = 'warning';
                                                } else {
                                                    $classType = 'danger';
                                                }
                                            @endphp
                                            <span class="badge bg-{{ $classType }}">
                                                {{ $item->nilai_pembacaan }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        {{-- Logika untuk Nilai Pemahaman menggunakan Bootstrap Badges --}}
                                        @if ($item->nilai_pemahaman !== null && $item->nilai_pemahaman !== '')
                                            @php
                                                $displayValue = (float)$item->nilai_pemahaman;
                                                $classType = '';
                                                if ($displayValue >= 85) {
                                                    $classType = 'success';
                                                } elseif ($displayValue >= 70) {
                                                    $classType = 'warning';
                                                } else {
                                                    $classType = 'danger';
                                                }
                                            @endphp
                                            <span class="badge bg-{{ $classType }}">
                                                {{ $item->nilai_pemahaman }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $item->catatan_ustadz ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <a href="{{ route('santri.dashboard') }}" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
</div>
@endsection

@push('scripts')
    {{-- Memastikan DataTables JS dimuat --}}
    <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "paging": true,
                "ordering": true,
                "info": true
            });
        });
    </script>
    {{-- Hapus Tailwind CDN karena kita menggunakan Bootstrap untuk badges di sini --}}
    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}
@endpush

@push('styles')
    {{-- Memastikan DataTables CSS dimuat --}}
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    {{-- Pastikan Bootstrap CSS utama Anda dimuat di layout 'app' atau di sini --}}
    {{-- Contoh: <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
@endpush
