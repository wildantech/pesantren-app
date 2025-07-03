@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">Daftar Pengajuan Izin Santri</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($perizinan->count())
        <table class="table table-bordered table-hover table-sm">
            <thead class="table-light">
                <tr>
                    <th>Nama Santri</th>
                    <th>Kelas</th>
                    <th>Tanggal</th>
                    <th>Alasan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($perizinan as $p)
                    <tr>
                        <td>{{ $p->santri->nama_lengkap }}</td>
                        <td>{{ $p->santri->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_pengajuan)->translatedFormat('d M Y') }}</td>
                        <td>{{ $p->alasan_izin }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ $p->status_persetujuan }}</span>
                        </td>
                        <td>
                            <form action="{{ route('ustadz.perizinan.setujui', $p->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status_persetujuan" value="Disetujui">
                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui izin ini?')">Setujui</button>
                            </form>

                            <form action="{{ route('ustadz.perizinan.setujui', $p->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status_persetujuan" value="Ditolak">
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak izin ini?')">Tolak</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">
            Tidak ada pengajuan izin yang menunggu persetujuan hari ini.
        </div>
    @endif
</div>
@endsection