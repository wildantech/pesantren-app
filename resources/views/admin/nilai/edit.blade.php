@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Nilai Santri</h1>

    <form action="{{ route('admin.nilai.update', $nilai->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="santri_id" class="form-label">Santri</label>
            <select name="santri_id" class="form-control" disabled>
                <option value="{{ $nilai->santri->id }}">{{ $nilai->santri->nama_lengkap }}</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran</label>
            <select name="mata_pelajaran_id" class="form-control" disabled>
                <option value="{{ $nilai->mataPelajaran->id }}">{{ $nilai->mataPelajaran->nama_mapel }}</option>
            </select>
        </div>

        <div class="row">
            <div class="col">
                <label for="nilai_hafalan">Nilai Hafalan</label>
                <input type="number" name="nilai_hafalan" value="{{ $nilai->nilai_hafalan }}" class="form-control" required>
            </div>
            <div class="col">
                <label for="nilai_pembacaan">Nilai Pembacaan</label>
                <input type="number" name="nilai_pembacaan" value="{{ $nilai->nilai_pembacaan }}" class="form-control" required>
            </div>
            <div class="col">
                <label for="nilai_pemahaman">Nilai Pemahaman</label>
                <input type="number" name="nilai_pemahaman" value="{{ $nilai->nilai_pemahaman }}" class="form-control" required>
            </div>
        </div>

        <div class="mb-3 mt-3">
            <label for="semester">Semester</label>
            <input type="text" name="semester" value="{{ $nilai->semester }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tahun_ajaran">Tahun Ajaran</label>
            <input type="text" name="tahun_ajaran" value="{{ $nilai->tahun_ajaran }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="catatan_ustadz">Catatan</label>
            <textarea name="catatan_ustadz" class="form-control" rows="3">{{ $nilai->catatan_ustadz }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.nilai.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
