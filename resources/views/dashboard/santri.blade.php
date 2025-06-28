{{-- Contoh File: resources/views/dashboard/santri.blade.php atau partial navigasi --}}

@extends('layouts.app') {{-- Asumsi menggunakan layout utama --}}

@section('content')
<div class="container">
    <h1>Dashboard Santri</h1>
    <p>Selamat datang, {{ Auth::user()->name }}!</p>

    {{-- Kartu atau link navigasi --}}
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Jadwal Pelajaran</h5>
                    <p class="card-text">Lihat jadwal pelajaran harian Anda.</p>
                    <a href="{{ route('santri.jadwal') }}" class="btn btn-primary">Lihat Jadwal</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Nilai Akademik</h5>
                    <p class="card-text">Periksa nilai-nilai mata pelajaran Anda.</p>
                    <a href="{{ route('santri.nilai') }}" class="btn btn-primary">Lihat Nilai</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Riwayat Kehadiran</h5>
                    <p class="card-text">Pantau catatan kehadiran Anda di setiap pelajaran.</p>
                    {{-- PERBAIKAN PENTING DI SINI --}}
                    <a href="{{ route('santri.kehadiran.index') }}" class="btn btn-primary">Lihat Kehadiran</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mt-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Catatan Pelanggaran</h5>
                    <p class="card-text">Lihat catatan pelanggaran yang mungkin Anda miliki.</p>
                    <a href="{{ route('santri.pelanggaran') }}" class="btn btn-primary">Lihat Pelanggaran</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mt-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Pengajuan Perizinan</h5>
                    <p class="card-text">Ajukan perizinan atau lihat status perizinan Anda.</p>
                    <a href="{{ route('santri.perizinan') }}" class="btn btn-primary">Ajukan Perizinan</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
