@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Data Ustadz: {{ $ustadz->nama_lengkap }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.ustadz.update', $ustadz->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nip" class="form-label">NIP</label>
            <input type="text" class="form-control" id="nip" name="nip" value="{{ old('nip', $ustadz->nip) }}" required>
        </div>
        <div class="mb-3">
            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $ustadz->nama_lengkap) }}" required>
        </div>
        <div class="mb-3">
            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
            <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                <option value="">Pilih Jenis Kelamin</option>
                <option value="Laki-laki" {{ old('jenis_kelamin', $ustadz->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ old('jenis_kelamin', $ustadz->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $ustadz->tempat_lahir) }}" required>
        </div>
        <div class="mb-3">
            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $ustadz->tanggal_lahir ? $ustadz->tanggal_lahir->format('Y-m-d') : '') }}" required>
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="3" required>{{ old('alamat', $ustadz->alamat) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="no_hp" class="form-label">Nomor HP</label>
            <input type="text" class="form-control" id="no_hp" name="no_hp" value="{{ old('no_hp', $ustadz->no_hp) }}">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $ustadz->email) }}">
        </div>
        <div class="mb-3">
            <label for="spesialisasi" class="form-label">Spesialisasi</label>
            <input type="text" class="form-control" id="spesialisasi" name="spesialisasi" value="{{ old('spesialisasi', $ustadz->spesialisasi) }}">
        </div>
        <div class="mb-3">
            <label for="status_aktif" class="form-label">Status Aktif</label>
            <select class="form-control" id="status_aktif" name="status_aktif" required>
                <option value="Aktif" {{ old('status_aktif', $ustadz->status_aktif) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Non-aktif" {{ old('status_aktif', $ustadz->status_aktif) == 'Non-aktif' ? 'selected' : '' }}>Non-aktif</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="foto_profil" class="form-label">Foto Profil (Biarkan kosong jika tidak ingin mengubah)</label>
            <input type="file" class="form-control" id="foto_profil" name="foto_profil" accept="image/*">
            @if ($ustadz->foto_profil)
                <img src="{{ asset($ustadz->foto_profil) }}" alt="Foto Profil" class="img-thumbnail mt-2" style="max-width: 150px;">
            @endif
        </div>
        <button type="submit" class="btn btn-primary">Update Ustadz</button>
        <a href="{{ route('admin.ustadz.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection