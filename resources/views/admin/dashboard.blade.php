@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Dashboard Admin</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>
    </nav>

    <div class="row">
        {{-- Card Total Santri --}}
        <div class="col-md-3 mb-4"> {{-- Ubah col-md-4 menjadi col-md-3 --}}
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase fw-bold">Total Santri</div>
                            <div class="h2 mb-0">{{ $totalSantri }}</div>
                        </div>
                        <i class="fas fa-users fa-3x"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ route('admin.santri.index') }}">Lihat Detail</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        {{-- Card Total Ustadz --}}
        <div class="col-md-3 mb-4"> {{-- Ubah col-md-4 menjadi col-md-3 --}}
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase fw-bold">Total Ustadz</div>
                            <div class="h2 mb-0">{{ $totalUstadz }}</div>
                        </div>
                        <i class="fas fa-chalkboard-teacher fa-3x"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ route('admin.ustadz.index') }}">Lihat Detail</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        {{-- Card Perizinan Pending --}}
        <div class="col-md-3 mb-4"> {{-- Ubah col-md-4 menjadi col-md-3 --}}
            <div class="card bg-warning text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase fw-bold">Perizinan Pending</div>
                            <div class="h2 mb-0">{{ $perizinanPending }}</div>
                        </div>
                        <i class="fas fa-exclamation-triangle fa-3x"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ route('admin.perizinan.index') }}">Lihat Detail</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        {{-- Card Total Kitab / Mata Pelajaran --}}
        <div class="col-md-3 mb-4"> {{-- Tambahkan card ini --}}
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase fw-bold">Total Kitab</div>
                            <div class="h2 mb-0">{{ $totalKitab }}</div>
                        </div>
                        <i class="fas fa-book fa-3x"></i> {{-- Icon buku --}}
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ route('admin.mapel.index') }}">Lihat Detail</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian Pelanggaran Terbaru (tetap sama) --}}
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-gavel me-1"></i>
                    Pelanggaran Terbaru
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Santri</th>
                                <th>Jenis Pelanggaran</th>
                                <th>Deskripsi Singkat</th>
                             
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pelanggaranTerbaru as $pelanggaran)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($pelanggaran->tanggal_pelanggaran)->format('d-m-Y') }}</td>
                                <td>{{ $pelanggaran->santri->nama_lengkap ?? 'N/A' }}</td>
                                <td>{{ Str::limit($pelanggaran->jenis_pelanggaran, 30) }}</td> {{-- Optional: limit jenis pelanggaran --}}
                                <td>{{ Str::limit($pelanggaran->deskripsi_pelanggaran, 70) }}</td>
                               
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5">Tidak ada pelanggaran terbaru.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('admin.pelanggaran.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua Pelanggaran</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Anda bisa menambahkan lebih banyak widget atau grafik di sini --}}

</div>
@endsection