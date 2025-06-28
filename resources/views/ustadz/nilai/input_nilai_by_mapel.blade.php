@extends('layouts.app')

@section('title', 'Input Nilai: ' . $mapel->nama_mapel)

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Input Nilai untuk Mata Pelajaran: {{ $mapel->nama_mapel }}</h1>
    <p class="mb-4 text-gray-600">
        Tahun Ajaran: <strong>{{ $currentTahunAjaran }}</strong>, Semester: <strong>{{ $currentSemester }}</strong>
    </p>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Santri & Form Penilaian</h6>
            <a href="{{ route('ustadz.nilai.index') }}" class="btn btn-secondary btn-sm">Kembali ke Daftar Mapel</a>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ustadz.nilai.store') }}" method="POST">
                @csrf
                <input type="hidden" name="mata_pelajaran_id" value="{{ $mapel->id }}">
                <input type="hidden" name="current_tahun_ajaran" value="{{ $currentTahunAjaran }}">
                <input type="hidden" name="current_semester" value="{{ $currentSemester }}">

                <p class="text-muted mb-4">Isi nilai Hafalan, Pembacaan, Pemahaman, serta catatan Ustadz. Anda tidak harus mengisi semua kolom untuk menyimpan.</p>

                @if ($santri->isEmpty())
                    <div class="alert alert-info text-center">
                        Tidak ada santri yang ditemukan untuk mata pelajaran ini di kelas Anda.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Santri</th>
                                    <th>Kelas</th>
                                    <th>Hafalan</th>
                                    <th>Pembacaan</th>
                                    <th>Pemahaman</th>
                                    <th>Catatan Ustadz</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($santri as $s)
                                    @php
                                        // Ambil data nilai yang sudah ada untuk santri ini
                                        $currentNilai = $existingNilai->get($s->id);
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $s->nama_lengkap }}</td>
                                        <td>{{ $s->kelas->nama_kelas ?? 'N/A' }}</td>
                                        {{-- Input Nilai Hafalan --}}
                                        <td>
                                            <input type="number"
                                                   class="form-control form-control-sm @error('nilai_santri.' . $s->id . '.nilai_hafalan') is-invalid @enderror"
                                                   name="nilai_santri[{{ $s->id }}][nilai_hafalan]"
                                                   value="{{ old('nilai_santri.' . $s->id . '.nilai_hafalan', $currentNilai ? $currentNilai->nilai_hafalan : '') }}"
                                                   placeholder="Hafalan"
                                                   min="0" max="100">
                                            @error('nilai_santri.' . $s->id . '.nilai_hafalan')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </td>
                                        {{-- Input Nilai Pembacaan --}}
                                        <td>
                                            <input type="number"
                                                   class="form-control form-control-sm @error('nilai_santri.' . $s->id . '.nilai_pembacaan') is-invalid @enderror"
                                                   name="nilai_santri[{{ $s->id }}][nilai_pembacaan]"
                                                   value="{{ old('nilai_santri.' . $s->id . '.nilai_pembacaan', $currentNilai ? $currentNilai->nilai_pembacaan : '') }}"
                                                   placeholder="Pembacaan"
                                                   min="0" max="100">
                                            @error('nilai_santri.' . $s->id . '.nilai_pembacaan')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </td>
                                        {{-- Input Nilai Pemahaman --}}
                                        <td>
                                            <input type="number"
                                                   class="form-control form-control-sm @error('nilai_santri.' . $s->id . '.nilai_pemahaman') is-invalid @enderror"
                                                   name="nilai_santri[{{ $s->id }}][nilai_pemahaman]"
                                                   value="{{ old('nilai_santri.' . $s->id . '.nilai_pemahaman', $currentNilai ? $currentNilai->nilai_pemahaman : '') }}"
                                                   placeholder="Pemahaman"
                                                   min="0" max="100">
                                            @error('nilai_santri.' . $s->id . '.nilai_pemahaman')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </td>
                                        {{-- Input Catatan Ustadz --}}
                                        <td>
                                            <textarea class="form-control form-control-sm @error('nilai_santri.' . $s->id . '.catatan_ustadz') is-invalid @enderror"
                                                      name="nilai_santri[{{ $s->id }}][catatan_ustadz]"
                                                      placeholder="Catatan untuk Santri">{{ old('nilai_santri.' . $s->id . '.catatan_ustadz', $currentNilai ? $currentNilai->catatan_ustadz : '') }}</textarea>
                                            @error('nilai_santri.' . $s->id . '.catatan_ustadz')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary btn-icon-split">
                            <span class="icon text-white-50">
                                <i class="fas fa-save"></i>
                            </span>
                            <span class="text">Simpan Nilai</span>
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection
