@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Data Pelanggaran Santri</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pelanggaran.update', $pelanggaran->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="santri_id" class="form-label">Santri</label>
            <select class="form-control" id="santri_id" name="santri_id" required>
                <option value="">Pilih Santri</option>
                @foreach ($santri as $s)
                    <option value="{{ $s->id }}" {{ old('santri_id', $pelanggaran->santri_id) == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} (NISN: {{ $s->nisn }})</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="tanggal_pelanggaran" class="form-label">Tanggal Pelanggaran</label>
            <input type="date" class="form-control" id="tanggal_pelanggaran" name="tanggal_pelanggaran" value="{{ old('tanggal_pelanggaran', $pelanggaran->tanggal_pelanggaran) }}" required>
        </div>
        <div class="mb-3">
            <label for="jenis_pelanggaran" class="form-label">Jenis Pelanggaran</label>
            <select class="form-control" id="jenis_pelanggaran" name="jenis_pelanggaran" required>
                <option value="">Pilih Jenis</option>
                @foreach ($jenis_pelanggaran_options as $jenis)
                    <option value="{{ $jenis }}" {{ old('jenis_pelanggaran', $pelanggaran->jenis_pelanggaran) == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="deskripsi_pelanggaran" class="form-label">Deskripsi Pelanggaran</label>
            <textarea class="form-control" id="deskripsi_pelanggaran" name="deskripsi_pelanggaran" rows="4" required>{{ old('deskripsi_pelanggaran', $pelanggaran->deskripsi_pelanggaran) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="poin_pelanggaran" class="form-label">Poin Pelanggaran</label>
            <input type="number" class="form-control" id="poin_pelanggaran" name="poin_pelanggaran" value="{{ old('poin_pelanggaran', $pelanggaran->poin_pelanggaran) }}" required min="0">
        </div>
      
        <div class="mb-3">
            <label for="tindakan_disipliner" class="form-label">Tindakan Disipliner</label>
            <input type="text" class="form-control" id="tindakan_disipliner" name="tindakan_disipliner" value="{{ old('tindakan_disipliner', $pelanggaran->tindakan_disipliner ?? '') }}">
        </div>
        
        <button type="submit" class="btn btn-primary">Update Pelanggaran</button>
        <a href="{{ route('admin.pelanggaran.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection