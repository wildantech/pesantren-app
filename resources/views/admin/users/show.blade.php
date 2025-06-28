@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Santri: {{ $santri->nama_lengkap }}</h1>

    <div class="card mb-4">
        <div class="card-body">
            @if ($santri->foto_profil)
                <img src="{{ asset($santri->foto_profil) }}" alt="Foto Profil" class="img-thumbnail mb-3" style="max-width: 200px;">
            @else
                <p>Tidak ada foto profil.</p>
            @endif

            <p><strong>NISN:</strong> {{ $santri->nisn }}</p>
            <p><strong>Nama Lengkap:</strong> {{ $santri->nama_lengkap }}</p>
            <p><strong>Nama Panggilan:</strong> {{ $santri->nama_panggilan ?? '-' }}</p>
            <p><strong>Tempat, Tanggal Lahir:</strong> {{ $santri->tempat_lahir }}, {{ $santri->tanggal_lahir ? $santri->tanggal_lahir->format('d M Y') : '-' }}</p>
            <p><strong>Jenis Kelamin:</strong> {{ $santri->jenis_kelamin }}</p>
            <p><strong>Agama:</strong> {{ $santri->agama }}</p>
            <p><strong>Alamat:</strong> {{ $santri->alamat }}</p>
            <p><strong>Nomor HP Santri:</strong> {{ $santri->no_hp_santri ?? '-' }}</p>
            <p><strong>Angkatan Masuk:</strong> {{ $santri->angkatan_masuk }}</p>
            <p><strong>Status Aktif:</strong> {{ $santri->status_aktif }}</p>
            <p><strong>Kelas:</strong> {{ $santri->kelas->nama_kelas ?? '-' }}</p>
            <p><strong>Asrama:</strong> {{ $santri->asrama->nama_asrama ?? '-' }}</p>
        </div>
    </div>

    <a href="{{ route('admin.santri.edit', $santri->id) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('admin.santri.destroy', $santri->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus santri ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="{{ route('admin.santri.index') }}" class="btn btn-secondary">Kembali ke Daftar Santri</a>
</div>
@endsection