{{-- resources/views/wali/pembayaran.blade.php --}}
@extends('layouts.app')
@section('title', 'Cek Pembayaran')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Cek Pembayaran Anak</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            @if ($pembayaran->count())
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis Pembayaran</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pembayaran as $item)
                   <tr>
    <td>{{ $item->tanggal_bayar?->format('d M Y') ?? '-' }}</td>
    <td>{{ $item->jenis_pembayaran ?? '-' }}</td>
    <td>Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
    <td>{{ $item->status_pembayaran ?? '-' }}</td>
</tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="alert alert-info">Belum ada data pembayaran.</div>
            @endif
        </div>
    </div>
</div>
@endsection