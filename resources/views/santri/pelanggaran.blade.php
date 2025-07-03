@extends('layouts.app')

@section('title', 'Catatan Pelanggaran Santri')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Catatan Pelanggaran Saya</h1>

    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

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

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pelanggaran</h6>
        </div>
        <div class="card-body">
            @if ($pelanggaran->isEmpty())
                <div class="alert alert-info text-center">
                    Belum ada catatan pelanggaran yang tersedia untuk Anda.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Tanggal Pelanggaran</th>
                                <th>Jenis Pelanggaran</th>
                                <th>Deskripsi</th>
                                <th>Poin Pelanggaran</th>
                                <th>Tindakan/Sanksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pelanggaran as $item)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_pelanggaran)->format('d-m-Y') }}</td>
                                <td>{{ $item->jenis_pelanggaran ?? '-' }}</td>
                                <td>{{ $item->deskripsi_pelanggaran ?? '-' }}</td>
                                <td>{{ $item->poin_pelanggaran ?? '-' }}</td>
                                <td>{{ $item->tindakan_disipliner ?? '-' }}</td>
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
