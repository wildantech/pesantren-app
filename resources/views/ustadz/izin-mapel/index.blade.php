@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-3">Izin Mapel Santri Hari Ini</h4>

    @if($izinMapels->count())
        <table class="table table-striped table-sm">
            <thead>
                <tr>
                    <th>Nama Santri</th>
                    <th>Jam ke</th>
                    <th>Mapel</th>
                    <th>Alasan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($izinMapels as $izin)
                    <tr>
                        <td>{{ $izin->perizinan->santri->nama_lengkap }}</td>
                        <td>{{ $izin->jam_ke }}</td>
                        <td>{{ $izin->mapel }}</td>
                        <td>{{ $izin->perizinan->alasan_izin }}</td>
                        <td>
                            <form action="{{ route('ustadz.mapel.izinkan', $izin->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-success btn-sm">Setujui & Tandai Izin</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">Tidak ada pengajuan izin mapel hari ini.</div>
    @endif
</div>
@endsection