@extends('layouts.app')

@section('title', 'Kehadiran Anak')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Riwayat Kehadiran Anak</h1>

    <div class="card shadow">
        <div class="card-body">
            @if ($kehadiran->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Santri</th>
                                <th>Tanggal</th>
                                <th>Mata Pelajaran</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kehadiran as $item)
                                <tr>
                                    <td>{{ $item->santri->nama_lengkap ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                                    <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                                    <td>{{ $item->status_kehadiran }}</td>
                                    <td>{{ $item->keterangan ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">Belum ada data kehadiran yang tersedia.</div>
            @endif
        </div>
    </div>
</div>
@endsection
