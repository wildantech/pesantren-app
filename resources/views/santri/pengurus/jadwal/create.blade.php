@extends('layouts.tailwind')

@section('title', 'Buat Jadwal Pengurus')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-2xl mx-auto my-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Buat Jadwal untuk Jabatan {{ ucfirst($pengurusAktif->jabatan) }}</h1>
    <p class="text-center text-gray-600 mb-6">Sebagai pengurus divisi {{ ucfirst($pengurusAktif->divisi) }}, Anda dapat membuat jadwal berikut:</p>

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

    <form action="{{ route('santri.pengurus.jadwal.store') }}" method="POST">
        @csrf

        {{-- Input Hari --}}
        <div class="mb-4">
            <label for="hari" class="block text-gray-700 text-sm font-bold mb-2">Hari Jadwal</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 @error('hari') border-red-500 @enderror" id="hari" name="hari" required>
                <option value="">-- Pilih Hari --</option>
                @foreach ($daysOfWeek as $day)
                    <option value="{{ $day }}" {{ old('hari') == $day ? 'selected' : '' }}>{{ $day }}</option>
                @endforeach
            </select>
            @error('hari')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Input Jenis Jadwal --}}
        <div class="mb-4">
            <label for="jenis_jadwal" class="block text-gray-700 text-sm font-bold mb-2">Jenis Jadwal</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 @error('jenis_jadwal') border-red-500 @enderror" id="jenis_jadwal" name="jenis_jadwal" required>
                <option value="">-- Pilih Jenis Jadwal --</option>
                @foreach ($availableJadwalTypes as $type)
                    <option value="{{ $type }}" {{ old('jenis_jadwal') == $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
            @error('jenis_jadwal')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Input Waktu Opsi (Kondisional untuk Adzan, Dapur, Kebersihan) --}}
        <div class="mb-4" id="waktu_opsi_container" style="display: none;">
            <label for="waktu_opsi" class="block text-gray-700 text-sm font-bold mb-2">Waktu</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 @error('waktu_opsi') border-red-500 @enderror" id="waktu_opsi" name="waktu_opsi">
                <option value="">-- Pilih Waktu --</option>
                {{-- Opsi akan diisi oleh JavaScript --}}
            </select>
            @error('waktu_opsi')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Input untuk Anggota yang Ditugaskan (Santri/Ustadz) --}}
        <div class="mb-4">
            <label for="assigned_members" class="block text-gray-700 text-sm font-bold mb-2">
                Pilih Anggota yang Ditugaskan
            </label>
            <select multiple class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 @error('assigned_members') border-red-500 @enderror" id="assigned_members" name="assigned_members[]">
                <option value="">-- Pilih Anggota --</option>
                @foreach ($membersToSelect as $member)
                    <option value="{{ $member['id'] }}" {{ in_array($member['id'], old('assigned_members', [])) ? 'selected' : '' }}>
                        {{ $member['nama_lengkap'] }}
                    </option>
                @endforeach
            </select>
            @error('assigned_members')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
            <p class="text-xs text-gray-500 mt-1">Tekan CTRL (Windows) atau Command (Mac) untuk memilih lebih dari satu.</p>
        </div>

        <div class="mb-4">
            <label for="deskripsi" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi (Opsional)</label>
            <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 @error('deskripsi') border-red-500 @enderror" id="deskripsi" name="deskripsi" rows="4" placeholder="Contoh: Imam Sholat Subuh, Piket Bersih-bersih Masjid">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="lokasi" class="block text-gray-700 text-sm font-bold mb-2">Lokasi (Opsional)</label>
            <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 @error('lokasi') border-red-500 @enderror" id="lokasi" name="lokasi" value="{{ old('lokasi') }}" placeholder="Contoh: Masjid Utama, Dapur Putra">
            @error('lokasi')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Simpan Jadwal
            </button>
            <a href="{{ route('santri.pengurus.jadwal.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jenisJadwalSelect = document.getElementById('jenis_jadwal');
        const waktuOpsiContainer = document.getElementById('waktu_opsi_container');
        const waktuOpsiSelect = document.getElementById('waktu_opsi');

        // Data opsi waktu dari PHP ke JavaScript
        const waktuSholatOptions = @json($waktuSholatOptions);
        const waktuDapurOptions = @json($waktuDapurOptions);
        const waktuKebersihanOptions = @json($waktuKebersihanOptions);
        const pengurusJabatan = "{{ $pengurusAktif->jabatan }}";

        function updateWaktuOpsi() {
            const selectedJenisJadwal = jenisJadwalSelect.value;
            let optionsToDisplay = [];
            let showContainer = false;

            // Kosongkan opsi yang ada
            waktuOpsiSelect.innerHTML = '<option value="">-- Pilih Waktu --</option>';

            if (selectedJenisJadwal === 'Adzan') {
                optionsToDisplay = waktuSholatOptions;
                showContainer = true;
            } else if (pengurusJabatan === 'dapur' && (selectedJenisJadwal === 'Jadwal Piket Dapur' || selectedJenisJadwal === 'Menu Makanan')) {
                optionsToDisplay = waktuDapurOptions;
                showContainer = true;
            } else if (pengurusJabatan === 'kebersihan' && (selectedJenisJadwal === 'Jadwal Piket Kebersihan Pondok' || selectedJenisJadwal === 'Jadwal Piket Kebersihan MA')) {
                optionsToDisplay = waktuKebersihanOptions;
                showContainer = true;
            }
            // Untuk keamanan (Jadwal Jaga Malam), showContainer akan tetap false, sehingga container disembunyikan

            if (showContainer) {
                optionsToDisplay.forEach(function(waktu) {
                    const option = document.createElement('option');
                    option.value = waktu;
                    option.textContent = waktu;
                    // Pertahankan nilai old() jika ada
                    if ("{{ old('waktu_opsi') }}" === waktu) {
                        option.selected = true;
                    }
                    waktuOpsiSelect.appendChild(option);
                });
                waktuOpsiContainer.style.display = 'block';
            } else {
                waktuOpsiContainer.style.display = 'none';
            }
        }

        // Panggil saat halaman dimuat (untuk old() value)
        updateWaktuOpsi();

        // Panggil saat jenis jadwal berubah
        jenisJadwalSelect.addEventListener('change', updateWaktuOpsi);
    });
</script>
@endsection
