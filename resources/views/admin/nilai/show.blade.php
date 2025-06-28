@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Nilai Santri</h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Santri:</strong> {{ $nilai->santri->nama_lengkap ?? 'N/A' }}</p>
            <p><strong>Mata Pelajaran:</strong> {{ $nilai->mataPelajaran->nama_mapel ?? 'N/A' }}</p>
            <p><strong>Nilai Hafalan:</strong> {{ $nilai->nilai_hafalan }}</p>
            <p><strong>Nilai Pembacaan:</strong> {{ $nilai->nilai_pembacaan }}</p>
            <p><strong>Nilai Pemahaman:</strong> {{ $nilai->nilai_pemahaman }}</p>
            <p><strong>Semester:</strong> {{ $nilai->semester }}</p>
            <p><strong>Tahun Ajaran:</strong> {{ $nilai->tahun_ajaran }}</p>
            <p><strong>Catatan Ustadz:</strong> {{ $nilai->catatan_ustadz ?? '-' }}</p>
        </div>
    </div>

    @if ($nilai && $nilai->id)
        <a href="{{ route('admin.nilai.edit', $nilai->id) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('admin.nilai.destroy', $nilai->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data nilai ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus</button>
        </form>
    @else
        <div class="alert alert-warning" role="alert">
            Data nilai tidak lengkap atau tidak ditemukan untuk diedit/dihapus.
        </div>
    @endif
    <a href="{{ route('admin.nilai.index') }}" class="btn btn-secondary">Kembali ke Daftar Nilai</a>
</div>
@endsection