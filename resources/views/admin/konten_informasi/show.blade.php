@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Konten Informasi: {{ $kontenInformasi->judul }}</h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Judul:</strong> {{ $kontenInformasi->judul }}</p>
            <p><strong>Kategori:</strong> {{ $kontenInformasi->kategoriKonten->nama_kategori ?? 'Tidak Berkategori' }}</p>
            <p><strong>Isi Konten:</strong></p>
            <div class="border p-3 mb-3">
                {!! nl2br(e($kontenInformasi->isi_konten)) !!} {{-- Menggunakan nl2br dan e untuk menampilkan teks dengan baris baru --}}
            </div>
            @if ($kontenInformasi->gambar)
                <p><strong>Gambar:</strong></p>
                <img src="{{ asset('storage/' . $kontenInformasi->gambar) }}" alt="{{ $kontenInformasi->judul }}" class="img-fluid mb-3">
            @else
                <p><strong>Gambar:</strong> Tidak ada gambar</p>
            @endif
            <p><strong>Penulis:</strong> {{ $kontenInformasi->penulis->name ?? '-' }}</p>
            <p><strong>Tanggal Publikasi:</strong> {{ \Carbon\Carbon::parse($kontenInformasi->tanggal_publikasi)->format('d-m-Y') ?? '-' }}</p>
            <p><strong>Dibuat pada:</strong> {{ \Carbon\Carbon::parse($kontenInformasi->created_at)->format('d-m-Y H:i:s') }}</p>
            <p><strong>Terakhir Diperbarui:</strong> {{ \Carbon\Carbon::parse($kontenInformasi->updated_at)->format('d-m-Y H:i:s') }}</p>
        </div>
    </div>

    <a href="{{ route('admin.konten-informasi.edit', $kontenInformasi->id) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('admin.konten-informasi.destroy', $kontenInformasi->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data konten ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="{{ route('admin.konten-informasi.index') }}" class="btn btn-secondary">Kembali ke Daftar Konten Informasi</a>
</div>
@endsection