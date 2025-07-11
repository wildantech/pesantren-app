@extends('layouts.tailwind')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Detail Pembayaran</h1>

    <div class="bg-gray-50 p-6 rounded-lg shadow-sm mb-6 border border-gray-200">
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Santri:</strong> {{ $pembayaran->santri->nama_lengkap ?? 'N/A' }} (NISN: {{ $pembayaran->santri->nisn ?? 'N/A' }})</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Jenis Pembayaran:</strong> {{ $pembayaran->jenis_pembayaran }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Jumlah:</strong> Rp {{ number_format($pembayaran->jumlah_bayar, 2, ',', '.') }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Tanggal Pembayaran:</strong> {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d-m-Y') }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Periode:</strong> {{ $pembayaran->periode ?? '-' }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Status Pembayaran:</strong> {{ $pembayaran->status_pembayaran ?? '-' }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Bukti Pembayaran:</strong>
            @if($pembayaran->bukti_pembayaran)
                <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">Lihat Bukti</a>
            @else
                Tidak ada bukti
            @endif
        </p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Metode Pembayaran:</strong> {{ $pembayaran->metode_pembayaran ?? '-' }}</p>
        <p class="text-gray-700"><strong class="font-semibold text-gray-800">Keterangan:</strong> {{ $pembayaran->keterangan ?? '-' }}</p>
    </div>

    <div class="flex flex-wrap gap-3 mt-6">
        <a href="{{ route('admin.pembayaran.edit', $pembayaran->id) }}" class="px-4 py-2 bg-yellow-400 text-white font-semibold rounded-md hover:bg-yellow-500 transition">Edit</a>
        <form action="{{ route('admin.pembayaran.destroy', $pembayaran->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pembayaran ini?');" class="inline-block">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-600 text-white font-semibold rounded-md hover:bg-red-700 transition">Hapus</button>
        </form>
        <a href="{{ route('admin.pembayaran.index') }}" class="px-4 py-2 bg-gray-400 text-white font-semibold rounded-md hover:bg-gray-500 transition">Kembali ke Daftar Pembayaran</a>
    </div>
</div>
@endsection