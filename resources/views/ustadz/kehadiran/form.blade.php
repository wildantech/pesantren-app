@extends('layouts.tailwind') {{-- Pastikan Anda menggunakan layout yang sesuai dengan Tailwind --}}

@section('title', 'Form Presensi Ustadz')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Form Kehadiran Santri</h1>

    {{-- Alert Pesan Sukses / Gagal --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <form action="{{ route('ustadz.kehadiran.simpan', ['jadwal_id' => $jadwal->id]) }}" method="POST">
        @csrf

        {{-- 🔒 Hidden Inputs untuk Data Presensi --}}
        <input type="hidden" name="jadwal_id" value="{{ $jadwal->id }}">
        <input type="hidden" name="mata_pelajaran_id" value="{{ $jadwal->mata_pelajaran_id }}">
        <input type="hidden" name="kelas_id" value="{{ $jadwal->kelas_id }}">
        <input type="hidden" name="jam_ke" value="{{ $jadwal->jam_ke }}">
        <input type="hidden" name="tanggal" value="{{ now()->format('Y-m-d') }}">

        {{-- 🧾 Info Jadwal --}}
        <div class="mb-6 p-4 rounded-lg border border-gray-300 bg-gray-50 text-gray-800"> {{-- Converted Bootstrap info styling to Tailwind --}}
            <p class="mb-1"><strong>Mata Pelajaran:</strong> {{ $jadwal->mataPelajaran->nama_mapel ?? '-' }}</p>
            <p class="mb-1"><strong>Kelas:</strong> {{ $jadwal->kelas->nama_kelas ?? '-' }}</p>
            <p class="mb-1"><strong>Jam:</strong> {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</p>
            <p class="mb-0"><strong>Tanggal:</strong> {{ now()->format('d-m-Y') }}</p>
        </div>

        {{-- 👥 Presensi Santri --}}
        <div class="overflow-x-auto rounded-lg shadow-md mb-6"> {{-- Converted table-responsive to Tailwind --}}
            <table class="min-w-full divide-y divide-gray-200"> {{-- Converted table styling to Tailwind --}}
                <thead class="bg-gray-100"> {{-- Converted table-light to Tailwind --}}
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Nama Santri</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">H</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">I</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">S</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">A</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">T</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse ($santris as $santri)
                        <tr class="hover:bg-gray-50"> {{-- Converted table-hover to Tailwind --}}
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $santri->nama_lengkap }}</td>
                            @foreach (['H' => 'Hadir', 'I' => 'Izin', 'S' => 'Sakit', 'A' => 'Alpa', 'T' => 'Telat'] as $key => $label)
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-700"> {{-- Added text-center --}}
                                    <input type="radio" name="presensi[{{ $santri->id }}]" value="{{ $key }}" required class="form-radio h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500"> {{-- Converted radio button styling --}}
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">Tidak ada santri dalam kelas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 📤 Tombol Submit --}}
        <div class="mt-6 flex flex-col sm:flex-row sm:space-x-4 space-y-4 sm:space-y-0"> {{-- Converted d-flex gap-2 to Tailwind flex and spacing --}}
            <button type="submit" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-300 ease-in-out transform hover:scale-105"> {{-- Converted btn btn-success --}}
                <i class="fas fa-save mr-2"></i> Simpan Presensi
            </button>
            <a href="{{ route('ustadz.dashboard') }}" class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-300 ease-in-out transform hover:scale-105"> {{-- Converted btn btn-secondary --}}
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection