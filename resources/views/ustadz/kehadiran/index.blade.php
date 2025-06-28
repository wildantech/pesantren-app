@extends('layouts.app')

@section('title', 'Dashboard Ustadz')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Jadwal Hari Ini</h1>

    @if ($jadwalHariIni->isEmpty())
        <div class="alert alert-info">Tidak ada jadwal pelajaran hari ini.</div>
    @else
        <div class="card shadow">
            <div class="card-body">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Jam</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jadwalHariIni as $jadwal)
                            <tr>
                                <td>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                                <td>{{ $jadwal->kelas->nama_kelas ?? '-' }}</td>
                                <td>{{ $jadwal->mataPelajaran->nama_mapel ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('ustadz.presensi.form', $jadwal->id) }}" class="btn btn-success btn-sm">
                                        Isi Presensi
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection