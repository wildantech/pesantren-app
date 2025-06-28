@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manajemen Data Mata Pelajaran</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.mapel.create') }}" class="btn btn-primary mb-3">Tambah Mata Pelajaran Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Mata Pelajaran</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mataPelajaran as $mp)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $mp->nama_mapel }}</td>
                <td>{{ $mp->deskripsi ?? '-' }}</td>
                <td>
                    <a href="{{ route('admin.mapel.show', $mp->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('admin.mapel.edit', $mp->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.mapel.destroy', $mp->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mata pelajaran ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4">Tidak ada data mata pelajaran.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $mataPelajaran->links() }}
</div>
@endsection