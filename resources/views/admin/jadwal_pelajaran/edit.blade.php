@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Data Jadwal Pelajaran</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.jadwal-pelajaran.update', $jadwalPelajaran->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran</label>
            <select class="form-control" id="mata_pelajaran_id" name="mata_pelajaran_id" required>
                <option value="">Pilih Mata Pelajaran</option>
                @foreach ($mataPelajaran as $mp)
                    <option value="{{ $mp->id }}" {{ old('mata_pelajaran_id', $jadwalPelajaran->mata_pelajaran_id) == $mp->id ? 'selected' : '' }}>{{ $mp->nama_mapel }}</option>
                @endforeach
            </select>
        </div>
        
        
        <div class="mb-3">
            <label for="ustadz_id" class="form-label">Ustadz Pengajar</label>
            <select class="form-control" id="ustadz_id" name="ustadz_id" required>
                <option value="">Pilih Ustadz</option>
                @foreach ($ustadz as $u)
                    <option value="{{ $u->id }}" {{ old('ustadz_id', $jadwalPelajaran->ustadz_id) == $u->id ? 'selected' : '' }}>{{ $u->nama_lengkap }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="hari" class="form-label">Hari</label>
            <select class="form-control" id="hari" name="hari" required>
                <option value="">Pilih Hari</option>
                @foreach ($hari as $h)
                    <option value="{{ $h }}" {{ old('hari', $jadwalPelajaran->hari) == $h ? 'selected' : '' }}>{{ $h }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="jam_mulai" class="form-label">Jam Mulai</label>
            <input type="time" class="form-control" id="jam_mulai" name="jam_mulai"
                value="{{ old('jam_mulai', \Carbon\Carbon::parse($jadwalPelajaran->jam_mulai)->format('H:i')) }}" required>
        </div>
        <div class="mb-3">
            <label for="jam_selesai" class="form-label">Jam Selesai</label>
            <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai', \Carbon\Carbon::parse($jadwalPelajaran->jam_selesai)->format('H:i')) }}" required>
        </div>
      
        <div class="mb-3">
            <label for="kelas_id" class="form-label">Kelas</label>
            <select class="form-control" id="kelas_id" name="kelas_id" required>
                <option value="">Pilih Kelas</option>
                @foreach ($kelas as $k)
                    <option value="{{ $k->id }}" {{ old('kelas_id', $jadwalPelajaran->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Update Jadwal</button>
        <a href="{{ route('admin.jadwal-pelajaran.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection