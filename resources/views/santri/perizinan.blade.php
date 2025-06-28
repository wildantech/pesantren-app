@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Form Pengajuan Perizinan</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Riwayat perizinan tampil di atas --}}
    @if(isset($semuaPerizinan) && $semuaPerizinan->count())
        <h5>Riwayat Perizinan Saya</h5>
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-sm">
                <thead class="table-light">
                    <tr>
                        <th>Jenis</th>
                        <th>Tgl Mulai</th>
                        <th>Tgl Selesai</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        <th>Diajukan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($semuaPerizinan as $izin)
                        <tr>
                            <td>{{ $izin->jenis_izin }}</td>
                            <td>{{ \Carbon\Carbon::parse($izin->tanggal_mulai_izin)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($izin->tanggal_selesai_izin)->format('d/m/Y') }}</td>
                            <td>{{ $izin->alasan_izin }}</td>
                            <td>
                                <span class="badge bg-{{ $izin->status_persetujuan == 'Disetujui' ? 'success' : ($izin->status_persetujuan == 'Ditolak' ? 'danger' : 'warning') }}">
                                    {{ $izin->status_persetujuan }}
                                </span>
                            </td>
                            <td>{{ $izin->tanggal_pengajuan ? \Carbon\Carbon::parse($izin->tanggal_pengajuan)->format('d/m/Y') : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- Form pengajuan --}}
    <form action="{{ route('santri.perizinan.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="jenis_izin" class="form-label">Jenis Izin</label>
            <select name="jenis_izin" id="jenis_izin" class="form-control" required>
                <option value="">-- Pilih Jenis Izin --</option>
                <option value="Izin Pulang">Izin Pulang</option>
                <option value="Izin Keluar Lingkungan">Izin Keluar Lingkungan</option>
                <option value="Izin Sakit">Izin Sakit</option>
                <option value="Izin Acara Keluarga">Izin Acara Keluarga</option>
                <option value="Lain-lain">Lain-lain</option>
            </select>
            @error('jenis_izin') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="alasan_izin" class="form-label">Alasan</label>
            <textarea name="alasan_izin" id="alasan_izin" class="form-control" rows="3" required>{{ old('alasan_izin') }}</textarea>
            @error('alasan_izin') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="tanggal_awal" class="form-label">Tanggal Mulai</label>
            <input type="date" name="tanggal_awal" id="tanggal_awal" class="form-control" value="{{ old('tanggal_awal') }}" required>
            @error('tanggal_awal') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="tanggal_akhir" class="form-label">Tanggal Selesai</label>
            <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" value="{{ old('tanggal_akhir') }}" required>
            @error('tanggal_akhir') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
    </form>
</div>
@endsection