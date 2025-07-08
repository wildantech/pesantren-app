@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Pembayaran Baru</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pembayaran.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="santri_id" class="form-label">Santri</label>
            <select class="form-control" id="santri_id" name="santri_id" required>
                <option value="">Pilih Santri</option>
                @foreach ($santri as $s)
                    <option value="{{ $s->id }}" {{ old('santri_id') == $s->id ? 'selected' : '' }}>
                        {{ $s->nama_lengkap }} (NISN: {{ $s->nisn }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
    <label for="jenis_pembayaran" class="form-label">Jenis Pembayaran</label>
    <select class="form-control" id="jenis_pembayaran" name="jenis_pembayaran" required>
        <option value="">Pilih Jenis</option>
        @foreach (['Pendaftaran', 'Daftar Ulang', 'Syahriyah', 'Kitab', 'Tabungan Haflah'] as $jenis)
            <option value="{{ $jenis }}" {{ old('jenis_pembayaran') == $jenis ? 'selected' : '' }}>
                {{ $jenis }}
            </option>
        @endforeach
    </select>
</div>


        <div class="mb-3">
            <label for="jumlah_bayar" class="form-label">Jumlah Bayar</label>
            <input type="number" class="form-control" id="jumlah_bayar" name="jumlah_bayar" value="{{ old('jumlah_bayar') }}" required>
        </div>

        <div class="mb-3">
            <label for="tanggal_bayar" class="form-label">Tanggal Pembayaran</label>
            <input type="date" class="form-control" id="tanggal_bayar" name="tanggal_bayar" value="{{ old('tanggal_bayar') }}" required>
        </div>

       <div class="mb-3" id="periode-wrapper" style="display: none;">
    <label for="periode" class="form-label">Periode</label>
    <select class="form-control" id="periode" name="periode">
        <option value="-">-</option>
        @foreach (['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $bulan)
            <option value="{{ $bulan }}" {{ old('periode') == $bulan ? 'selected' : '' }}>
                {{ $bulan }}
            </option>
        @endforeach
    </select>
</div>



        <div class="mb-3">
            <label for="status_pembayaran" class="form-label">Status Pembayaran</label>
            <select class="form-control" id="status_pembayaran" name="status_pembayaran">
                <option value="Lunas" {{ old('status_pembayaran') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="Belum Lunas" {{ old('status_pembayaran') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                <option value="Sebagian" {{ old('status_pembayaran') == 'Sebagian' ? 'selected' : '' }}>Sebagian</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="bukti_pembayaran" class="form-label">Bukti Pembayaran</label>
            <input type="file" class="form-control" id="bukti_pembayaran" name="bukti_pembayaran">
        </div>

        <div class="mb-3">
    <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
    <select class="form-control" id="metode_pembayaran" name="metode_pembayaran" required>
        <option value="">Pilih Metode</option>
        <option value="Cash" {{ old('metode_pembayaran') == 'Cash' ? 'selected' : '' }}>Cash</option>
        <option value="Transfer" {{ old('metode_pembayaran') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
    </select>
</div>

        <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan</label>
            <textarea class="form-control" id="keterangan" name="keterangan">{{ old('keterangan') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const jenisPembayaran = document.getElementById('jenis_pembayaran');
        const periodeWrapper = document.getElementById('periode-wrapper');
        const periodeSelect = document.getElementById('periode'); // 🛠️ tambahkan ini

        function togglePeriode() {
            if (jenisPembayaran.value === 'Syahriyah') {
                periodeWrapper.style.display = 'block';
            } else {
                periodeWrapper.style.display = 'none';
                periodeSelect.value = '-'; // 🧼 reset nilai ke "-"
            }
        }

        jenisPembayaran.addEventListener('change', togglePeriode);
        togglePeriode(); // Set awal saat halaman pertama kali dibuka
    });
</script>
@endpush
@endsection