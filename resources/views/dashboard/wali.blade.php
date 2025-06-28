@extends('layouts.app') {{-- Pastikan Anda memiliki layout 'app' atau sesuaikan --}}

@section('title', 'Dashboard Wali Santri')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Dashboard Wali Santri</h1>

    <div class="row">

        {{-- Selamat Datang --}}
        <div class="col-12 mb-4">
            <div class="card shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Selamat Datang!</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Halo, {{ Auth::user()->name }}
                            </div>
                            <p class="mt-2 mb-0 text-muted">Selamat datang di dashboard Wali Santri. Di sini Anda dapat memantau perkembangan dan informasi terkait putra/putri Anda.</p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-restroom fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kartu Info: Informasi Anak --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Informasi Anak</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Lihat Profil Putra/Putri</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-child fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <div class="mt-3 text-right">
                       <a href="{{ route('wali.santri.info') }}"class="btn btn-sm btn-success">Lihat Info Anak</a>

                    </div>
                </div>
            </div>
        </div>

        {{-- Kartu Info: Pembayaran --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Pembayaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Cek Status Pembayaran</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <div class="mt-3 text-right">
                        <a href="{{ route('wali.pembayaran.index') }}" class="btn btn-sm btn-success">Cek Pembayaran</a>

                    </div>
                </div>
            </div>
        </div>

        {{-- Kartu Info: Nilai Anak --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Nilai Anak</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Lihat Perkembangan Akademik</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <div class="mt-3 text-right">
                       <a href="{{ route('wali.nilai.index') }}" class="btn btn-primary">Lihat Nilai</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kartu Info: Kehadiran Anak --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Kehadiran Anak</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Pantau Presensi Putra/Putri</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <div class="mt-3 text-right">
                       <a href="{{ route('wali.kehadiran.index') }}" class="btn btn-sm btn-warning">Lihat Detail</a>

                    </div>
                </div>
            </div>
        </div>

        {{-- Kartu Info: Ajukan Perizinan --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Perizinan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Ajukan Izin untuk Anak</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-signature fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <div class="mt-3 text-right">
                        <a href="{{ route('wali.perizinan.index') }}" class="btn btn-sm btn-danger">Lihat Perizinan</a>


                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Anda bisa menambahkan grafik, tabel, atau informasi lainnya di sini --}}

</div>
@endsection