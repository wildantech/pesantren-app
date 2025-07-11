@extends('layouts.tailwind') {{-- Asumsi Anda memiliki layout dasar Tailwind --}}

@section('title', $kontenInformasi->judul)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white p-8 rounded-lg shadow-xl max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-900 mb-4 text-center">{{ $kontenInformasi->judul }}</h1>
        <p class="text-gray-600 text-sm mb-6 text-center">
            Dipublikasikan pada: {{ \Carbon\Carbon::parse($kontenInformasi->tanggal_publikasi)->translatedFormat('d F Y') }}
            @if($kontenInformasi->penulis)
                • Oleh: {{ $kontenInformasi->penulis->name }}
            @endif
            @if($kontenInformasi->kategoriKonten)
                • Kategori: {{ $kontenInformasi->kategoriKonten->nama_kategori }}
            @endif
        </p>

        @if($kontenInformasi->gambar)
            <div class="mb-8 flex justify-center">
                <img src="{{ asset('storage/' . $kontenInformasi->gambar) }}" alt="{{ $kontenInformasi->judul }}" class="rounded-lg shadow-md max-h-96 w-auto object-cover">
            </div>
        @endif

        <div class="prose max-w-none text-gray-800 leading-relaxed text-lg">
            {!! $kontenInformasi->isi_konten !!}
        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('welcome') }}" class="inline-block bg-custom-teal hover:bg-custom-teal-darker text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

<style>
    /* Definisi warna kustom Tailwind untuk konsistensi */
    .bg-custom-teal { background-color: #008080; }
    .text-custom-teal { color: #008080; }
    .hover\:bg-custom-teal-darker:hover { background-color: #006666; }
</style>
@endsection
