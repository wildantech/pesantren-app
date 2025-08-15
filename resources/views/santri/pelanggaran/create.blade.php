
@extends('layouts.tailwind')

@section('title', 'Catat Pelanggaran Santri')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Catat Pelanggaran Santri</h1>
    <form action="{{ route('santri.pelanggaran.store') }}" method="POST" class="bg-white p-6 rounded shadow-md">
        @csrf
        <div class="mb-4">
            <label for="santri_id" class="block text-gray-700 font-semibold mb-2">Santri Pelaku</label>
            <select name="santri_id" id="santri_id" class="w-full border rounded px-3 py-2">
                @foreach($santriList as $santri)
                    <option value="{{ $santri->id }}">{{ $santri->nama_lengkap }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label for="jenis_pelanggaran" class="block text-gray-700 font-semibold mb-2">Jenis Pelanggaran</label>
            <select name="jenis_pelanggaran" id="jenis_pelanggaran" class="w-full border rounded px-3 py-2">
                <option value="Ringan">Ringan</option>
                <option value="Sedang">Sedang</option>
                <option value="Berat">Berat</option>
            </select>
        </div>
        <div class="mb-4">
            <label for="deskripsi_pelanggaran" class="block text-gray-700 font-semibold mb-2">Deskripsi Pelanggaran</label>
            <textarea name="deskripsi_pelanggaran" id="deskripsi_pelanggaran" rows="3" class="w-full border rounded px-3 py-2"></textarea>
        </div>
        <div class="mb-4">
            <label for="poin_pelanggaran" class="block text-gray-700 font-semibold mb-2">Poin Pelanggaran</label>
            <input type="number" name="poin_pelanggaran" id="poin_pelanggaran" class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-4">
            <label for="tanggal_pelanggaran" class="block text-gray-700 font-semibold mb-2">Tanggal Pelanggaran</label>
            <input type="date" name="tanggal_pelanggaran" id="tanggal_pelanggaran" class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-4">
            <label for="tindakan_disipliner" class="block text-gray-700 font-semibold mb-2">Tindakan Disipliner</label>
            <input type="text" name="tindakan_disipliner" id="tindakan_disipliner" class="w-full border rounded px-3 py-2">
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>
@endsection