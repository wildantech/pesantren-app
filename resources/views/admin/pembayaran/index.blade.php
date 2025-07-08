{{-- resources/views/admin/pembayaran/index.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manajemen Data Pembayaran</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tombol Tambah Pembayaran Baru dan Rekap Pembayaran --}}
    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('admin.pembayaran.create') }}" class="btn btn-primary">Tambah Pembayaran Baru</a>
        <a href="{{ route('admin.rekap.pembayaran.index') }}" class="btn btn-info">Rekap Pembayaran</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Santri</th>
                <th>Jenis Pembayaran</th>
                <th>Jumlah</th>
                <th>Tanggal Pembayaran</th>
                <th>Periode</th>
                <th>Status</th>
                <th>Bukti</th>
                <th>Metode</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pembayaran as $pb)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pb->santri->nama_lengkap ?? 'N/A' }}</td>
                <td>{{ $pb->jenis_pembayaran }}</td>
                <td>Rp {{ number_format($pb->jumlah_bayar, 2, ',', '.') }}</td>
                <td>{{ \Carbon\Carbon::parse($pb->tanggal_bayar)->format('d-m-Y') }}</td>
                <td>{{ $pb->periode ?? '-' }}</td>
                <td>{{ $pb->status_pembayaran ?? '-' }}</td>
                <td>
                    @if($pb->bukti_pembayaran)
                        <a href="{{ asset('storage/' . $pb->bukti_pembayaran) }}" target="_blank">Lihat</a>
                    @else
                        -
                    @endif
                </td>
                <td>{{ $pb->metode_pembayaran ?? '-' }}</td>
                <td>{{ $pb->keterangan ?? '-' }}</td>
                <td>
                    <a href="{{ route('admin.pembayaran.show', $pb->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('admin.pembayaran.edit', $pb->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <a href="{{ route('admin.pembayaran.cetak', $pb->id) }}" class="btn btn-secondary btn-sm" target="_blank">Cetak</a>

                    <form action="{{ route('admin.pembayaran.destroy', $pb->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pembayaran ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="12">Tidak ada data pembayaran.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $pembayaran->links() }}
</div>
@endsection
