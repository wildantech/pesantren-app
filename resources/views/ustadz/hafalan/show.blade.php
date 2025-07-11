@extends('layouts.tailwind')

@section('title', 'Detail Hafalan Santri')

@section('content')
<div class="container mx-auto px-4 py-8"> {{-- Menggunakan container responsif Tailwind --}}
    <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-2xl mx-auto md:p-8"> {{-- Menggunakan kelas Tailwind untuk card --}}
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Detail Hafalan Santri</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6"> {{-- Menggunakan grid untuk layout responsif --}}
            <div class="flex flex-col p-3 bg-gray-50 rounded-md border border-gray-200"> {{-- Styling untuk setiap item detail --}}
                <span class="text-gray-500 text-sm font-medium">ID Hafalan:</span>
                <span class="text-gray-800 text-lg font-semibold">{{ $hafalanSantri->id }}</span>
            </div>
            <div class="flex flex-col p-3 bg-gray-50 rounded-md border border-gray-200">
                <span class="text-gray-500 text-sm font-medium">Santri:</span>
                <span class="text-gray-800 text-lg font-semibold">{{ $hafalanSantri->santri->nama_lengkap ?? 'N/A' }}</span>
            </div>
            <div class="flex flex-col p-3 bg-gray-50 rounded-md border border-gray-200">
                <span class="text-gray-500 text-sm font-medium">Kelas Santri:</span>
                <span class="text-gray-800 text-lg font-semibold">{{ $hafalanSantri->santri->kelas->nama_kelas ?? 'N/A' }}</span> {{-- Tampilkan nama kelas santri --}}
            </div>
            <div class="flex flex-col p-3 bg-gray-50 rounded-md border border-gray-200">
                <span class="text-gray-500 text-sm font-medium">Mata Pelajaran:</span>
                <span class="text-gray-800 text-lg font-semibold">{{ $hafalanSantri->mataPelajaran->nama_mapel ?? 'N/A' }}</span>
            </div>
            <div class="flex flex-col p-3 bg-gray-50 rounded-md border border-gray-200">
                <span class="text-gray-500 text-sm font-medium">Progres Poin:</span>
                <span class="text-gray-800 text-lg font-semibold">{{ $hafalanSantri->progress_point }}</span>
            </div>
            <div class="flex flex-col p-3 bg-gray-50 rounded-md border border-gray-200">
                <span class="text-gray-500 text-sm font-medium">Tanggal Setoran:</span>
                <span class="text-gray-800 text-lg font-semibold">{{ \Carbon\Carbon::parse($hafalanSantri->tanggal_setoran)->format('d F Y') }}</span>
            </div>
            <div class="flex flex-col p-3 bg-gray-50 rounded-md border border-gray-200">
                <span class="text-gray-500 text-sm font-medium">Diperbarui Oleh Ustadz:</span>
                <span class="text-gray-800 text-lg font-semibold">{{ $hafalanSantri->lastUpdatedByUstadz->nama_lengkap ?? 'N/A' }}</span>
            </div>
            <div class="flex flex-col p-3 bg-gray-50 rounded-md border border-gray-200">
                <span class="text-gray-500 text-sm font-medium">Dibuat Pada:</span>
                <span class="text-gray-800 text-lg font-semibold">{{ \Carbon\Carbon::parse($hafalanSantri->created_at)->format('d F Y H:i:s') }}</span>
            </div>
            <div class="flex flex-col p-3 bg-gray-50 rounded-md border border-gray-200">
                <span class="text-gray-500 text-sm font-medium">Terakhir Diperbarui:</span>
                <span class="text-gray-800 text-lg font-semibold">{{ \Carbon\Carbon::parse($hafalanSantri->updated_at)->format('d F Y H:i:s') }}</span>
            </div>
        </div>

        <div class="flex justify-center space-x-4 mt-6">
            <a href="{{ route('hafalan_santri.edit', $hafalanSantri->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-6 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2">
                Edit Hafalan
            </a>
            <a href="{{ route('hafalan_santri.index') }}" class="inline-block align-baseline font-semibold text-blue-600 hover:text-blue-800 transition duration-300 ease-in-out py-2 px-6 rounded-lg border border-blue-600 hover:border-blue-800">
                Kembali ke Daftar
            </a>
        </div>
    </div>
</div>
@endsection
