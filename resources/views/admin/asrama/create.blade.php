@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Asrama Baru</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.asrama.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_asrama" class="form-label">Nama Asrama</label>
            <input type="text" class="form-control" id="nama_asrama" name="nama_asrama" value="{{ old('nama_asrama') }}" required>
        </div>
        <div class="mb-3">
            <label for="jenis_asrama" class="form-label">Jenis Asrama</label>
            <select class="form-control" id="jenis_asrama" name="jenis_asrama" required>
                <option value="">Pilih Jenis</option>
                <option value="Putra" {{ old('jenis_asrama') == 'Putra' ? 'selected' : '' }}>Putra</option>
                <option value="Putri" {{ old('jenis_asrama') == 'Putri' ? 'selected' : '' }}>Putri</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="kapasitas" class="form-label">Kapasitas</label>
            <input type="number" class="form-control" id="kapasitas" name="kapasitas" value="{{ old('kapasitas') }}" required min="1">
        </div>
        <div class="mb-3">
            <label for="lokasi" class="form-label">Lokasi</label>
            <input type="text" class="form-control" id="lokasi" name="lokasi" value="{{ old('lokasi') }}">
        </div>
        
        <button type="submit" class="btn btn-primary">Simpan Asrama</button>
        <a href="{{ route('admin.asrama.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection