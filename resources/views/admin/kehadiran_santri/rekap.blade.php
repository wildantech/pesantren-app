@extends('layouts.app')

@section('title', 'Rekap Kehadiran Harian')

@section('content')
<div class="container">
    <h1 class="mb-4">Rekap Kehadiran Harian</h1>

    <form method="GET" class="row mb-3">
        <div class="col-md-3">
            <input type="date" name="tanggal" class="form-control" value="{{ $tanggalFilter }}">
        </div>
        <div class="col-md-5">
            <input type="text" name="search" class="form-control" placeholder="Cari nama santri..." value="{{ $search }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary" type="submit">Filter</button>
        </div>
    </form>

    @if($kehadiranRecords->count())
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Nama Santri</th>
                        <th>Kelas</th>
                        <th>Mapel</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kehadiranRecords as $item)
                        <tr>
                            <td>{{ $item->santri->user->name ?? '-' }}</td>
                            <td>{{ $item->santri->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                            <td>{{ $item->status_kehadiran }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $kehadiranRecords->links() }}
    @else
        <div class="alert alert-warning">Data tidak ditemukan.</div>
    @endif
</div>
@endsection
