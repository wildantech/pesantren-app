@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manajemen Data Ustadz</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.ustadz.create') }}" class="btn btn-primary mb-3">Tambah Ustadz Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Spesialisasi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ustadz as $u)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $u->nip }}</td>
                <td>{{ $u->nama_lengkap }}</td>
                <td>{{ $u->email ?? '-' }}</td>
                <td>{{ $u->spesialisasi ?? '-' }}</td>
                <td>{{ $u->status_aktif }}</td>
                <td>
                    <a href="{{ route('admin.ustadz.show', $u->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('admin.ustadz.edit', $u->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.ustadz.destroy', $u->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ustadz ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">Tidak ada data ustadz.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $ustadz->links() }}
</div>
@endsection