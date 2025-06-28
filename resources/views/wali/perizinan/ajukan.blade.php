@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Ajukan Izin</h4>
    <form action="{{ route('wali.perizinan.simpan') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label for="jenis_izin">Jenis Izin</label>
            <select name="jenis_izin" id="jenis_izin" class="form-control" required>
                <option value="">-- Pilih --</option>
                <option value="Izin Keluar">Izin Keluar</option>
                <option value="Izin Pulang">Izin Pulang</option>
                <option value="Izin Sakit">Izin Sakit</option>
                <option value="Izin Acara Keluarga">Izin Acara Keluarga</option>
                <option value="Lain-lain">Lain-lain</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="alasan">Alasan</label>
            <textarea name="alasan_izin" id="alasan_izin" class="form-control" required></textarea>

        </div>

        <div class="mb-3">
            <label for="tanggal_awal">Tanggal Mulai</label>
            <input type="date" name="tanggal_awal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tanggal_akhir">Tanggal Selesai</label>
            <input type="date" name="tanggal_akhir" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Ajukan</button>
    </form>
</div>
@endsection
