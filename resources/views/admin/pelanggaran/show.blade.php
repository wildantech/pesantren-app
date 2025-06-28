@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Pelanggaran Santri</h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Santri:</strong> {{ $pelanggaran->santri->nama_lengkap ?? 'N/A' }} (NISN: {{ $pelanggaran->santri->nisn ?? 'N/A' }})</p>
            <p><strong>Tanggal Pelanggaran:</strong> {{ \Carbon\Carbon::parse($pelanggaran->tanggal_pelanggaran)->format('d-m-Y') }}</p>
            <p><strong>Jenis Pelanggaran:</strong> {{ $pelanggaran->jenis_pelanggaran }}</p>
            <p><strong>Deskripsi Pelanggaran:</strong></p>
            <div class="border p-3 mb-3">
                {!! nl2br(e($pelanggaran->deskripsi_pelanggaran)) !!}
            </div>
            <p><strong>Poin:</strong> {{ $pelanggaran->poin_pelanggaran }}</p>
            <p><strong>Tindakan Disipliner:</strong> {{ $pelanggaran->tindakan_disipliner ?? '-' }}</p>
           
            <p><strong>Dibuat pada:</strong> {{ \Carbon\Carbon::parse($pelanggaran->created_at)->format('d-m-Y H:i:s') }}</p>
            <p><strong>Terakhir Diperbarui:</strong> {{ \Carbon\Carbon::parse($pelanggaran->updated_at)->format('d-m-Y H:i:s') }}</p>
        </div>
    </div>

    <a href="{{ route('admin.pelanggaran.edit', $pelanggaran->id) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('admin.pelanggaran.destroy', $pelanggaran->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pelanggaran ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="{{ route('admin.pelanggaran.index') }}" class="btn btn-secondary">Kembali ke Daftar Pelanggaran</a>
</div>
@endsection