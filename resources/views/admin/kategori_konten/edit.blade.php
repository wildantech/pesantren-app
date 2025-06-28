@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Data Kategori Konten: {{ $kategoriKonten->nama_kategori }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.kategori-konten.update', $kategoriKonten->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_kategori" class="form-label">Nama Kategori</label>
            <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $kategoriKonten->nama_kategori) }}" required>
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $kategoriKonten->deskripsi) }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update Kategori</button>
        <a href="{{ route('admin.kategori-konten.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection