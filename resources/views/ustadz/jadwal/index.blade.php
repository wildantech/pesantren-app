@extends('layouts.app') {{-- Pastikan Anda menggunakan layout yang sesuai dengan Bootstrap/SB Admin --}}

@section('title', 'Jadwal Mengajar Saya')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Jadwal Mengajar Saya</h1>

    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tampilkan informasi Ustadz jika ada --}}
    @if ($ustadz)
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Ustadz</h6>
            </div>
            <div class="card-body">
                <p class="text-gray-800">Nama: <strong>{{ $ustadz->nama_lengkap ?? 'N/A' }}</strong></p>
                <p class="text-gray-800">NIP: <strong>{{ $ustadz->nip ?? 'N/A' }}</strong></p>
            </div>
        </div>
    @endif

    {{-- Bagian Daftar Jadwal Mengajar --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Jadwal Mengajar</h6>
        </div>
        <div class="card-body">
            {{-- PERHATIKAN INI: Jika $jadwal kosong, tampilkan pesan. --}}
            {{-- Karena $jadwal sudah dikelompokkan, $jadwal->isEmpty() akan bekerja jika tidak ada hari sama sekali. --}}
            @if ($jadwal->isEmpty())
                <div class="alert alert-info text-center">
                    Belum ada jadwal mengajar yang tersedia untuk Anda saat ini.
                </div>
            @else
                {{-- Iterasi berdasarkan hari --}}
                @foreach ($jadwal as $hari => $jadwalPerHari)
                    <h5 class="h5 font-weight-bold text-gray-700 mb-3 mt-4">{{ ucfirst($hari) }}</h5> {{-- Judul untuk setiap hari --}}
                    <div class="table-responsive mb-5">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Kelas</th>
                                    <th>Jam Mulai</th>
                                    <th>Jam Selesai</th>
                                    <th>Mata Pelajaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jadwalPerHari as $item) {{-- Iterasi setiap item jadwal di hari itu --}}
                                    <tr>
                                        <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}</td>
                                        <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    {{-- Asumsi ada rute dashboard Ustadz --}}
    <a href="{{ route('ustadz.dashboard') }}" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
</div>
@endsection
