@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Daftar Santri yang Izin Hari Ini</h4>

    @if($izinMapel->count())
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr>
                    <th>Santri</th>
                    <th>Kelas</th>
                    <th>Mapel</th>
                    <th>Jam Ke</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($izinMapel as $izin)
                    <tr>
                        <td>{{ $izin->perizinan->santri->nama }}</td>
                        <td>{{ $izin->kelas->nama }}</td>
                        <td>{{ $izin->mapel }}</td>
                        <td>{{ $izin->jam_ke }}</td>
                        <td>{{ \Carbon\Carbon::parse($izin->tanggal)->translatedFormat('d M Y') }}</td>
                        <td><span class="badge bg-warning text-dark">{{ ucfirst($izin->status) }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Tidak ada santri yang izin hari ini.</p>
    @endif
</div>
@endsection