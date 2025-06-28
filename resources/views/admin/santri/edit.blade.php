@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Data Santri: {{ $santri->nama_lengkap }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.santri.update', $santri->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') {{-- Penting untuk metode UPDATE --}}

        <div class="mb-3">
            <label for="nisn" class="form-label">NISN</label>
            <input type="text" class="form-control" id="nisn" name="nisn" value="{{ old('nisn', $santri->nisn) }}" required>
        </div>
        <div class="mb-3">
            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $santri->nama_lengkap) }}" required>
        </div>
        <div class="mb-3">
            <label for="nama_panggilan" class="form-label">Nama Panggilan</label>
            <input type="text" class="form-control" id="nama_panggilan" name="nama_panggilan" value="{{ old('nama_panggilan', $santri->nama_panggilan) }}">
        </div>
        <div class="mb-3">
            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $santri->tempat_lahir) }}" required>
        </div>
        <div class="mb-3">
            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $santri->tanggal_lahir ? $santri->tanggal_lahir->format('Y-m-d') : '') }}" required>
        </div>
        <div class="mb-3">
            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
            <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                <option value="">Pilih Jenis Kelamin</option>
                <option value="Laki-laki" {{ old('jenis_kelamin', $santri->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ old('jenis_kelamin', $santri->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="agama" class="form-label">Agama</label>
            <input type="text" class="form-control" id="agama" name="agama" value="{{ old('agama', $santri->agama) }}" required>
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="3" required>{{ old('alamat', $santri->alamat) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="no_hp_santri" class="form-label">Nomor HP Santri</label>
            <input type="text" class="form-control" id="no_hp_santri" name="no_hp_santri" value="{{ old('no_hp_santri', $santri->no_hp_santri) }}">
        </div>
        <div class="mb-3">
            <label for="angkatan_masuk" class="form-label">Angkatan Masuk</label>
            <input type="text" class="form-control" id="angkatan_masuk" name="angkatan_masuk" value="{{ old('angkatan_masuk', $santri->angkatan_masuk) }}" required>
        </div>
        <div class="mb-3">
            <label for="status_aktif" class="form-label">Status Aktif</label>
            <select class="form-control" id="status_aktif" name="status_aktif" required>
                <option value="Aktif" {{ old('status_aktif', $santri->status_aktif) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Non-aktif" {{ old('status_aktif', $santri->status_aktif) == 'Non-aktif' ? 'selected' : '' }}>Non-aktif</option>
                <option value="Lulus" {{ old('status_aktif', $santri->status_aktif) == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                <option value="Dikeluarkan" {{ old('status_aktif', $santri->status_aktif) == 'Dikeluarkan' ? 'selected' : '' }}>Dikeluarkan</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="kelas_id" class="form-label">Kelas</label>
            <select class="form-control" id="kelas_id" name="kelas_id">
                <option value="">Pilih Kelas</option>
                @foreach ($kelas as $k)
                    <option value="{{ $k->id }}" {{ old('kelas_id', $santri->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="asrama_id" class="form-label">Asrama</label>
            <select class="form-control" id="asrama_id" name="asrama_id">
                <option value="">Pilih Asrama</option>
                @foreach ($asrama as $a)
                    <option value="{{ $a->id }}" {{ old('asrama_id', $santri->asrama_id) == $a->id ? 'selected' : '' }}>{{ $a->nama_asrama }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="foto_profil" class="form-label">Foto Profil (Biarkan kosong jika tidak ingin mengubah)</label>
            <input type="file" class="form-control" id="foto_profil" name="foto_profil" accept="image/*">
            @if ($santri->foto_profil)
                <img src="{{ asset($santri->foto_profil) }}" alt="Foto Profil" class="img-thumbnail mt-2" style="max-width: 150px;">
            @endif
        </div>
        <button type="submit" class="btn btn-primary">Update Santri</button>
        <a href="{{ route('admin.santri.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection