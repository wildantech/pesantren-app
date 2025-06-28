@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manajemen Data Jadwal Pelajaran</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.jadwal-pelajaran.create') }}" class="btn btn-primary mb-3">Tambah Jadwal Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Mata Pelajaran</th>
                <th>Guru</th>
                <th>Hari</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jadwalPelajaran as $jp)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $jp->mataPelajaran->nama_mapel ?? 'N/A' }}</td>
                <td>{{ $jp->ustadz->nama_lengkap ?? 'N/A' }}</td>
                <td>{{ $jp->hari }}</td>
                <td>{{ \Carbon\Carbon::parse($jp->jam_mulai)->format('H:i') }}</td>
                <td>{{ \Carbon\Carbon::parse($jp->jam_selesai)->format('H:i') }}</td>
                
                <td>{{ $jp->kelas->nama_kelas ?? '-' }}</td>
                <td>
                    <a href="{{ route('admin.jadwal-pelajaran.show', $jp->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('admin.jadwal-pelajaran.edit', $jp->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.jadwal-pelajaran.destroy', $jp->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data jadwal pelajaran ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9">Tidak ada data jadwal pelajaran.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $jadwalPelajaran->links() }}
</div>
@endsection