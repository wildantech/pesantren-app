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

                <p class="text-muted mb-4">Isi nilai untuk setiap santri berdasarkan jenis penilaian (Hafalan, Pembacaan, Pemahaman). Anda tidak harus mengisi semua kolom untuk menyimpan.</p>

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
                                    @foreach ($jenisNilaiList as $jenis)
                                        <th>{{ $jenis }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($santri as $s)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $s->nama_lengkap }}</td>
                                        <td>{{ $s->kelas->nama_kelas ?? 'N/A' }}</td>
                                        @foreach ($jenisNilaiList as $jenis)
                                            @php
                                                $nilaiKey = $s->id . '-' . $jenis;
                                                // Key untuk mencari nilai yang sudah ada: santri_id-jenis_nilai (hafalan, pembacaan, pemahaman)
                                                $currentNilaiObject = $existingNilai->get($s->id . '-' . $jenis);

                                                // Logika untuk menampilkan keterangan tambahan (jika ada)
                                                $keteranganTambahan = '';
                                                if ($currentNilaiObject && $currentNilaiObject->keterangan) {
                                                    // Jika keterangan adalah "JenisNilai (Keterangan Tambahan)"
                                                    if (strpos($currentNilaiObject->keterangan, $jenis . ' (') === 0) {
                                                        $parts = explode('(', $currentNilaiObject->keterangan, 2);
                                                        if (count($parts) > 1) {
                                                            $keteranganTambahan = rtrim($parts[1], ')');
                                                        }
                                                    }
                                                    // Jika keterangan hanya "JenisNilai" (tidak ada tambahan), ini kosong
                                                    else if ($currentNilaiObject->keterangan != $jenis) {
                                                        $keteranganTambahan = $currentNilaiObject->keterangan; // Jika ada keterangan lain
                                                    }
                                                }
                                            @endphp
                                            <td>
                                                <input type="number"
                                                       class="form-control form-control-sm mb-1 @error('nilai_data.' . $s->id . '.' . $jenis . '.nilai') is-invalid @enderror"
                                                       name="nilai_data[{{ $s->id }}][{{ $jenis }}][nilai]"
                                                       value="{{ old('nilai_data.' . $s->id . '.' . $jenis . '.nilai', $currentNilaiObject ? $currentNilaiObject->nilai : '') }}"
                                                       placeholder="Nilai {{ $jenis }}"
                                                       min="0" max="100">
                                                @error('nilai_data.' . $s->id . '.' . $jenis . '.nilai')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <input type="text"
                                                       class="form-control form-control-sm @error('nilai_data.' . $s->id . '.' . $jenis . '.keterangan_tambahan') is-invalid @enderror"
                                                       name="nilai_data[{{ $s->id }}][{{ $jenis }}][keterangan_tambahan]"
                                                       value="{{ old('nilai_data.' . $s->id . '.' . $jenis . '.keterangan_tambahan', $keteranganTambahan) }}"
                                                       placeholder="Keterangan (Opsional)">
                                                @error('nilai_data.' . $s->id . '.' . $jenis . '.keterangan_tambahan')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </td>
                                        @endforeach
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
