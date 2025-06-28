@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manajemen Data Konten Informasi</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.konten-informasi.create') }}" class="btn btn-primary mb-3">Tambah Konten Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Tanggal Publikasi</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kontenInformasi as $ki)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $ki->judul }}</td>
                <td>{{ $ki->kategoriKonten->nama_kategori ?? 'Tidak Berkategori' }}</td>
                <td>{{ $ki->penulis->name ?? '-' }}</td> {{-- jika relasi ke User --}}

                <td>{{ \Carbon\Carbon::parse($ki->tanggal_publikasi)->format('d-m-Y') ?? '-' }}</td>
                <td>
                    @if ($ki->gambar)
                        <img src="{{ asset('storage/' . $ki->gambar) }}" alt="{{ $ki->judul }}" style="max-width: 100px; height: auto;">
                    @else
                        Tidak ada gambar
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.konten-informasi.show', $ki->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('admin.konten-informasi.edit', $ki->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.konten-informasi.destroy', $ki->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data konten ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">Tidak ada data konten informasi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $kontenInformasi->links() }}
</div>
@endsection