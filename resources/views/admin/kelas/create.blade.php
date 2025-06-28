@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Kelas Baru</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.kelas.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_kelas" class="form-label">Nama Kelas</label>
            <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" value="{{ old('nama_kelas') }}" required>
        </div>
      
        <div class="mb-3">
            <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
            <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" value="{{ old('tahun_ajaran') }}" required placeholder="Contoh: 2023/2024">
        </div>
        <div class="mb-3">
           <label for="mustahiq_id" class="form-label">Wali Kelas (Ustadz)</label>
<select class="form-control" id="mustahiq_id" name="mustahiq_id">

                <option value="">Pilih Wali Kelas</option>
                @foreach ($ustadz as $u)
                    <option value="{{ $u->id }}" {{ old('mustahiq_id') == $u->id ? 'selected' : '' }}>{{ $u->nama_lengkap }} (NIP: {{ $u->nip }})</option>
                @endforeach
            </select>
        </div>
      
        <button type="submit" class="btn btn-primary">Simpan Kelas</button>
        <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection