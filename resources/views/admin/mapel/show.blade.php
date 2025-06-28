@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Mata Pelajaran: {{ $mapel->nama_mapel }}</h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Nama Mata Pelajaran:</strong> {{ $mapel->nama_mapel }}</p>
            <p><strong>Deskripsi:</strong> {{ $mapel->deskripsi ?? '-' }}</p>
        </div>
    </div>

    <a href="{{ route('admin.mapel.edit', $mapel->id) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('admin.mapel.destroy', $mapel->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mata pelajaran ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="{{ route('admin.mapel.index') }}" class="btn btn-secondary">Kembali ke Daftar Mata Pelajaran</a>
</div>
@endsection