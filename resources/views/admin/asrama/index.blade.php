@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manajemen Data Asrama</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <a href="{{ route('admin.asrama.create') }}" class="btn btn-primary mb-3">Tambah Asrama Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Asrama</th>
                <th>Jenis Asrama</th>
                <th>Kapasitas</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($asrama as $a)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $a->nama_asrama }}</td>
                <td>{{ $a->jenis_asrama }}</td>
                <td>{{ $a->kapasitas }}</td>
                <td>{{ $a->lokasi ?? '-' }}</td>
                <td>
                    <a href="{{ route('admin.asrama.show', $a->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('admin.asrama.edit', $a->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.asrama.destroy', $a->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus asrama ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $asrama->links() }}
</div>
@endsection