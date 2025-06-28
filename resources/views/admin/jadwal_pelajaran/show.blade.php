@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Jadwal Pelajaran</h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Mata Pelajaran:</strong> {{ $jadwalPelajaran->mataPelajaran->nama_mapel ?? 'N/A' }}</p>
            <p><strong>Guru Pengajar:</strong> {{ $jadwalPelajaran->ustadz->nama_lengkap ?? 'N/A' }}</p>
            <p><strong>Hari:</strong> {{ $jadwalPelajaran->hari }}</p>
            <p><strong>Jam Mulai:</strong> {{ \Carbon\Carbon::parse($jadwalPelajaran->jam_mulai)->format('H:i') }}</p>
            <p><strong>Jam Selesai:</strong> {{ \Carbon\Carbon::parse($jadwalPelajaran->jam_selesai)->format('H:i') }}</p>
           
           
        </div>
    </div>

    <a href="{{ route('admin.jadwal-pelajaran.edit', $jadwalPelajaran->id) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('admin.jadwal-pelajaran.destroy', $jadwalPelajaran->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data jadwal pelajaran ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="{{ route('admin.jadwal-pelajaran.index') }}" class="btn btn-secondary">Kembali ke Daftar Jadwal Pelajaran</a>
</div>
@endsection