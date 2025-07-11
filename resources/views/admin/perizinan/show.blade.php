@extends('layouts.tailwind')

@section('title', 'Detail Perizinan Santri')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Detail Perizinan Santri</h1>

    <div class="bg-gray-50 p-6 rounded-lg shadow-sm mb-6 border border-gray-200">
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Santri:</strong> {{ $perizinan->santri->nama_lengkap ?? 'N/A' }} (NISN: {{ $perizinan->santri->nisn ?? 'N/A' }})</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Jenis Izin:</strong> {{ $perizinan->jenis_izin }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Alasan:</strong></p>
        <div class="border border-gray-300 p-3 mb-3 rounded-md bg-white text-gray-700">
            {!! nl2br(e($perizinan->alasan_izin)) !!}
        </div>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Tanggal Mulai:</strong> {{ \Carbon\Carbon::parse($perizinan->tanggal_mulai_izin)->format('d-m-Y') }}</p> {{-- Corrected variable name to tanggal_mulai_izin --}}
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Tanggal Selesai:</strong> {{ $perizinan->tanggal_selesai_izin ? \Carbon\Carbon::parse($perizinan->tanggal_selesai_izin)->format('d-m-Y') : '-' }}</p> {{-- Corrected variable name to tanggal_selesai_izin --}}
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Status Persetujuan:</strong>
            @if ($perizinan->status_persetujuan == 'Disetujui')
                <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-green-100 text-green-800">{{ $perizinan->status_persetujuan }}</span>
            @elseif ($perizinan->status_persetujuan == 'Ditolak')
                <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-red-100 text-red-800">{{ $perizinan->status_persetujuan }}</span>
            @else
                <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">{{ $perizinan->status_persetujuan }}</span>
            @endif
        </p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Catatan Admin:</strong> {{ $perizinan->catatan_penyetuju ?? '-' }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Dibuat pada:</strong> {{ \Carbon\Carbon::parse($perizinan->created_at)->format('d-m-Y H:i:s') }}</p>
        <p class="text-gray-700"><strong class="font-semibold text-gray-800">Terakhir Diperbarui:</strong> {{ \Carbon\Carbon::parse($perizinan->updated_at)->format('d-m-Y H:i:s') }}</p>
    </div>

    <div class="flex flex-wrap gap-3 mt-6">
        <a href="{{ route('admin.perizinan.edit', $perizinan->id) }}" class="px-4 py-2 bg-yellow-400 text-white font-semibold rounded-md hover:bg-yellow-500 transition">Edit</a>
        <form action="{{ route('admin.perizinan.destroy', $perizinan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data perizinan ini?');" class="inline-block">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-600 text-white font-semibold rounded-md hover:bg-red-700 transition">Hapus</button>
        </form>
        <a href="{{ route('admin.perizinan.index') }}" class="px-4 py-2 bg-gray-400 text-white font-semibold rounded-md hover:bg-gray-500 transition">Kembali ke Daftar Perizinan</a>
    </div>
</div>
@endsection