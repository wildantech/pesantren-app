@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Data Konten Informasi: {{ $kontenInformasi->judul }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.konten-informasi.update', $kontenInformasi->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="kategori_konten_id" class="form-label">Kategori Konten</label>
            <select class="form-control" id="kategori_konten_id" name="kategori_konten_id">
                <option value="">Pilih Kategori (Opsional)</option>
                @foreach ($kategoriKonten as $kk)
                    <option value="{{ $kk->id }}" {{ old('kategori_konten_id', $kontenInformasi->kategori_konten_id) == $kk->id ? 'selected' : '' }}>{{ $kk->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $kontenInformasi->judul) }}" required>
        </div>
        <div class="mb-3">
            <label for="isi_konten" class="form-label">Isi Konten</label>
            <textarea class="form-control" id="isi_konten" name="isi_konten" rows="8" required>{{ old('isi_konten', $kontenInformasi->isi_konten) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar (Opsional)</label>
            @if ($kontenInformasi->gambar)
                <div class="mb-2">
                    Gambar saat ini: <br>
                    <img src="{{ asset('storage/' . $kontenInformasi->gambar) }}" alt="{{ $kontenInformasi->judul }}" style="max-width: 200px; height: auto;">
                </div>
            @endif
            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
            <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
        </div>
        <div class="mb-3">
            <label for="penulis_id" class="form-label">Penulis</label>
            <select class="form-control" id="penulis_id" name="penulis_id" required>
                <option value="">Pilih Penulis</option>
                @foreach ($penulis as $user)
                    <option value="{{ $user->id }}" {{ old('penulis_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="tanggal_publikasi" class="form-label">Tanggal Publikasi (Opsional)</label>
            <input type="date" class="form-control" id="tanggal_publikasi" name="tanggal_publikasi" value="{{ old('tanggal_publikasi', $kontenInformasi->tanggal_publikasi) }}">
        </div>
        <button type="submit" class="btn btn-primary">Update Konten</button>
        <a href="{{ route('admin.konten-informasi.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection