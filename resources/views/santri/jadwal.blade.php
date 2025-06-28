@extends('layouts.app') {{-- Pastikan Anda menggunakan layout yang sesuai dengan Bootstrap/SB Admin --}}

@section('title', 'Jadwal Pelajaran Saya')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Jadwal Pelajaran Saya</h1>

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
                <p class="text-gray-800">Kelas: <strong>{{ $santri->kelas->nama_kelas ?? 'N/A' }}</strong></p>
            </div>
        </div>
    @endif

    {{-- Bagian Daftar Jadwal Pelajaran --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Jadwal Pelajaran</h6>
        </div>
        <div class="card-body">
            @if ($jadwal->isEmpty())
                <div class="alert alert-info text-center">
                    Belum ada jadwal pelajaran yang tersedia untuk Anda.
                </div>
            @else
                {{-- Iterasi berdasarkan hari --}}
                @foreach ($jadwal as $hari => $jadwalPerHari)
                    <h5 class="h5 font-weight-bold text-gray-700 mb-3 mt-4">{{ ucfirst($hari) }}</h5> {{-- Judul untuk setiap hari --}}
                    <div class="table-responsive mb-5">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Jam Mulai</th>
                                    <th>Jam Selesai</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Ustadz Pengajar</th>
                                    <th>Ruang Kelas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jadwalPerHari as $item) {{-- Iterasi setiap item jadwal di hari itu --}}
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}</td>
                                        <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                                        <td>{{ $item->ustadz->nama_lengkap ?? '-' }}</td>
                                        <td>{{ $item->ruang_kelas ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    {{-- Tombol Kembali --}}
    <a href="{{ route('santri.dashboard') }}" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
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
