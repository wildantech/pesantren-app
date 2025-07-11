@extends('layouts.tailwind')

@section('title', 'Detail Kelas')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Detail Kelas: {{ $kelas->nama_kelas }}</h1>

    <div class="bg-gray-50 p-6 rounded-lg shadow-sm mb-6 border border-gray-200">
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Nama Kelas:</strong> {{ $kelas->nama_kelas }}</p>
        
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Tahun Ajaran:</strong> {{ $kelas->tahun_ajaran }}</p>
        <p class="text-gray-700"><strong class="font-semibold text-gray-800">Wali Kelas:</strong> {{ $kelas->ustadz->nama_lengkap ?? 'Belum Ditentukan' }} (NIP: {{ $kelas->ustadz->nip ?? '-' }})</p>
    
        {{-- Opsional: Tampilkan daftar santri di kelas ini --}}
        {{--
        <h3 class="text-xl font-semibold text-gray-800 mt-6 mb-3">Daftar Santri di Kelas Ini:</h3>
        @if ($kelas->santri->count() > 0)
            <ul class="list-disc list-inside text-gray-700">
                @foreach ($kelas->santri as $santri)
                    <li>{{ $santri->nama_lengkap }} (NISN: {{ $santri->nisn }})</li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-600 italic">Belum ada santri di kelas ini.</p>
        @endif
        --}}
    </div>

    <div class="flex flex-wrap gap-3 mt-6">
        <a href="{{ route('admin.kelas.edit', $kelas->id) }}" class="px-4 py-2 bg-yellow-400 text-white font-semibold rounded-md hover:bg-yellow-500 transition">Edit</a>
        <form action="{{ route('admin.kelas.destroy', $kelas->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?');" class="inline-block">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-600 text-white font-semibold rounded-md hover:bg-red-700 transition">Hapus</button>
        </form>
        <a href="{{ route('admin.kelas.index') }}" class="px-4 py-2 bg-gray-400 text-white font-semibold rounded-md hover:bg-gray-500 transition">Kembali ke Daftar Kelas</a>
    </div>
</div>
@endsection