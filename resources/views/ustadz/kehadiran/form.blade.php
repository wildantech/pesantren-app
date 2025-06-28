@extends('layouts.app')

@section('title', 'Form Presensi Ustadz')

@section('content')
<div class="container">
    <h1 class="mb-4">Form Presensi Santri</h1>

    <form action="{{ route('ustadz.kehadiran.simpan', ['jadwal_id' => $jadwal->id]) }}" method="POST">
    @csrf

        <input type="hidden" name="tanggal" value="{{ date('Y-m-d') }}">
        <input type="hidden" name="mata_pelajaran_id" value="{{ $jadwalTerpilih->mataPelajaran->id ?? '' }}">

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Nama Santri</th>
                        <th class="text-center">H</th>
                        <th class="text-center">I</th>
                        <th class="text-center">S</th>
                        <th class="text-center">A</th>
                        <th class="text-center">T</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($santris as $santri)
                        <tr>
                            <td>{{ $santri->nama_lengkap }}</td>
                            @foreach (['H' => 'Hadir', 'I' => 'Izin', 'S' => 'Sakit', 'A' => 'Alpha', 'T' => 'Telat'] as $key => $label)
                                <td class="text-center">
                                    <input type="radio" name="presensi[{{ $santri->id }}]" value="{{ $key }}" required>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan Presensi
            </button>
            <a href="{{ route('ustadz.dashboard') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
