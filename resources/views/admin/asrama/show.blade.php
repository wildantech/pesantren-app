@extends('layouts.tailwind')

@section('title', 'Detail Asrama')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Detail Asrama: {{ $asrama->nama_asrama }}</h1>

    <div class="bg-gray-50 p-6 rounded-lg shadow-sm mb-6 border border-gray-200">
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Nama Asrama:</strong> {{ $asrama->nama_asrama }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Jenis Asrama:</strong> {{ $asrama->jenis_asrama }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Kapasitas:</strong> {{ $asrama->kapasitas }}</p>
        <p class="text-gray-700"><strong class="font-semibold text-gray-800">Lokasi:</strong> {{ $asrama->lokasi ?? '-' }}</p>
        {{-- Opsional: Tampilkan daftar santri di asrama ini --}}
        {{--
        <h3 class="text-xl font-semibold text-gray-800 mt-6 mb-3">Daftar Santri di Asrama Ini:</h3>
        @if ($asrama->santri->count() > 0)
            <ul class="list-disc list-inside text-gray-700">
                @foreach ($asrama->santri as $santri)
                    <li>{{ $santri->nama_lengkap }} (NISN: {{ $santri->nisn }})</li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-600 italic">Belum ada santri di asrama ini.</p>
        @endif
        --}}
    </div>

    <div class="flex flex-wrap gap-3 mt-6">
        <a href="{{ route('admin.asrama.edit', $asrama->id) }}" class="px-4 py-2 bg-yellow-400 text-white font-semibold rounded-md hover:bg-yellow-500 transition">Edit</a>
        <form action="{{ route('admin.asrama.destroy', $asrama->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus asrama ini?');" class="inline-block">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-600 text-white font-semibold rounded-md hover:bg-red-700 transition">Hapus</button>
        </form>
        <a href="{{ route('admin.asrama.index') }}" class="px-4 py-2 bg-gray-400 text-white font-semibold rounded-md hover:bg-gray-500 transition">Kembali ke Daftar Asrama</a>
    </div>
</div>
@endsection