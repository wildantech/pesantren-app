@extends('layouts.app')

@section('title', 'Manajemen Pelanggaran Santri') {{-- Tambahkan title untuk tab browser --}}

@section('content')
<div class="row"> {{-- Menggunakan sistem grid Bootstrap untuk layout --}}
    <div class="col-12">
        <h2 class="mb-4">Manajemen Data Pelanggaran Santri</h2> {{-- Judul halaman konsisten --}}
    </div>
</div>

<div class="row mb-3"> {{-- Baris untuk tombol "Catat Pelanggaran Baru" --}}
    <div class="col-auto"> {{-- col-auto agar kolom menyesuaikan lebar kontennya --}}
        <a href="{{ route('admin.pelanggaran.create') }}" class="btn btn-primary">Catat Pelanggaran Baru</a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm"> {{-- Menggunakan Card untuk membungkus tabel, memberikan tampilan bersih --}}
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive"> {{-- Membuat tabel responsif agar tidak overflow di layar kecil --}}
                    <table class="table table-hover table-striped"> {{-- Kelas Bootstrap untuk tabel --}}
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Santri</th>
                                <th>Tanggal</th>
                                <th>Jenis Pelanggaran</th>
                                <th>Deskripsi</th>
                                <th>Poin</th>
                                <th>Tindakan Disipliner</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pelanggaran as $p)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $p->santri->nama_lengkap ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal_pelanggaran)->format('d-m-Y') }}</td>
                                <td>{{ $p->jenis_pelanggaran }}</td>
                                <td>{{ $p->deskripsi_pelanggaran }}</td>
                                <td>{{ $p->poin_pelanggaran }}</td>
                                <td>{{ $p->tindakan_disipliner ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.pelanggaran.show', $p->id) }}" class="btn btn-info btn-sm">Detail</a>
                                    <a href="{{ route('admin.pelanggaran.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('admin.pelanggaran.destroy', $p->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pelanggaran ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data pelanggaran.</td> {{-- text-center untuk rata tengah --}}
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                {{-- Pagination --}}
                <div class="d-flex justify-content-end"> {{-- Untuk menempatkan pagination di kanan --}}
                    {{ $pelanggaran->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection