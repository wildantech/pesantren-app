@extends('layouts.app')

@section('title', 'Rekap Kehadiran per Mata Pelajaran')

@section('content')
<div class="container">
    <h1 class="mb-4">Rekapitulasi Kehadiran per Mapel</h1>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>Mata Pelajaran</th>
                    <th>Jumlah Santri</th>
                    <th>Hadir</th>
                    <th>Izin</th>
                    <th>Sakit</th>
                    <th>Alpha</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rekapPerMapel as $data)
                    <tr>
                        <td>{{ $data->nama_mapel }}</td>
                        <td>{{ $data->jumlah_santri_terlibat }}</td>
                        <td>{{ $data->total_hadir }}</td>
                        <td>{{ $data->total_izin }}</td>
                        <td>{{ $data->total_sakit }}</td>
                        <td>{{ $data->total_alpha }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
