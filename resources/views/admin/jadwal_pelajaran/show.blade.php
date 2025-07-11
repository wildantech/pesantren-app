@extends('layouts.tailwind') {{-- Pastikan Anda menggunakan layout yang sesuai dengan Tailwind --}}

@section('title', 'Detail Jadwal Pelajaran')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Detail Jadwal Pelajaran</h1>

        <div class="space-y-4 mb-6"> {{-- Menggunakan space-y-4 untuk jarak antar paragraf informasi --}}
            <p class="text-gray-800"><strong class="font-semibold">Mata Pelajaran:</strong> {{ $jadwalPelajaran->mataPelajaran->nama_mapel ?? 'N/A' }}</p>
            <p class="text-gray-800"><strong class="font-semibold">Guru Pengajar:</strong> {{ $jadwalPelajaran->ustadz->nama_lengkap ?? 'N/A' }}</p>
            <p class="text-gray-800"><strong class="font-semibold">Hari:</strong> {{ $jadwalPelajaran->hari }}</p>
            <p class="text-gray-800"><strong class="font-semibold">Jam Mulai:</strong> {{ \Carbon\Carbon::parse($jadwalPelajaran->jam_mulai)->format('H:i') }}</p>
            <p class="text-gray-800"><strong class="font-semibold">Jam Selesai:</strong> {{ \Carbon\Carbon::parse($jadwalPelajaran->jam_selesai)->format('H:i') }}</p>
            <p class="text-gray-800"><strong class="font-semibold">Kelas:</strong> {{ $jadwalPelajaran->kelas->nama_kelas ?? '-' }}</p> {{-- Menambahkan informasi kelas --}}
        </div>

        <div class="flex flex-wrap justify-center md:justify-start gap-3 mt-6">
            <a href="{{ route('admin.jadwal-pelajaran.edit', $jadwalPelajaran->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2">Edit</a>
            
            {{-- Tombol Hapus dengan modal kustom --}}
            <button type="button"
                    class="btn-delete bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                    data-id="{{ $jadwalPelajaran->id }}"
                    data-action="{{ route('admin.jadwal-pelajaran.destroy', $jadwalPelajaran->id) }}"
                    data-message="Apakah Anda yakin ingin menghapus data jadwal pelajaran ini?">
                Hapus
            </button>

            <a href="{{ route('admin.jadwal-pelajaran.index') }}" class="inline-block align-baseline font-semibold text-blue-600 hover:text-blue-800 transition duration-300 ease-in-out py-2 px-6 rounded-lg border border-blue-600 hover:border-blue-800">Kembali ke Daftar Jadwal Pelajaran</a>
        </div>
    </div>
</div>

{{-- Custom Modal for Confirmation --}}
<div id="confirmationModal" class="fixed inset-0 bg-gray-600 bg-opacity-75 flex items-center justify-center hidden z-50">
    <div class="bg-white p-6 rounded-lg shadow-xl max-w-sm w-full">
        <h4 class="text-lg font-bold text-gray-800 mb-4" id="modalTitle">Konfirmasi Hapus</h4>
        <p class="text-gray-700 mb-6" id="modalMessage">Apakah Anda yakin ingin menghapus data ini?</p>
        <form id="modalForm" method="POST">
            @csrf
            @method('DELETE') {{-- Method DELETE untuk penghapusan --}}
            <div class="flex justify-end space-x-3">
                <button type="button" id="cancelButton" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 transition">Batal</button>
                <button type="submit" id="confirmButton" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition">Hapus</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('confirmationModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');
        const modalForm = document.getElementById('modalForm');
        const cancelButton = document.getElementById('cancelButton');
        const deleteButtons = document.querySelectorAll('.btn-delete');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const actionUrl = this.dataset.action;
                const message = this.dataset.message;

                modalTitle.textContent = 'Konfirmasi Hapus';
                modalMessage.textContent = message;
                modalForm.action = actionUrl;
                modal.classList.remove('hidden');
            });
        });

        cancelButton.addEventListener('click', function() {
            modal.classList.add('hidden');
        });

        // Optional: Close modal if clicking outside
        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                modal.classList.add('hidden');
            }
        });
    });
</script>
@endsection
