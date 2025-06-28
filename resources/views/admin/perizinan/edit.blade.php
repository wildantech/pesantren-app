@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Data Perizinan Santri</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.perizinan.update', $perizinan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="santri_id" class="form-label">Santri</label>
            <select class="form-control" id="santri_id" name="santri_id" required>
                <option value="">Pilih Santri</option>
                @foreach ($santri as $s)
                    <option value="{{ $s->id }}" {{ old('santri_id', $perizinan->santri_id) == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} (NISN: {{ $s->nisn }})</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="jenis_izin" class="form-label">Jenis Izin</label>
            <select class="form-control" id="jenis_izin" name="jenis_izin" required>
                <option value="">Pilih Jenis Izin</option>
                @foreach ($jenis_izin_options as $jenis)
                    <option value="{{ $jenis }}" {{ old('jenis_izin', $perizinan->jenis_izin) == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="alasan_izin" class="form-label">Alasan Izin</label>
            <textarea class="form-control" id="alasan_izin" name="alasan_izin" rows="4" required>{{ old('alasan_izin', $perizinan->alasan_izin) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="tanggal_mulai_izin" class="form-label">Tanggal Mulai Izin</label>
            <input type="date" class="form-control" id="tanggal_mulai_izin" name="tanggal_mulai_izin" value="{{ old('tanggal_mulai_izin', $perizinan->tanggal_mulai_izin) }}" required>
        </div>
        <div class="mb-3">
            <label for="tanggal_selesai_izin" class="form-label">Tanggal Selesai Izin</label>
            <input type="date" class="form-control" id="tanggal_selesai_izin" name="tanggal_selesai_izin" value="{{ old('tanggal_selesai_izin', $perizinan->tanggal_selesai_izin) }}" required>
        </div>
        <div class="mb-3">
            <label for="status_persetujuan" class="form-label">Status Persetujuan</label>
            <select class="form-control" id="status_persetujuan" name="status_persetujuan" required>
                @foreach ($status_persetujuan_options as $status)
                    <option value="{{ $status }}" {{ old('status_persetujuan', $perizinan->status_persetujuan) == $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="catatan_penyetuju" class="form-label">Catatan Penyetuju (Opsional)</label>
            <textarea class="form-control" id="catatan_penyetuju" name="catatan_penyetuju" rows="3">{{ old('catatan_penyetuju', $perizinan->catatan_penyetuju) }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update Perizinan</button>
        <a href="{{ route('admin.perizinan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection