@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Nilai Santri</h1>

    <form action="{{ route('admin.nilai.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="santri_id" class="form-label">Santri</label>
            <select name="santri_id" id="santri_id" class="form-control" required>
                <option value="">-- Pilih Santri --</option>
                @foreach($santri as $s)
                    <option value="{{ $s->id }}">{{ $s->nama_lengkap }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran</label>
            <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="form-control" required>
                <option value="">-- Pilih Mata Pelajaran --</option>
                @foreach($mapel as $m)
                    <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col">
                <label for="nilai_hafalan">Nilai Hafalan</label>
                <input type="number" name="nilai_hafalan" class="form-control" required>
            </div>
            <div class="col">
                <label for="nilai_pembacaan">Nilai Pembacaan</label>
                <input type="number" name="nilai_pembacaan" class="form-control" required>
            </div>
            <div class="col">
                <label for="nilai_pemahaman">Nilai Pemahaman</label>
                <input type="number" name="nilai_pemahaman" class="form-control" required>
            </div>
        </div>

        <div class="mb-3 mt-3">
            <label for="semester">Semester</label>
            <input type="text" name="semester" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tahun_ajaran">Tahun Ajaran</label>
            <input type="text" name="tahun_ajaran" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="catatan_ustadz">Catatan</label>
            <textarea name="catatan_ustadz" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.nilai.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
