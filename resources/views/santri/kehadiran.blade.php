{{-- resources/views/santri/kehadiran.blade.php --}}
@extends('layouts.app') {{-- Pastikan Anda menggunakan layout yang sesuai dengan Bootstrap/SB Admin --}}

@section('title', 'Riwayat Kehadiran Santri')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Riwayat Kehadiran Saya</h1>

    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tampilkan informasi santri jika ada --}}
    @if (isset($santri) && $santri->nama_lengkap)
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Santri</h6>
            </div>
            <div class="card-body">
                <p>Nama Santri: <strong>{{ $santri->nama_lengkap }}</strong></p>
                <p>Kelas: <strong>{{ $santri->kelas->nama_kelas ?? 'N/A' }}</strong></p>
            </div>
        </div>
    @endif

    {{-- Bagian Daftar Kehadiran --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Kehadiran</h6>
        </div>
        <div class="card-body">
            @if ($kehadiranPribadi->isEmpty())
                <div class="alert alert-info text-center">
                    Belum ada riwayat kehadiran yang tersedia untuk Anda.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Mata Pelajaran</th>
                                <th>Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kehadiranPribadi as $kehadiranItem)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($kehadiranItem->tanggal)->format('d-m-Y') }}</td>
                                {{-- PENTING: Akses mata pelajaran melalui jadwalPelajaran --}}
                                <td>{{ $kehadiranItem->jadwalPelajaran->mataPelajaran->nama_mapel ?? '-' }}</td>
                                <td>
                                    @if($kehadiranItem->status_kehadiran == 'H') Hadir
                                    @elseif($kehadiranItem->status_kehadiran == 'I') Izin
                                    @elseif($kehadiranItem->status_kehadiran == 'S') Sakit
                                    @elseif($kehadiranItem->status_kehadiran == 'A') Alpha
                                    @elseif($kehadiranItem->status_kehadiran == 'T') Telat
                                    @else {{ $kehadiranItem->status_kehadiran }}
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <a href="{{ route('santri.dashboard') }}" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
</div>
@endsection
