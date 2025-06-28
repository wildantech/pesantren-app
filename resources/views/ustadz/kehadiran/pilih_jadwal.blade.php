@extends('layouts.app')

@section('title', 'Pilih Jadwal Presensi')

@section('content')
<div class="container">
    <h2 class="mb-4">Pilih Jadwal</h2>

    <ul class="list-group">
        @forelse ($jadwals as $jadwal)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                {{ $jadwal->mapel->nama_mapel }} - {{ $jadwal->kelas->nama_kelas }}
                <a href="{{ route('ustadz.kehadiran.form', ['jadwal_id' => $jadwal->id]) }}" class="btn btn-sm btn-primary">Isi Presensi</a>
            </li>
        @empty
            <li class="list-group-item">Tidak ada jadwal tersedia.</li>
        @endforelse
    </ul>
</div>
@endsection
