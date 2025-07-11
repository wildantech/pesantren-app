@extends('layouts.tailwind') {{-- Pastikan Anda menggunakan layout dasar Tailwind --}}

@section('title', 'Detail Santri: ' . $santri->nama_lengkap)

@section('content')
{{-- HEADER SECTION --}}
<header class="bg-indigo-600 text-white p-4 shadow-md">
    <div class="container mx-auto flex justify-between items-center">
        <a href="#" class="text-2xl font-bold">Manajemen Pondok</a>
        <nav>
            <ul class="flex space-x-4">
                <li><a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-200 transition">Dashboard</a></li>
                <li><a href="{{ route('admin.santri.index') }}" class="hover:text-indigo-200 transition">Data Santri</a></li>
                <li><a href="{{ route('admin.perizinan.index') }}" class="hover:text-indigo-200 transition">Perizinan</a></li>
                <li><a href="{{ route('admin.rekap.pembayaran.index') }}" class="hover:text-indigo-200 transition">Pembayaran</a></li>
                {{-- Tambahkan link navigasi lain sesuai kebutuhan --}}
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-indigo-200 transition">Logout</button>
                    </form>
                </li>
            </ul>
        </nav>
    </div>
</header>
{{-- END HEADER SECTION --}}

<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Detail Santri: {{ $santri->nama_lengkap }}</h1>

        <div class="bg-gray-50 border border-gray-200 rounded-lg shadow-sm p-6 mb-6">
            <div class="flex flex-col items-center mb-6">
                @if ($santri->foto_profil)
                    <img src="{{ asset('storage/' . $santri->foto_profil) }}" alt="Foto Profil" class="w-48 h-48 object-cover rounded-full shadow-md mb-4 border-4 border-indigo-200">
                @else
                    <div class="w-48 h-48 flex items-center justify-center bg-gray-200 rounded-full text-gray-500 text-sm mb-4 border-4 border-indigo-200">
                        Tidak ada foto profil.
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                <div>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">NISN:</strong> {{ $santri->nisn }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Nama Lengkap:</strong> {{ $santri->nama_lengkap }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Nama Panggilan:</strong> {{ $santri->nama_panggilan ?? '-' }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Tempat, Tanggal Lahir:</strong> {{ $santri->tempat_lahir }}, {{ $santri->tanggal_lahir ? \Carbon\Carbon::parse($santri->tanggal_lahir)->format('d F Y') : '-' }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Jenis Kelamin:</strong> {{ $santri->jenis_kelamin }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Agama:</strong> {{ $santri->agama }}</p>
                </div>
                <div>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Alamat:</strong> {{ $santri->alamat }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Nomor HP Santri:</strong> {{ $santri->no_hp_santri ?? '-' }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Angkatan Masuk:</strong> {{ $santri->angkatan_masuk }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Status Aktif:</strong> {{ $santri->status_aktif }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Kelas:</strong> {{ $santri->kelas->nama_kelas ?? '-' }}</p>
                    <p class="mb-2"><strong class="font-semibold text-gray-800">Asrama:</strong> {{ $santri->asrama->nama_asrama ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap justify-center md:justify-end space-x-2">
            <a href="{{ route('admin.santri.edit', $santri->id) }}" class="px-5 py-2 bg-yellow-500 text-white font-semibold rounded-lg hover:bg-yellow-600 transition duration-300 ease-in-out transform hover:scale-105">Edit</a>
            <form action="{{ route('admin.santri.destroy', $santri->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus santri ini? Data terkait akan hilang secara permanen.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-5 py-2 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition duration-300 ease-in-out transform hover:scale-105">Hapus</button>
            </form>
            <a href="{{ route('admin.santri.index') }}" class="px-5 py-2 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500 transition duration-300 ease-in-out transform hover:scale-105">Kembali ke Daftar Santri</a>
        </div>
    </div>
</div>
@endsection