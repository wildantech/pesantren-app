@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">Daftar Pengajuan Perizinan Santri</h3>

    {{-- Alert sukses --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Alert error --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead class="thead-light">
            <tr>
                <th>Santri</th>
                <th>Periode Izin</th>
                <th>Alasan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($perizinan as $p)
                <tr>
                    <td>{{ $p->santri->nama_lengkap ?? '-' }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($p->tanggal_mulai_izin)->translatedFormat('d M Y') }}
                        -
                        {{ \Carbon\Carbon::parse($p->tanggal_selesai_izin)->translatedFormat('d M Y') }}
                    </td>
                    <td>{{ $p->alasan_izin }}</td>
                    <td>
                        <span class="badge
                            {{ $p->status_persetujuan === 'Disetujui' ? 'bg-success' :
                               ($p->status_persetujuan === 'Ditolak' ? 'bg-danger' : 'bg-warning text-dark') }}">
                            {{ $p->status_persetujuan }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Belum ada pengajuan.</td></tr>
            @endforelse
        </tbody>
    </table>

   <a href="{{ route('wali.perizinan.ajukan') }}" class="btn btn-primary">Ajukan Izin</a>
</div>
@endsection