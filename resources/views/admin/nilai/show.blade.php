@extends('layouts.tailwind')

@section('title', 'Detail Nilai Santri')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Detail Nilai Santri</h1>

    <div class="bg-gray-50 p-6 rounded-lg shadow-sm mb-6 border border-gray-200">
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Santri:</strong> {{ $nilai->santri->nama_lengkap ?? 'N/A' }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Mata Pelajaran:</strong> {{ $nilai->mataPelajaran->nama_mapel ?? 'N/A' }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Nilai Hafalan:</strong> {{ $nilai->nilai_hafalan }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Nilai Pembacaan:</strong> {{ $nilai->nilai_pembacaan }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Nilai Pemahaman:</strong> {{ $nilai->nilai_pemahaman }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Semester:</strong> {{ $nilai->semester }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Tahun Ajaran:</strong> {{ $nilai->tahun_ajaran }}</p>
        <p class="text-gray-700"><strong class="font-semibold text-gray-800">Catatan Ustadz:</strong> {{ $nilai->catatan_ustadz ?? '-' }}</p>
    </div>

    <div class="flex flex-wrap gap-3 mt-6">
        @if ($nilai && $nilai->id)
            <a href="{{ route('admin.nilai.edit', $nilai->id) }}" class="px-4 py-2 bg-yellow-400 text-white font-semibold rounded-md hover:bg-yellow-500 transition">Edit</a>
            <form action="{{ route('admin.nilai.destroy', $nilai->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data nilai ini?');" class="inline-block">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white font-semibold rounded-md hover:bg-red-700 transition">Hapus</button>
            </form>
        @else
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative" role="alert">
                Data nilai tidak lengkap atau tidak ditemukan untuk diedit/dihapus.
            </div>
        @endif
        <a href="{{ route('admin.nilai.index') }}" class="px-4 py-2 bg-gray-400 text-white font-semibold rounded-md hover:bg-gray-500 transition">Kembali ke Daftar Nilai</a>
    </div>
</div>
@endsection