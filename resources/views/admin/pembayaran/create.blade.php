@extends('layouts.tailwind')

@section('title', 'Tambah Pembayaran Baru')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Tambah Pembayaran Baru</h1>

    @if ($errors->any())
        <div class="mb-6 px-4 py-3 bg-red-100 border border-red-400 text-red-700 rounded relative">
            <strong class="font-bold">Terjadi kesalahan!</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PENTING: Perubahan di sini! Action form dinamis --}}
    {{-- Menggunakan Auth::user()->isAdmin() untuk menentukan rute store --}}
    <form action="{{ Auth::user()->isAdmin() ? route('admin.pembayaran.store') : route('bendahara.pembayaran.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label for="santri_id" class="block text-gray-700 text-sm font-bold mb-2">Santri</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('santri_id') border-red-500 @enderror" id="santri_id" name="santri_id" required>
                <option value="">Pilih Santri</option>
                {{-- Pastikan variabel ini bernama $santri (singular) sesuai controller --}}
                @foreach ($santri as $s)
                    <option value="{{ $s->id }}" {{ old('santri_id') == $s->id ? 'selected' : '' }}>
                        {{ $s->nama_lengkap }} (NISN: {{ $s->nisn }})
                    </option>
                @endforeach
            </select>
            @error('santri_id')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="jenis_pembayaran" class="block text-gray-700 text-sm font-bold mb-2">Jenis Pembayaran</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('jenis_pembayaran') border-red-500 @enderror" id="jenis_pembayaran" name="jenis_pembayaran" required>
                <option value="">Pilih Jenis</option>
                @foreach (['Pendaftaran', 'Daftar Ulang', 'Syahriyah', 'Kitab', 'Tabungan Haflah'] as $jenis)
                    <option value="{{ $jenis }}" {{ old('jenis_pembayaran') == $jenis ? 'selected' : '' }}>
                        {{ $jenis }}
                    </option>
                @endforeach
            </select>
            @error('jenis_pembayaran')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="jumlah_bayar" class="block text-gray-700 text-sm font-bold mb-2">Jumlah Bayar</label>
            <input type="number" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('jumlah_bayar') border-red-500 @enderror" id="jumlah_bayar" name="jumlah_bayar" value="{{ old('jumlah_bayar') }}" required min="0">
            @error('jumlah_bayar')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="tanggal_bayar" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Pembayaran</label>
            <input type="date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('tanggal_bayar') border-red-500 @enderror" id="tanggal_bayar" name="tanggal_bayar" value="{{ old('tanggal_bayar', \Carbon\Carbon::now()->format('Y-m-d')) }}" required>
            @error('tanggal_bayar')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4" id="periode-wrapper" style="display: none;">
            <label for="periode" class="block text-gray-700 text-sm font-bold mb-2">Periode</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('periode') border-red-500 @enderror" id="periode" name="periode">
                <option value="-">-</option>
                @foreach (['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $bulan)
                    <option value="{{ $bulan }}" {{ old('periode') == $bulan ? 'selected' : '' }}>
                        {{ $bulan }}
                    </option>
                @endforeach
            </select>
            @error('periode')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="status_pembayaran" class="block text-gray-700 text-sm font-bold mb-2">Status Pembayaran</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('status_pembayaran') border-red-500 @enderror" id="status_pembayaran" name="status_pembayaran">
                <option value="Lunas" {{ old('status_pembayaran') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="Belum Lunas" {{ old('status_pembayaran') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                <option value="Sebagian" {{ old('status_pembayaran') == 'Sebagian' ? 'selected' : '' }}>Sebagian</option>
                <option value="Ditolak" {{ old('status_pembayaran') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
            @error('status_pembayaran')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="bukti_pembayaran" class="block text-gray-700 text-sm font-bold mb-2">Bukti Pembayaran (Opsional)</label>
            <input type="file" class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 @error('bukti_pembayaran') border-red-500 @enderror" id="bukti_pembayaran" name="bukti_pembayaran">
            <p class="mt-1 text-sm text-gray-500">JPG, JPEG, PNG, PDF (Max 2MB)</p>
            @error('bukti_pembayaran')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="metode_pembayaran" class="block text-gray-700 text-sm font-bold mb-2">Metode Pembayaran</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('metode_pembayaran') border-red-500 @enderror" id="metode_pembayaran" name="metode_pembayaran" required>
                <option value="">Pilih Metode</option>
                <option value="Cash" {{ old('metode_pembayaran') == 'Cash' ? 'selected' : '' }}>Cash</option>
                <option value="Transfer" {{ old('metode_pembayaran') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
            </select>
            @error('metode_pembayaran')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="keterangan" class="block text-gray-700 text-sm font-bold mb-2">Keterangan (Opsional)</label>
            <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500 @error('keterangan') border-red-500 @enderror" id="keterangan" name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
            @error('keterangan')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Simpan
            </button>
            {{-- Menggunakan Auth::user()->isAdmin() untuk menentukan rute kembali --}}
            <a href="{{ Auth::user()->isAdmin() ? route('admin.pembayaran.index') : route('bendahara.pembayaran.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Batal
            </a>
        </div>
    </form>
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const jenisPembayaran = document.getElementById('jenis_pembayaran');
        const periodeWrapper = document.getElementById('periode-wrapper');
        const periodeSelect = document.getElementById('periode');

        function togglePeriode() {
            if (jenisPembayaran.value === 'Syahriyah') {
                periodeWrapper.style.display = 'block';
            } else {
                periodeWrapper.style.display = 'none';
                periodeSelect.value = '-'; // Reset nilai ke "-"
            }
        }

        jenisPembayaran.addEventListener('change', togglePeriode);
        togglePeriode(); // Set awal saat halaman pertama kali dibuka
    });
</script>
@endpush
@endsection
