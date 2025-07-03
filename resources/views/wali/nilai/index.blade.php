@extends('layouts.app')
@section('title', 'Nilai Anak')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Lihat Nilai Anak</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            @if ($nilai->count())
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th>Hafalan</th>
                            <th>Pembacaan</th>
                            <th>Pemahaman</th>
                            <th>Catatan</th>
                            <th>Semester</th>
                            <th>Tahun Ajaran</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($nilai as $item)
                        <tr>
                            <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $item->nilai_hafalan >= 85 ? 'success' : ($item->nilai_hafalan >= 70 ? 'warning' : 'danger') }}">
                                    {{ $item->nilai_hafalan }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $item->nilai_pembacaan >= 85 ? 'success' : ($item->nilai_pembacaan >= 70 ? 'warning' : 'danger') }}">
                                    {{ $item->nilai_pembacaan }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $item->nilai_pemahaman >= 85 ? 'success' : ($item->nilai_pemahaman >= 70 ? 'warning' : 'danger') }}">
                                    {{ $item->nilai_pemahaman }}
                                </span>
                            </td>
                            <td>{{ $item->catatan_ustadz ?? '-' }}</td>
                            <td>{{ $item->semester }}</td>
                            <td>{{ $item->tahun_ajaran }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="alert alert-info text-center">Belum ada data nilai tersedia.</div>
            @endif
        </div>
    </div>
</div>
@endsection