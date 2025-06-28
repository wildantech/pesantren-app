@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Data Asrama: {{ $asrama->nama_asrama }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.asrama.update', $asrama->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_asrama" class="form-label">Nama Asrama</label>
            <input type="text" class="form-control" id="nama_asrama" name="nama_asrama" value="{{ old('nama_asrama', $asrama->nama_asrama) }}" required>
        </div>
        <div class="mb-3">
            <label for="jenis_asrama" class="form-label">Jenis Asrama</label>
            <select class="form-control" id="jenis_asrama" name="jenis_asrama" required>
                <option value="Putra" {{ old('jenis_asrama', $asrama->jenis_asrama) == 'Putra' ? 'selected' : '' }}>Putra</option>
                <option value="Putri" {{ old('jenis_asrama', $asrama->jenis_asrama) == 'Putri' ? 'selected' : '' }}>Putri</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="kapasitas" class="form-label">Kapasitas</label>
            <input type="number" class="form-control" id="kapasitas" name="kapasitas" value="{{ old('kapasitas', $asrama->kapasitas) }}" required min="1">
        </div>
        <div class="mb-3">
            <label for="lokasi" class="form-label">Lokasi</label>
            <input type="text" class="form-control" id="lokasi" name="lokasi" value="{{ old('lokasi', $asrama->lokasi) }}">
        </div>
       
        
        <button type="submit" class="btn btn-primary">Update Asrama</button>
        <a href="{{ route('admin.asrama.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection