@extends('layouts.app')

@section('title', 'Form Presensi Ustadz')

@section('content')
<div class="container">
    <h1 class="mb-4">Form Presensi Santri</h1>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('ustadz.kehadiran.simpan', ['jadwal_id' => $jadwal->id]) }}" method="POST">
        @csrf

        {{-- Hidden fields untuk koneksi jadwal --}}
        <input type="hidden" name="tanggal" value="{{ date('Y-m-d') }}">
        <input type="hidden" name="mata_pelajaran_id" value="{{ $jadwal->mata_pelajaran_id }}">
        <input type="hidden" name="kelas_id" value="{{ $jadwal->kelas_id }}">
        <input type="hidden" name="jam_ke" value="{{ $jadwal->jam_ke }}">

        {{-- Info jadwal untuk ustadz --}}
        <div class="mb-3">
            <p>
                Mapel: <strong>{{ $jadwal->mataPelajaran->nama_mapel ?? '-' }}</strong><br>
                Kelas: <strong>{{ $jadwal->kelas->nama_kelas ?? '-' }}</strong><br>
                Jam: <strong>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</strong>
            </p>
        </div>

        {{-- Tabel input status kehadiran santri --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Nama Santri</th>
                        <th class="text-center">H</th>
                        <th class="text-center">I</th>
                        <th class="text-center">S</th>
                        <th class="text-center">A</th>
                        <th class="text-center">T</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($santris as $santri)
                        <tr>
                            <td>{{ $santri->nama_lengkap }}</td>
                            @foreach (['H' => 'Hadir', 'I' => 'Izin', 'S' => 'Sakit', 'A' => 'Alpa', 'T' => 'Telat'] as $key => $label)
                                <td class="text-center">
                                    <input type="radio" name="presensi[{{ $santri->id }}]" value="{{ $key }}" required>
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada santri dalam kelas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tombol aksi --}}
        <div class="mt-4">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan Presensi
            </button>
            <a href="{{ route('ustadz.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection