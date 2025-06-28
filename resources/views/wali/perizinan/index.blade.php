@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Daftar Pengajuan Perizinan Santri</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Santri</th>
                <th>Tanggal</th>
                <th>Alasan</th>
                <th>Status</th>
            </tr>
        </thead>
       <tbody>
    @forelse ($daftarPerizinan as $p)
        <tr>
            <td>{{ $p->santri->nama_lengkap ?? '-' }}</td>
            <td>{{ $p->tanggal_mulai_izin }} - {{ $p->tanggal_selesai_izin }}</td>
            <td>{{ $p->alasan_izin }}</td>
            <td>{{ $p->status_persetujuan }}</td>
        </tr>
    @empty
        <tr><td colspan="4">Belum ada pengajuan.</td></tr>
    @endforelse
</tbody>

    </table>
  <a href="{{ route('wali.perizinan.ajukan') }}" class="btn btn-primary">Ajukan Izin</a>




</div>
@endsection
