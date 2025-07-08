@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manajemen Data Wali Santri</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.walis.create') }}" class="btn btn-primary mb-3">Tambah Wali Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Wali</th>
                <th>Nomor HP</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Santri Diasuh</th>
                <th>Hubungan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($walis as $wali)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $wali->nama_wali }}</td>
                <td>{{ $wali->no_hp_wali }}</td>
                <td>{{ $wali->email_wali ?? '-' }}</td>
                <td>{{ $wali->alamat_wali ?? '-' }}</td>
                
                <td>
                    @forelse ($wali->santri as $santri)
                        • {{ $santri->nama_lengkap }}<br>
                    @empty
                        <em>- Tidak ada santri -</em>
                    @endforelse
                </td>

                <td>{{ $wali->hubungan_dengan_santri }}</td>
                <td>
                    <a href="{{ route('admin.walis.show', $wali->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('admin.walis.edit', $wali->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.walis.destroy', $wali->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $walis->links() }}
</div>
@endsection