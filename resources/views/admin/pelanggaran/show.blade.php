@extends('layouts.tailwind')

@section('title', 'Detail Pelanggaran Santri')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Detail Pelanggaran Santri</h1>

    <div class="bg-gray-50 p-6 rounded-lg shadow-sm mb-6 border border-gray-200">
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Santri:</strong> {{ $pelanggaran->santri->nama_lengkap ?? 'N/A' }} (NISN: {{ $pelanggaran->santri->nisn ?? 'N/A' }})</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Tanggal Pelanggaran:</strong> {{ \Carbon\Carbon::parse($pelanggaran->tanggal_pelanggaran)->format('d-m-Y') }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Jenis Pelanggaran:</strong> {{ $pelanggaran->jenis_pelanggaran }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Deskripsi Pelanggaran:</strong></p>
        <div class="border border-gray-300 p-4 rounded-md mb-4 bg-white text-gray-800 leading-relaxed">
            {!! nl2br(e($pelanggaran->deskripsi_pelanggaran)) !!}
        </div>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Poin:</strong> {{ $pelanggaran->poin_pelanggaran }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Tindakan Disipliner:</strong> {{ $pelanggaran->tindakan_disipliner ?? '-' }}</p>
        
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Dibuat pada:</strong> {{ \Carbon\Carbon::parse($pelanggaran->created_at)->format('d-m-Y H:i:s') }}</p>
        <p class="text-gray-700"><strong class="font-semibold text-gray-800">Terakhir Diperbarui:</strong> {{ \Carbon\Carbon::parse($pelanggaran->updated_at)->format('d-m-Y H:i:s') }}</p>
    </div>

    <div class="flex flex-wrap gap-3 mt-6">
        <a href="{{ route('admin.pelanggaran.edit', $pelanggaran->id) }}" class="px-4 py-2 bg-yellow-400 text-white font-semibold rounded-md hover:bg-yellow-500 transition">Edit</a>
        <form action="{{ route('admin.pelanggaran.destroy', $pelanggaran->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pelanggaran ini?');" class="inline-block">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-600 text-white font-semibold rounded-md hover:bg-red-700 transition">Hapus</button>
        </form>
        <a href="{{ route('admin.pelanggaran.index') }}" class="px-4 py-2 bg-gray-400 text-white font-semibold rounded-md hover:bg-gray-500 transition">Kembali ke Daftar Pelanggaran</a>
    </div>
</div>
@endsection