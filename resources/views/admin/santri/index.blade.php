@extends('layouts.app') {{-- Asumsikan Anda memiliki layout dasar --}}

@section('content')
<div class="container">
    <h1>Manajemen Data Santri</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.santri.create') }}" class="btn btn-primary mb-3">Tambah Santri Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>NISN</th>
                <th>Nama Lengkap</th>
                <th>Kelas</th>
                <th>Asrama</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($santri as $s)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $s->nisn }}</td>
                <td>{{ $s->nama_lengkap }}</td>
                <td>{{ $s->kelas->nama_kelas ?? '-' }}</td> {{-- Tampilkan nama kelas, jika ada --}}
                <td>{{ $s->asrama->nama_asrama ?? '-' }}</td> {{-- Tampilkan nama asrama, jika ada --}}
                <td>{{ $s->status_aktif }}</td>
                <td>
                    <a href="{{ route('admin.santri.show', $s->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('admin.santri.edit', $s->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.santri.destroy', $s->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus santri ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">Tidak ada data santri.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $santri->links() }} {{-- Untuk pagination --}}
</div>
@endsection