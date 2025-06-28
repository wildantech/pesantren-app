@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Perizinan Santri</h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Santri:</strong> {{ $perizinan->santri->nama_lengkap ?? 'N/A' }} (NISN: {{ $perizinan->santri->nisn ?? 'N/A' }})</p>
            <p><strong>Jenis Izin:</strong> {{ $perizinan->jenis_izin }}</p>
            <p><strong>Alasan:</strong></p>
            <div class="border p-3 mb-3">
                {!! nl2br(e($perizinan->alasan_izin)) !!}
            </div>
            <p><strong>Tanggal Mulai:</strong> {{ \Carbon\Carbon::parse($perizinan->tanggal_mulai)->format('d-m-Y') }}</p>
            <p><strong>Tanggal Akhir:</strong> {{ $perizinan->tanggal_selesai_izin ? \Carbon\Carbon::parse($perizinan->tanggal_akhir)->format('d-m-Y') : '-' }}</p>
            <p><strong>Status Persetujuan:</strong>
                @if ($perizinan->status_persetujuan == 'Disetujui')
                    <span class="badge bg-success">{{ $perizinan->status_persetujuan }}</span>
                @elseif ($perizinan->status_persetujuan == 'Ditolak')
                    <span class="badge bg-danger">{{ $perizinan->status_persetujuan }}</span>
                @else
                    <span class="badge bg-warning">{{ $perizinan->status_persetujuan }}</span>
                @endif
            </p>
            <p><strong>Catatan Admin:</strong> {{ $perizinan->catatan_penyetuju ?? '-' }}</p>
            <p><strong>Dibuat pada:</strong> {{ \Carbon\Carbon::parse($perizinan->created_at)->format('d-m-Y H:i:s') }}</p>
            <p><strong>Terakhir Diperbarui:</strong> {{ \Carbon\Carbon::parse($perizinan->updated_at)->format('d-m-Y H:i:s') }}</p>
        </div>
    </div>

    <a href="{{ route('admin.perizinan.edit', $perizinan->id) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('admin.perizinan.destroy', $perizinan->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data perizinan ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="{{ route('admin.perizinan.index') }}" class="btn btn-secondary">Kembali ke Daftar Perizinan</a>
</div>
@endsection