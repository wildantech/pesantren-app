@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manajemen Data Kelas</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary mb-3">Tambah Kelas Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kelas</th>
                
                <th>Tahun Ajaran</th>
                <th>Mustahiq</th>
                
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kelas as $k)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $k->nama_kelas }}</td>
                <td>{{ $k->tahun_ajaran }}</td>
                <td>{{ $k->ustadz->nama_lengkap ?? 'Belum Ditentukan' }}</td>
              
                <td>
                    <a href="{{ route('admin.kelas.show', ['kelas' => $k->id]) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('admin.kelas.edit', ['kelas' => $k->id]) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.kelas.destroy', ['kelas' => $k->id]) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">Tidak ada data kelas.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $kelas->links() }}
</div>
@endsection