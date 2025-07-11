@extends('layouts.tailwind')

@section('title', 'Detail Konten Informasi')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-3xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Detail Konten Informasi: {{ $kontenInformasi->judul }}</h1>

    <div class="bg-gray-50 p-6 rounded-lg shadow-sm mb-6 border border-gray-200">
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Judul:</strong> {{ $kontenInformasi->judul }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Kategori:</strong> {{ $kontenInformasi->kategoriKonten->nama_kategori ?? 'Tidak Berkategori' }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Isi Konten:</strong></p>
        <div class="border border-gray-300 p-4 rounded-md mb-4 bg-white text-gray-800 leading-relaxed">
            {!! nl2br(e($kontenInformasi->isi_konten)) !!}
        </div>
        @if ($kontenInformasi->gambar)
            <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Gambar:</strong></p>
            <img src="{{ asset('storage/' . $kontenInformasi->gambar) }}" alt="{{ $kontenInformasi->judul }}" class="max-w-full h-auto rounded-md shadow-md mb-4">
        @else
            <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Gambar:</strong> Tidak ada gambar</p>
        @endif
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Penulis:</strong> {{ $kontenInformasi->penulis->name ?? '-' }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Tanggal Publikasi:</strong> {{ \Carbon\Carbon::parse($kontenInformasi->tanggal_publikasi)->format('d-m-Y') ?? '-' }}</p>
        <p class="text-gray-700 mb-2"><strong class="font-semibold text-gray-800">Dibuat pada:</strong> {{ \Carbon\Carbon::parse($kontenInformasi->created_at)->format('d-m-Y H:i:s') }}</p>
        <p class="text-gray-700"><strong class="font-semibold text-gray-800">Terakhir Diperbarui:</strong> {{ \Carbon\Carbon::parse($kontenInformasi->updated_at)->format('d-m-Y H:i:s') }}</p>
    </div>

    <div class="flex flex-wrap gap-3 mt-6">
        <a href="{{ route('admin.konten-informasi.edit', $kontenInformasi->id) }}" class="px-4 py-2 bg-yellow-400 text-white font-semibold rounded-md hover:bg-yellow-500 transition">Edit</a>
        <form action="{{ route('admin.konten-informasi.destroy', $kontenInformasi->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data konten ini?');" class="inline-block">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-600 text-white font-semibold rounded-md hover:bg-red-700 transition">Hapus</button>
        </form>
        <a href="{{ route('admin.konten-informasi.index') }}" class="px-4 py-2 bg-gray-400 text-white font-semibold rounded-md hover:bg-gray-500 transition">Kembali ke Daftar Konten Informasi</a>
    </div>
</div>
@endsection