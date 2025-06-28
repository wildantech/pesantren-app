{{-- resources/views/admin/kehadiran_santri/presensi.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Input Presensi Harian Santri</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.kehadiran.presensi.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="tanggal">Tanggal Presensi</label>
            <input type="date" id="tanggal" name="tanggal" class="form-control" value="{{ old('tanggal', \Carbon\Carbon::now()->toDateString()) }}" readonly>
            @error('tanggal')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- TAMBAHKAN BAGIAN INI UNTUK MEMILIH MATA PELAJARAN --}}
      
        {{-- AKHIR BAGIAN MATA PELAJARAN --}}

        {{-- Anda mungkin ingin menambahkan juga pilihan kelas jika presensi juga per kelas --}}
        {{-- Misalnya, santri ditampilkan berdasarkan kelas yang dipilih --}}

        {{-- resources/views/admin/kehadiran_santri/presensi.blade.php --}}
{{-- ... kode di atas ... --}}

            <div class="form-group">
                <label for="mata_pelajaran_id">Mata Pelajaran</label>
                <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="form-control @error('mata_pelajaran_id') is-invalid @enderror" required>
                    <option value="">Pilih Mata Pelajaran</option>
                    @foreach($mataPelajaran as $mapel)
                        <option value="{{ $mapel->id }}" {{ old('mata_pelajaran_id') == $mapel->id ? 'selected' : '' }}>
                            {{ $mapel->nama_mapel }}
                        </option>
                    @endforeach
                </select>
                @error('mata_pelajaran_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

{{-- ... kode di bawahnya (loop kelas dan santri) ... --}}
        @foreach ($kelas as $kls)
            <div class="card mb-3">
                <div class="card-header">
                    Kelas: {{ $kls->nama_kelas }}
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Santri</th>
                                <th>Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kls->santri as $santri)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $santri->user->name ?? $santri->nama_lengkap }}</td>
                                    <td>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="presensi[{{ $santri->id }}]" id="hadir_{{ $santri->id }}" value="H"
                                                {{ old('presensi.'.$santri->id) == 'H' ? 'checked' : ($santri->latestKehadiran && $santri->latestKehadiran->tanggal == \Carbon\Carbon::now()->toDateString() && $santri->latestKehadiran->mata_pelajaran_id == (old('mata_pelajaran_id') ?? null) && $santri->latestKehadiran->status_kehadiran == 'H' ? 'checked' : '') }} required>
                                            <label class="form-check-label" for="hadir_{{ $santri->id }}">Hadir</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="presensi[{{ $santri->id }}]" id="izin_{{ $santri->id }}" value="I"
                                                {{ old('presensi.'.$santri->id) == 'I' ? 'checked' : ($santri->latestKehadiran && $santri->latestKehadiran->tanggal == \Carbon\Carbon::now()->toDateString() && $santri->latestKehadiran->mata_pelajaran_id == (old('mata_pelajaran_id') ?? null) && $santri->latestKehadiran->status_kehadiran == 'I' ? 'checked' : '') }} required>
                                            <label class="form-check-label" for="izin_{{ $santri->id }}">Izin</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="presensi[{{ $santri->id }}]" id="sakit_{{ $santri->id }}" value="S"
                                                {{ old('presensi.'.$santri->id) == 'S' ? 'checked' : ($santri->latestKehadiran && $santri->latestKehadiran->tanggal == \Carbon\Carbon::now()->toDateString() && $santri->latestKehadiran->mata_pelajaran_id == (old('mata_pelajaran_id') ?? null) && $santri->latestKehadiran->status_kehadiran == 'S' ? 'checked' : '') }} required>
                                            <label class="form-check-label" for="sakit_{{ $santri->id }}">Sakit</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="presensi[{{ $santri->id }}]" id="alpha_{{ $santri->id }}" value="A"
                                                {{ old('presensi.'.$santri->id) == 'A' ? 'checked' : ($santri->latestKehadiran && $santri->latestKehadiran->tanggal == \Carbon\Carbon::now()->toDateString() && $santri->latestKehadiran->mata_pelajaran_id == (old('mata_pelajaran_id') ?? null) && $santri->latestKehadiran->status_kehadiran == 'A' ? 'checked' : '') }} required>
                                            <label class="form-check-label" for="alpha_{{ $santri->id }}">Alpha</label>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">Tidak ada santri di kelas ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach

        <button type="submit" class="btn btn-success">Simpan Presensi</button>
    </form>
</div>
@endsection