@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Data Kehadiran Santri</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.kehadiran.update', $kehadiran->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="santri_id" class="form-label">Santri</label>
            <select class="form-control" id="santri_id" name="santri_id" required>
                <option value="">Pilih Santri</option>
                @foreach ($santri as $s)
                    <option value="{{ $s->id }}" {{ old('santri_id', $kehadiran->santri_id) == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} (NISN: {{ $s->nisn }})</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ old('tanggal', $kehadiran->tanggal) }}" required>
        </div>
        <div class="mb-3">
            <label for="status_kehadiran" class="form-label">Status Kehadiran</label>
            <select class="form-control" id="status_kehadiran" name="status_kehadiran" required>
                <option value="">Pilih Status</option>
                @foreach ($status_kehadiran as $status)
                    <option value="{{ $status }}" {{ old('status_kehadiran', $kehadiran->status_kehadiran) == $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan</label>
            <textarea class="form-control" id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $kehadiran->keterangan) }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update Kehadiran</button>
        <a href="{{ route('admin.kehadiran.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection