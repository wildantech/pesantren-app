@extends('layouts.tailwind') {{-- Pastikan Anda memiliki layout dasar Tailwind --}}

@section('title', 'Edit Informasi Pondok')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-4xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Edit Informasi Pondok</h1>

    @if (session('success'))
        <div class="mb-6 px-4 py-3 bg-green-100 border border-green-400 text-green-700 rounded relative">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 px-4 py-3 bg-red-100 border border-red-400 text-red-700 rounded relative">
            <strong class="font-bold">Terjadi kesalahan!</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pondok_info.update') }}" method="POST" enctype="multipart/form-data" id="pondokInfoForm">
        @csrf
        @method('PUT') {{-- Menggunakan metode PUT untuk update --}}

        <div class="mb-4">
            <label for="nama_pondok" class="block text-gray-700 text-sm font-bold mb-2">Nama Pondok</label>
            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-custom-teal @error('nama_pondok') border-red-500 @enderror" id="nama_pondok" name="nama_pondok" value="{{ old('nama_pondok', $pondokInfo->nama_pondok) }}">
            @error('nama_pondok')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="alamat" class="block text-gray-700 text-sm font-bold mb-2">Alamat</label>
            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-custom-teal @error('alamat') border-red-500 @enderror" id="alamat" name="alamat" value="{{ old('alamat', $pondokInfo->alamat) }}">
            @error('alamat')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="telepon" class="block text-gray-700 text-sm font-bold mb-2">Telepon</label>
            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-custom-teal @error('telepon') border-red-500 @enderror" id="telepon" name="telepon" value="{{ old('telepon', $pondokInfo->telepon) }}">
            @error('telepon')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
            <input type="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-custom-teal @error('email') border-red-500 @enderror" id="email" name="email" value="{{ old('email', $pondokInfo->email) }}">
            @error('email')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="deskripsi_singkat" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Singkat</label>
            <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-custom-teal @error('deskripsi_singkat') border-red-500 @enderror" id="deskripsi_singkat" name="deskripsi_singkat" rows="8">{{ old('deskripsi_singkat', $pondokInfo->deskripsi_singkat) }}</textarea>
            @error('deskripsi_singkat')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="visi" class="block text-gray-700 text-sm font-bold mb-2">Visi</label>
            <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-custom-teal @error('visi') border-red-500 @enderror" id="visi" name="visi" rows="8">{{ old('visi', $pondokInfo->visi) }}</textarea>
            @error('visi')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="misi" class="block text-gray-700 text-sm font-bold mb-2">Misi</label>
            <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-custom-teal @error('misi') border-red-500 @enderror" id="misi" name="misi" rows="8">{{ old('misi', $pondokInfo->misi) }}</textarea>
            @error('misi')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="logo" class="block text-gray-700 text-sm font-bold mb-2">Logo (Opsional)</label>
            @if($pondokInfo->logo)
                <div class="mb-2">
                    <p class="text-gray-600 text-sm">Logo saat ini:</p>
                    <img src="{{ asset('storage/' . $pondokInfo->logo) }}" alt="Logo Pondok" class="max-w-xs h-auto rounded-md shadow-sm border border-gray-200">
                </div>
            @endif
            <input type="file" class="block w-full text-sm text-gray-700
                file:mr-4 file:py-2 file:px-4
                file:rounded-md file:border-0
                file:text-sm file:font-semibold
                file:bg-custom-teal-light file:text-custom-teal
                hover:file:bg-custom-teal-lighter" id="logo" name="logo" accept="image/*">
            @error('logo')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between mt-6">
            <button type="submit" class="bg-custom-teal hover:bg-custom-teal-darker text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.dashboard') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Batal
            </a>
        </div>
    </form>
</div>

{{-- Memuat CKEditor 5 Classic Editor dari CDN --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let deskripsiEditor;
        let visiEditor;
        let misiEditor;

        // Inisialisasi CKEditor untuk Deskripsi Singkat
        ClassicEditor
            .create( document.querySelector( '#deskripsi_singkat' ) )
            .then( editor => {
                deskripsiEditor = editor;
            } )
            .catch( error => {
                console.error( 'Error creating Deskripsi Singkat editor:', error );
            } );

        // Inisialisasi CKEditor untuk Visi
        ClassicEditor
            .create( document.querySelector( '#visi' ) )
            .then( editor => {
                visiEditor = editor;
            } )
            .catch( error => {
                console.error( 'Error creating Visi editor:', error );
            } );

        // Inisialisasi CKEditor untuk Misi
        ClassicEditor
            .create( document.querySelector( '#misi' ) )
            .then( editor => {
                misiEditor = editor;
            } )
            .catch( error => {
                console.error( 'Error creating Misi editor:', error );
            } );

        // Dapatkan elemen form
        const form = document.getElementById('pondokInfoForm');

        // Tambahkan event listener untuk submit form
        form.addEventListener('submit', function() {
            if (deskripsiEditor) {
                document.querySelector('#deskripsi_singkat').value = deskripsiEditor.getData();
            }
            if (visiEditor) {
                document.querySelector('#visi').value = visiEditor.getData();
            }
            if (misiEditor) {
                document.querySelector('#misi').value = misiEditor.getData();
            }
        });
    });
</script>

<style>
    /* Definisi warna kustom Tailwind untuk konsistensi */
    .bg-custom-teal { background-color: #008080; }
    .text-custom-teal { color: #008080; }
    .hover\:bg-custom-teal-darker:hover { background-color: #006666; }
    .bg-custom-teal-light { background-color: #e0f2f2; } /* Warna lebih terang untuk file input */
    .hover\:bg-custom-teal-lighter:hover { background-color: #cce0e0; } /* Hover state untuk file input */
</style>
@endsection
