@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Kategori Konten: {{ $kategoriKonten->nama_kategori }}</h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Nama Kategori:</strong> {{ $kategoriKonten->nama_kategori }}</p>
            <p><strong>Deskripsi:</strong> {{ $kategoriKonten->deskripsi ?? '-' }}</p>
        </div>
    </div>

    <a href="{{ route('admin.kategori-konten.edit', $kategoriKonten->id) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('admin.kategori-konten.destroy', $kategoriKonten->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="{{ route('admin.kategori-konten.index') }}" class="btn btn-secondary">Kembali ke Daftar Kategori Konten</a>
</div>
@endsection