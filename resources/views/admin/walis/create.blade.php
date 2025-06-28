@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Wali Santri Baru</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.walis.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_wali" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama_wali" name="nama_wali" value="{{ old('nama_wali') }}" required>
        </div>
        <div class="mb-3">
            <label for="no_hp_wali" class="form-label">Nomor HP</label>
            <input type="text" class="form-control" id="no_hp_wali" name="no_hp_wali" value="{{ old('no_hp_wali') }}" required>
        </div>
        <div class="mb-3">
            <label for="email_wali" class="form-label">Email</label>
            <input type="email_wali" class="form-control" id="email_wali" name="email_wali" value="{{ old('email_wali') }}">
        </div>
        <div class="mb-3">
            <label for="alamat_wali" class="form-label">Alamat</label>
            <textarea class="form-control" id="alamat_wali" name="alamat_wali" required>{{ old('alamat_wali', $wali->alamat_wali ?? '') }}</textarea>
        </div>
        <div class="mb-3">
            <label for="hubungan_dengan_santri" class="form-label">Hubungan dengan Santri</label>
            <input type="text" class="form-control" id="hubungan_dengan_santri" name="hubungan_dengan_santri" value="{{ old('hubungan_dengan_santri') }}" required placeholder="Contoh: Ayah, Ibu, Kakek, dll.">
        </div>
       
    
        <div class="mb-3">
            <label for="santri_id" class="form-label">Santri yang Diasuh</label>
            <select class="form-control" id="santri_id" name="santri_id" required>
                <option value="">Pilih Santri</option>
                @foreach ($santri as $s)
                    <option value="{{ $s->id }}" {{ old('santri_id') == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} (NISN: {{ $s->nisn }})</option>
                @endforeach
            </select>
        </div>
       
        <button type="submit" class="btn btn-primary">Simpan Wali</button>
        <a href="{{ route('admin.walis.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection