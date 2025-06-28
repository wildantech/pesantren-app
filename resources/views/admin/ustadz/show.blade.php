@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Ustadz: {{ $ustadz->nama_lengkap }}</h1>

    <div class="card mb-4">
        <div class="card-body">
            @if ($ustadz->foto_profil)
                <img src="{{ asset($ustadz->foto_profil) }}" alt="Foto Profil" class="img-thumbnail mb-3" style="max-width: 200px;">
            @else
                <p>Tidak ada foto profil.</p>
            @endif

            <p><strong>NIP:</strong> {{ $ustadz->nip }}</p>
            <p><strong>Nama Lengkap:</strong> {{ $ustadz->nama_lengkap }}</p>
            <p><strong>Jenis Kelamin:</strong> {{ $ustadz->jenis_kelamin }}</p>
            <p><strong>Tempat, Tanggal Lahir:</strong> {{ $ustadz->tempat_lahir }}, {{ $ustadz->tanggal_lahir ? $ustadz->tanggal_lahir->format('d M Y') : '-' }}</p>
            <p><strong>Alamat:</strong> {{ $ustadz->alamat }}</p>
            <p><strong>Nomor HP:</strong> {{ $ustadz->no_hp ?? '-' }}</p>
            <p><strong>Email:</strong> {{ $ustadz->email ?? '-' }}</p>
            <p><strong>Spesialisasi:</strong> {{ $ustadz->spesialisasi ?? '-' }}</p>
            <p><strong>Status Aktif:</strong> {{ $ustadz->status_aktif }}</p>
        </div>
    </div>

    <a href="{{ route('admin.ustadz.edit', $ustadz->id) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('admin.ustadz.destroy', $ustadz->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ustadz ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="{{ route('admin.ustadz.index') }}" class="btn btn-secondary">Kembali ke Daftar Ustadz</a>
</div>
@endsection