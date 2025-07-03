@extends('layouts.app')

@php
    function warnaKartu($namaMapel) {
        $warnaList = ['primary', 'success', 'info', 'warning', 'danger', 'secondary', 'dark'];
        $index = crc32(strtolower($namaMapel)) % count($warnaList);
        return $warnaList[$index];
    }
@endphp

@section('title', 'Pengajuan & Riwayat Perizinan')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Pengajuan dan Riwayat Perizinan Saya</h1>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Pengajuan Izin Per Mapel --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Ajukan Perizinan Per Mapel</h6>
        </div>
        <div class="card-body">
            @if ($santri)
                <form method="GET" action="{{ route('santri.perizinan') }}" class="mb-4">
                    <div class="form-row">
                        <div class="col">
                            <label>Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai_izin" class="form-control" value="{{ request('tanggal_mulai_izin') }}" required>
                        </div>
                        <div class="col">
                            <label>Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai_izin" class="form-control" value="{{ request('tanggal_selesai_izin') }}" required>
                        </div>
                        <div class="col d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Tampilkan Jadwal</button>
                        </div>
                    </div>
                </form>

                @if ($jadwalDalamRentang->isNotEmpty())
                <form method="POST" action="{{ route('santri.perizinan.storeMapel') }}">
                    @csrf
                    <input type="hidden" name="tanggal_mulai_izin" value="{{ request('tanggal_mulai_izin') }}">
                    <input type="hidden" name="tanggal_selesai_izin" value="{{ request('tanggal_selesai_izin') }}">

                    <div class="form-group">
                        <label>Alasan Izin:</label>
                        <textarea name="alasan_izin" class="form-control" rows="3" required>{{ old('alasan_izin') }}</textarea>
                        @error('alasan_izin') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    @foreach ($jadwalDalamRentang as $tanggal => $list)
                        <div class="mb-4">
                            <h5 class="font-weight-bold">
                                {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d M Y') }}
                            </h5>
                            <div class="row">
                                @foreach ($list as $jadwal)
                                    @php $warna = warnaKartu($jadwal->mataPelajaran->nama_mapel); @endphp
                                    <div class="col-md-6">
                                        <div class="card bg-{{ $warna }} text-white shadow-sm h-100 mb-3">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="custom-control custom-checkbox mr-3">
                                                        <input type="checkbox" name="jadwal_ids[]" value="{{ $jadwal->id }}" class="custom-control-input" id="jadwal_{{ $jadwal->id }}">
                                                        <label class="custom-control-label" for="jadwal_{{ $jadwal->id }}"></label>
                                                    </div>
                                                    <div>
                                                        <h6 class="font-weight-bold mb-1">
                                                            {{ $jadwal->mataPelajaran->nama_mapel }}
                                                        </h6>
                                                        <p class="mb-0">
                                                            <span class="badge badge-light">Jam ke-{{ $jadwal->jam_ke }}</span><br>
                                                            <small>Pengampu: {{ $jadwal->ustadz->nama_lengkap ?? '-' }}</small>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <button type="submit" class="btn btn-success mt-3">Ajukan Izin Mapel</button>
                </form>
                @elseif(request()->filled(['tanggal_mulai_izin', 'tanggal_selesai_izin']))
                    <div class="alert alert-warning mt-3">Tidak ada jadwal ditemukan dalam rentang tanggal tersebut.</div>
                @endif
            @else
                <div class="alert alert-warning">Data santri tidak ditemukan untuk akun ini.</div>
            @endif
        </div>
    </div>

    {{-- Riwayat Perizinan --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Riwayat Perizinan</h6>
        </div>
        <div class="card-body">
            @if ($semuaPerizinan->isEmpty())
                <div class="alert alert-info text-center">Belum ada riwayat perizinan.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Tanggal Pengajuan</th>
                                <th>Jenis Izin</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Alasan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($semuaPerizinan as $izin)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($izin->tanggal_pengajuan)->format('d-m-Y') }}</td>
                                    <td>{{ $izin->jenis_izin }}</td>
                                    <td>{{ \Carbon\Carbon::parse($izin->tanggal_mulai_izin)->format('d-m-Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($izin->tanggal_selesai_izin)->format('d-m-Y') }}</td>
                                    <td>{{ $izin->alasan_izin }}</td>
                                    <td>{{ $izin->status_persetujuan }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <a href="{{ route('santri.dashboard') }}" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
</div>
@endsection

@push('scripts')
<style>
    .custom-control-input ~ .custom-control-label::before {
        height: 1.5rem;
        width: 1.5rem;
        border-radius: 0.3rem;
        border: 2px solid rgba(255,255,255,0.8);
        background-color: rgba(255,255,255,0.1);
    }

    .custom-control-input:checked ~ .custom-control-label::before {
        background-color: #ffffff;
        border-color: #28a745;
    }

    .card .badge-light {
        color: #333;
    }
</style>

<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
<script>
    $(document).ready(function () {
        $('#dataTable').DataTable();
    });
</script>
@endpush