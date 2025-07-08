@extends('layouts.app')

@section('title', 'Form Presensi Ustadz')

@section('content')
<div class="container">
    <h1 class="mb-4">Form Kehadiran Santri</h1>

    {{-- Alert Pesan Sukses / Gagal --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('ustadz.kehadiran.simpan', ['jadwal_id' => $jadwal->id]) }}" method="POST">
        @csrf

        {{-- 🔒 Hidden Inputs untuk Data Presensi --}}
        <input type="hidden" name="jadwal_id" value="{{ $jadwal->id }}">
        <input type="hidden" name="mata_pelajaran_id" value="{{ $jadwal->mata_pelajaran_id }}">
        <input type="hidden" name="kelas_id" value="{{ $jadwal->kelas_id }}">
        <input type="hidden" name="jam_ke" value="{{ $jadwal->jam_ke }}">
        <input type="hidden" name="tanggal" value="{{ now()->format('Y-m-d') }}">

        {{-- 🧾 Info Jadwal --}}
        <div class="mb-3 p-3 rounded border bg-light">
            <strong>Mata Pelajaran:</strong> {{ $jadwal->mataPelajaran->nama_mapel ?? '-' }}<br>
            <strong>Kelas:</strong> {{ $jadwal->kelas->nama_kelas ?? '-' }}<br>
            <strong>Jam:</strong> {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}<br>
            <strong>Tanggal:</strong> {{ now()->format('d-m-Y') }}
        </div>

        {{-- 👥 Presensi Santri --}}
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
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

        {{-- 📤 Tombol Submit --}}
        <div class="mt-4 d-flex gap-2">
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