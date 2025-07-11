@extends('layouts.tailwind') {{-- Pastikan Anda menggunakan layout dasar Tailwind --}}

@section('title', 'Detail Wali Santri: ' . $wali->nama_wali) {{-- Menggunakan nama_wali karena itu yang ada di form --}}

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Detail Wali Santri: {{ $wali->nama_wali }}</h1>

        <div class="bg-gray-50 border border-gray-200 rounded-lg shadow-sm p-6 mb-6">
            <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Nama Lengkap:</strong> {{ $wali->nama_wali }}</p>
            <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Nomor HP:</strong> {{ $wali->no_hp_wali }}</p>
            <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Email:</strong> {{ $wali->email_wali ?? '-' }}</p>
            <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Alamat:</strong> {{ $wali->alamat_wali }}</p>
            <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Hubungan dengan Santri:</strong> {{ $wali->hubungan_dengan_santri }}</p>
            
            <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Santri yang Diasuh:</strong><br>
                @forelse ($wali->santri as $santri)
                    <span class="block ml-4">• {{ $santri->nama_lengkap }} (NISN: {{ $santri->nisn }})</span>
                @empty
                    <em class="block ml-4 text-gray-500">Tidak ada santri terkait</em>
                @endforelse
            </p>
        </div>

        <div class="flex flex-wrap justify-center md:justify-end space-x-2">
            <a href="{{ route('admin.walis.edit', $wali->id) }}" class="px-5 py-2 bg-yellow-500 text-white font-semibold rounded-lg hover:bg-yellow-600 transition duration-300 ease-in-out transform hover:scale-105">Edit</a>
            <form action="{{ route('admin.walis.destroy', $wali->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus wali ini? Data terkait akan hilang secara permanen.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-5 py-2 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition duration-300 ease-in-out transform hover:scale-105">Hapus</button>
            </form>
            <a href="{{ route('admin.walis.index') }}" class="px-5 py-2 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500 transition duration-300 ease-in-out transform hover:scale-105">Kembali ke Daftar Wali Santri</a>
        </div>
    </div>
</div>
@endsection