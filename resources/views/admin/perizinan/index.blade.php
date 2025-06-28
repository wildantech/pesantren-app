@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manajemen Data Perizinan Santri</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.perizinan.create') }}" class="btn btn-primary mb-3">Ajukan Perizinan Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Santri</th>
                <th>Jenis Izin</th>
                <th>Alasan Izin</th>
                <th>Tanggal Pengajuan</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Status Persetujuan</th>
                <th>Catatan Penyetuju</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarPerizinan as $izin)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $izin->santri->nama_lengkap ?? '-' }}</td>
                <td>{{ $izin->jenis_izin }}</td>
                <td>{{ $izin->alasan_izin }}</td>
                <td>{{ \Carbon\Carbon::parse($izin->tanggal_pengajuan)->format('d-m-Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($izin->tanggal_mulai_izin)->format('d-m-Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($izin->tanggal_selesai_izin)->format('d-m-Y') }}</td>
                <td>{{ $izin->status_persetujuan }}</td>
                <td>{{ $izin->catatan_penyetuju ?? '-' }}</td>
                <td>
                    <a href="{{ route('admin.perizinan.show', $izin->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('admin.perizinan.edit', $izin->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.perizinan.destroy', $izin->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus data ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10">Tidak ada data perizinan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $daftarPerizinan->links() }}
</div>
@endsection