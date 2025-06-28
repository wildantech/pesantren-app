@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manajemen Data Nilai</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.nilai.create') }}" class="btn btn-primary mb-3">Tambah Nilai Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Santri</th>
                <th>Mata Pelajaran</th>
                <th>Hafalan</th>
                <th>Pembacaan</th>
                <th>Pemahaman</th>
                <th>Semester</th>
                <th>Tahun Ajaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($nilai as $nl)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $nl->santri->nama_lengkap ?? 'N/A' }}</td>
                <td>{{ $nl->mataPelajaran->nama_mapel ?? 'N/A' }}</td>
                <td>{{ $nl->nilai_hafalan ?? '-' }}</td>
                <td>{{ $nl->nilai_pembacaan ?? '-' }}</td>
                <td>{{ $nl->nilai_pemahaman ?? '-' }}</td>
                <td>{{ $nl->semester ?? '-' }}</td>
                <td>{{ $nl->tahun_ajaran ?? '-' }}</td>
                <td>
                    <a href="{{ route('admin.nilai.show', $nl->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('admin.nilai.edit', $nl->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.nilai.destroy', $nl->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data nilai ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9">Tidak ada data nilai.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $nilai->links() }}
</div>
@endsection
