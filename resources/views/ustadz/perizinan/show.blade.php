@extends('layouts.tailwind') {{-- Pastikan Anda menggunakan layout yang sesuai dengan Tailwind --}}

@section('title', 'Detail Izin Santri')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-lg p-6 max-w-2xl mx-auto">
        <h3 class="text-3xl font-bold text-gray-800 mb-6 text-center">Detail Izin</h3>

        <div class="space-y-4 mb-6"> {{-- Menggunakan space-y-4 untuk jarak antar paragraf informasi --}}
            <p class="text-gray-800"><strong class="font-semibold">Santri:</strong> {{ $perizinan->santri->nama_lengkap ?? 'N/A' }}</p>
            <p class="text-gray-800"><strong class="font-semibold">Alasan:</strong> {{ $perizinan->alasan_izin ?? '-' }}</p> {{-- Menggunakan alasan_izin sesuai model Perizinan --}}
            <p class="text-gray-800"><strong class="font-semibold">Waktu:</strong> {{ \Carbon\Carbon::parse($perizinan->tanggal_mulai_izin)->format('d M Y') }} - {{ \Carbon\Carbon::parse($perizinan->tanggal_selesai_izin)->format('d M Y') }}</p> {{-- Menggunakan tanggal_mulai_izin dan tanggal_selesai_izin --}}
            <p class="text-gray-800"><strong class="font-semibold">Status:</strong>
                @php
                    $statusClass = '';
                    switch($perizinan->status_persetujuan) {
                        case 'Disetujui':
                            $statusClass = 'bg-green-100 text-green-800';
                            break;
                        case 'Ditolak':
                            $statusClass = 'bg-red-100 text-red-800';
                            break;
                        case 'Pending':
                            $statusClass = 'bg-yellow-100 text-yellow-800';
                            break;
                        default:
                            $statusClass = 'bg-gray-100 text-gray-800';
                            break;
                    }
                @endphp
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                    {{ $perizinan->status_persetujuan }}
                </span>
            </p>
        </div>

        @if($perizinan->status_persetujuan === 'Pending') {{-- Menggunakan status_persetujuan --}}
            <div class="flex justify-center space-x-4 mt-6">
                {{-- Tombol Setujui --}}
                <button type="button"
                        class="btn-action bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105"
                        data-id="{{ $perizinan->id }}"
                        data-status="Disetujui"
                        data-action="{{ route('ustadz.perizinan.setujui', $perizinan->id) }}"
                        data-message="Setujui izin ini?">
                    Setujui
                </button>

                {{-- Tombol Tolak --}}
                <button type="button"
                        class="btn-action bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105"
                        data-id="{{ $perizinan->id }}"
                        data-status="Ditolak"
                        data-action="{{ route('ustadz.perizinan.setujui', $perizinan->id) }}" {{-- Route yang sama, hanya status yang berbeda --}}
                        data-message="Tolak izin ini?">
                    Tolak
                </button>
            </div>
        @endif

        <div class="flex justify-center mt-6">
            <a href="{{ route('ustadz.perizinan.index') }}" class="inline-block align-baseline font-semibold text-blue-600 hover:text-blue-800 transition duration-300 ease-in-out py-2 px-6 rounded-lg border border-blue-600 hover:border-blue-800">
                Kembali ke Daftar Izin
            </a>
        </div>
    </div>
</div>

{{-- Custom Modal for Confirmation (sama seperti daftar-perizinan-ustadz) --}}
<div id="confirmationModal" class="fixed inset-0 bg-gray-600 bg-opacity-75 flex items-center justify-center hidden z-50">
    <div class="bg-white p-6 rounded-lg shadow-xl max-w-sm w-full">
        <h4 class="text-lg font-bold text-gray-800 mb-4" id="modalTitle">Konfirmasi Aksi</h4>
        <p class="text-gray-700 mb-6" id="modalMessage">Apakah Anda yakin ingin melakukan aksi ini?</p>
        <form id="modalForm" method="POST">
            @csrf
            <input type="hidden" name="_method" value="POST"> {{-- Default to POST, will be updated if needed --}}
            <input type="hidden" name="status_persetujuan" id="modalStatusInput">
            <div class="flex justify-end space-x-3">
                <button type="button" id="cancelButton" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 transition">Batal</button>
                <button type="submit" id="confirmButton" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Konfirmasi</button>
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
        const modalStatusInput = document.getElementById('modalStatusInput');
        const cancelButton = document.getElementById('cancelButton');
        const actionButtons = document.querySelectorAll('.btn-action');

        actionButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const status = this.dataset.status;
                const actionUrl = this.dataset.action;
                const message = this.dataset.message;

                modalTitle.textContent = `Konfirmasi ${status === 'Disetujui' ? 'Persetujuan' : 'Penolakan'}`;
                modalMessage.textContent = message;
                modalForm.action = actionUrl;
                modalStatusInput.value = status;
                modal.classList.remove('hidden');

                // Jika aksi adalah 'setujui' atau 'tolak' yang menggunakan route yang sama
                // dan methodnya PUT, pastikan input hidden _method diatur
                modalForm.querySelector('input[name="_method"]').value = 'POST'; // Default to POST
                // Jika route setujui/tolak menggunakan PUT, Anda bisa menambahkan logika di sini
                // Contoh: if (actionUrl.includes('/setujui') || actionUrl.includes('/tolak')) { modalForm.querySelector('input[name="_method"]').value = 'PUT'; }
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
