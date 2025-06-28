@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Ajukan Perizinan Baru</h1>

  

    {{-- Menggunakan komponen form-card --}}
    <x-form-card>
        <form action="{{ route('admin.perizinan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="santri_id" class="form-label">Santri</label>
                <select class="form-select" id="santri_id" name="santri_id" required>
                    <option value="">Pilih Santri</option>
                    @foreach ($santri as $s)
                        <option value="{{ $s->id }}" {{ old('santri_id') == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} (NISN: {{ $s->nisn }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="jenis_izin" class="form-label">Jenis Izin</label>
                <select class="form-select" id="jenis_izin" name="jenis_izin" required>
                    <option value="">Pilih Jenis Izin</option>
                    @foreach ($jenis_izin_options as $jenis)
                        <option value="{{ $jenis }}" {{ old('jenis_izin') == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="alasan_izin" class="form-label">Alasan Izin</label>
                <textarea class="form-control" id="alasan_izin" name="alasan_izin" rows="3" required>{{ old('alasan_izin') }}</textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tanggal_mulai_izin" class="form-label">Tanggal Mulai Izin</label>
                    <input type="date" class="form-control" id="tanggal_mulai_izin" name="tanggal_mulai_izin" value="{{ old('tanggal_mulai_izin', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-6">
                    <label for="tanggal_selesai_izin" class="form-label">Tanggal Selesai Izin (Opsional)</label>
                    <input type="date" class="form-control" id="tanggal_selesai_izin" name="tanggal_selesai_izin" value="{{ old('tanggal_selesai_izin') }}">
                    <small class="form-text text-muted">Biarkan kosong jika izin hanya 1 hari.</small>
                </div>
            </div>

            <div class="mb-3">
                <label for="status_persetujuan" class="form-label">Status Persetujuan</label>
                <select class="form-select" id="status_persetujuan" name="status_persetujuan" required>
                    <option value="Pending" {{ old('status_persetujuan') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Disetujui" {{ old('status_persetujuan') == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="Ditolak" {{ old('status_persetujuan') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="catatan_penyetuju" class="form-label">Catatan Penyetuju (Opsional)</label>
                <textarea class="form-control" id="catatan_penyetuju" name="catatan_penyetuju" rows="3">{{ old('catatan_penyetuju') }}</textarea>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-primary">Simpan Perizinan</button>
                <a href="{{ route('admin.perizinan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </x-form-card>
</div>
@endsection