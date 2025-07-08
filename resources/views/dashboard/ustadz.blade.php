@extends('layouts.app')

@section('title', 'Dashboard Ustaz')

@section('content')
<div class="container">
    <div class="mb-5">
        <h1 class="mb-3">Selamat Datang, Ustaz!</h1>
        <p class="lead">Ini adalah halaman dashboard khusus untuk peran Ustaz. Anda dapat mengelola berbagai aktivitas santri.</p>
    </div>

    {{-- Jadwal Hari Ini --}}
    <div class="mb-4">
        <h3 class="mb-3">Jadwal Mengajar Hari Ini</h3>

        @isset($jadwalHariIni)
            @if ($jadwalHariIni->isEmpty())
                <div class="alert alert-info">Tidak ada jadwal mengajar untuk hari ini.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Jam</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jadwalHariIni as $jadwal)
                                <tr>
                                    <td>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                                    <td>{{ $jadwal->kelas->nama_kelas ?? '-' }}</td>
                                    <td>{{ $jadwal->mataPelajaran->nama_mapel ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('ustadz.presensi.form', ['jadwal' => $jadwal->id, 'mata_pelajaran_id' => $jadwal->mata_pelajaran_id]) }}" class="btn btn-sm btn-primary">
                                            Isi Presensi
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @else
            <div class="alert alert-warning">Data jadwal belum tersedia atau belum dikirim dari controller.</div>
        @endisset
    </div>

    {{-- Fitur Kartu Akses --}}
    <div class="row g-4 mb-4">
        {{-- Setoran Hafalan --}}
        <div class="col-md-6 col-lg-4">
            <div class="card border-left-primary shadow h-100">
                <div class="card-body text-center d-flex flex-column align-items-center">
                    <i class="fas fa-book-reader fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Input Setoran</h5>
                    <p class="card-text">Kelola progres hafalan santri sesuai mata pelajaran.</p>
                    <a href="{{ route('hafalan_santri.index') }}" class="btn btn-sm btn-primary mt-auto">
                        Input Setoran
                    </a>
                </div>
            </div>
        </div>

        {{-- Input Nilai --}}
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center d-flex flex-column align-items-center">
                    <i class="fas fa-edit fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Input Nilai</h5>
                    <p class="card-text">Masukkan dan kelola nilai santri untuk sesi pembelajaran.</p>
                    <a href="{{ route('ustadz.nilai.index') }}" class="btn btn-primary mt-auto">Kelola Nilai</a>
                </div>
            </div>
        </div>

        {{-- Catat Pelanggaran --}}
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center d-flex flex-column align-items-center">
                    <i class="fas fa-exclamation-circle fa-3x text-danger mb-3"></i>
                    <h5 class="card-title">Catat Pelanggaran</h5>
                    <p class="card-text">Laporkan pelanggaran yang dilakukan santri.</p>
                    <a href="{{ route('ustadz.pelanggaran.index') }}" class="btn btn-danger mt-auto">Catat Pelanggaran</a>
                </div>
            </div>
        </div>

        {{-- Input Kehadiran --}}
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center d-flex flex-column align-items-center">
                    <i class="fas fa-user-check fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Input Kehadiran</h5>
                    <p class="card-text">Catat kehadiran santri setiap sesi.</p>
                    <a href="{{ route('ustadz.kehadiran.index') }}" class="btn btn-success mt-auto">Input Kehadiran</a>
                </div>
            </div>
        </div>

        {{-- Lihat Jadwal --}}
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center d-flex flex-column align-items-center">
                    <i class="fas fa-calendar-alt fa-3x text-info mb-3"></i>
                    <h5 class="card-title">Lihat Jadwal</h5>
                    <p class="card-text">Tinjau jadwal pelajaran hari ini dan mendatang.</p>
                    <a href="{{ route('ustadz.jadwal.index') }}" class="btn btn-info mt-auto">Lihat Jadwal</a>
                </div>
            </div>
        </div>

        {{-- Kelola Perizinan --}}
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center d-flex flex-column align-items-center">
                    <i class="fas fa-hand-holding fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Kelola Perizinan</h5>
                    <p class="card-text">Setujui atau tolak permohonan izin dari santri.</p>
                    <a href="{{ route('ustadz.perizinan.index') }}" class="btn btn-warning mt-auto">Kelola Perizinan</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection