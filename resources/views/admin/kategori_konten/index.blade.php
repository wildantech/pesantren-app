@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manajemen Data Kategori Konten</h1>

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

    <a href="{{ route('admin.kategori-konten.create') }}" class="btn btn-primary mb-3">Tambah Kategori Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kategoriKonten as $kk)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $kk->nama_kategori }}</td>
                <td>{{ $kk->deskripsi ?? '-' }}</td>
                <td>
                    <a href="{{ route('admin.kategori-konten.show', $kk->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('admin.kategori-konten.edit', $kk->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.kategori-konten.destroy', $kk->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4">Tidak ada data kategori konten.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $kategoriKonten->links() }}
</div>
@endsection