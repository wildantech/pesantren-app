@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Data Kelas: {{ $kelas->nama_kelas }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.kelas.update', ['kelas' => $kelas->id]) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_kelas" class="form-label">Nama Kelas</label>
            <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required>
        </div>

       

        <div class="mb-3">
            <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
            <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" value="{{ old('tahun_ajaran', $kelas->tahun_ajaran) }}" required>
        </div>

        <div class="mb-3">
           <label for="mustahiq_id" class="form-label">Wali Kelas (Ustadz)</label>
<select class="form-control" id="mustahiq_id" name="mustahiq_id">

                <option value="">Pilih Wali Kelas</option>
                @foreach ($ustadz as $u)
                    <option value="{{ $u->id }}" {{ old('mustahiq_id', $kelas->ustadz_id) == $u->id ? 'selected' : '' }}>
                        {{ $u->nama_lengkap }} (NIP: {{ $u->nip }})
                    </option>
                @endforeach
            </select>
        </div>

        

        <button type="submit" class="btn btn-primary">Update Kelas</button>
        <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
