@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Pembayaran</h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Santri:</strong> {{ $pembayaran->santri->nama_lengkap ?? 'N/A' }} (NISN: {{ $pembayaran->santri->nisn ?? 'N/A' }})</p>
            <p><strong>Jenis Pembayaran:</strong> {{ $pembayaran->jenis_pembayaran }}</p>
            <p><strong>Jumlah:</strong> Rp {{ number_format($pembayaran->jumlah_bayar, 2, ',', '.') }}</p>
            <p><strong>Tanggal Pembayaran:</strong> {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d-m-Y') }}</p>
            <p><strong>Metode Pembayaran:</strong> {{ $pembayaran->metode_pembayaran ?? '-' }}</p>
            <p><strong>Keterangan:</strong> {{ $pembayaran->keterangan ?? '-' }}</p>
        </div>
    </div>

    <a href="{{ route('admin.pembayaran.edit', $pembayaran->id) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('admin.pembayaran.destroy', $pembayaran->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pembayaran ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-secondary">Kembali ke Daftar Pembayaran</a>

   
      
</div>
@endsection