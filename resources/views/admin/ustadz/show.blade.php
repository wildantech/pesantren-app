@extends('layouts.tailwind') {{-- Pastikan Anda menggunakan layout dasar Tailwind --}}

@section('title', 'Detail Ustadz: ' . $ustadz->nama_lengkap)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Detail Ustadz: {{ $ustadz->nama_lengkap }}</h1>

        <div class="bg-gray-50 border border-gray-200 rounded-lg shadow-sm p-6 mb-6">
            <div class="flex flex-col items-center mb-6">
                @if ($ustadz->foto_profil)
                    <img src="{{ asset('storage/' . $ustadz->foto_profil) }}" alt="Foto Profil" class="w-48 h-48 object-cover rounded-full shadow-md mb-4 border-4 border-indigo-200">
                @else
                    <div class="w-48 h-48 flex items-center justify-center bg-gray-200 rounded-full text-gray-500 text-sm mb-4 border-4 border-indigo-200">
                        Tidak ada foto profil.
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                <div>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">NIP:</strong> {{ $ustadz->nip }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Nama Lengkap:</strong> {{ $ustadz->nama_lengkap }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Jenis Kelamin:</strong> {{ $ustadz->jenis_kelamin }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Tempat, Tanggal Lahir:</strong> {{ $ustadz->tempat_lahir }}, {{ $ustadz->tanggal_lahir ? \Carbon\Carbon::parse($ustadz->tanggal_lahir)->format('d F Y') : '-' }}</p>
                </div>
                <div>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Alamat:</strong> {{ $ustadz->alamat }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Nomor HP:</strong> {{ $ustadz->no_hp ?? '-' }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Email:</strong> {{ $ustadz->email ?? '-' }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Spesialisasi:</strong> {{ $ustadz->spesialisasi ?? '-' }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Status Aktif:</strong> {{ $ustadz->status_aktif }}</p>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap justify-center md:justify-end space-x-2">
            <a href="{{ route('admin.ustadz.edit', $ustadz->id) }}" class="px-5 py-2 bg-yellow-500 text-white font-semibold rounded-lg hover:bg-yellow-600 transition duration-300 ease-in-out transform hover:scale-105">Edit</a>
            <form action="{{ route('admin.ustadz.destroy', $ustadz->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ustadz ini? Data terkait akan hilang secara permanen.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-5 py-2 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition duration-300 ease-in-out transform hover:scale-105">Hapus</button>
            </form>
            <a href="{{ route('admin.ustadz.index') }}" class="px-5 py-2 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500 transition duration-300 ease-in-out transform hover:scale-105">Kembali ke Daftar Ustadz</a>
        </div>
    </div>
</div>
@endsection