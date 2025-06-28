@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Daftar Pengajuan Izin Santri</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Nama Santri</th>
                <th>Waktu</th>
                <th>Status</th>
                <th>Detail</th>
            </tr>
        </thead>
        <tbody>
        @forelse($permohonanPerizinan as $p)
            <tr>
                <td>{{ $p->santri->nama_lengkap }}</td>
                <td>{{ $p->tanggal_awal }} - {{ $p->tanggal_akhir }}</td>
                <td>{{ $p->status }}</td>
                <td><a href="{{ route('wali.perizinan.ajukan') }}" class="btn btn-primary">Ajukan Izin</a>

            </tr>
        @empty
            <tr><td colspan="4">Belum ada pengajuan</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
