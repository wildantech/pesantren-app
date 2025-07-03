@extends('layouts.app')

@section('content')
    <div class="container">
        <h4>Ajukan Izin</h4>
        <form action="{{ route('wali.perizinan.simpan') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="santri_id">Pilih Santri</label>
                <select name="santri_id" id="santri_id" class="form-control @error('santri_id') is-invalid @enderror"
                    required>
                    <option value="">-- Pilih Santri --</option>
                    @foreach($santriList as $santri)
                        <option value="{{ $santri->id }}" {{ old('santri_id') == $santri->id ? 'selected' : '' }}>
                            {{ $santri->nama_lengkap }}</option>
                    @endforeach
                </select>
                @error('santri_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="jenis_izin">Jenis Izin</label>
                <select name="jenis_izin" id="jenis_izin" class="form-control @error('jenis_izin') is-invalid @enderror"
                    required>
                    <option value="">-- Pilih --</option>
                    @foreach($jenis_izin_options as $option)
                        <option value="{{ $option }}" {{ old('jenis_izin') == $option ? 'selected' : '' }}>{{ $option }}</option>
                    @endforeach
                </select>
                @error('jenis_izin')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="alasan_izin">Alasan</label>
                <textarea name="alasan_izin" id="alasan_izin"
                    class="form-control @error('alasan_izin') is-invalid @enderror"
                    required>{{ old('alasan_izin') }}</textarea>
                @error('alasan_izin')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tanggal_mulai_izin">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai_izin" id="tanggal_mulai_izin"
                    class="form-control @error('tanggal_mulai_izin') is-invalid @enderror"
                    value="{{ old('tanggal_mulai_izin') }}" required>
                @error('tanggal_mulai_izin')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tanggal_selesai_izin">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai_izin" id="tanggal_selesai_izin"
                    class="form-control @error('tanggal_selesai_izin') is-invalid @enderror"
                    value="{{ old('tanggal_selesai_izin') }}" required>
                @error('tanggal_selesai_izin')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Ajukan</button>
        </form>
    </div>
@endsection