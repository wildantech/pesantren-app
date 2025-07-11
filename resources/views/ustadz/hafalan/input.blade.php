{{-- resources/views/ustadz/hafalan/input.blade.php --}}

@extends('layouts.tailwind') {{-- Sesuaikan dengan layout Tailwind Anda --}}

@section('title', 'Input Setoran Hafalan Santri') {{-- Menambahkan judul halaman --}}

@section('content')
<div class="container mx-auto px-4 py-8"> {{-- Menggunakan kelas container responsif Tailwind --}}
    <div class="flex items-center justify-between mb-6"> {{-- Mengganti d-sm-flex, align-items-center, justify-content-between, mb-4 --}}
        <h1 class="text-3xl font-bold text-gray-800">Input Setoran Hafalan Santri</h1> {{-- Mengganti h3, mb-0, text-gray-800 --}}
    </div>

    {{-- Alert sukses --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Alert error --}}
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg mb-4 p-6"> {{-- Mengganti card shadow, mb-4, card-body --}}
        <div class="bg-gray-200 py-3 px-4 rounded-t-lg mb-4"> {{-- Mengganti card-header py-3 --}}
            <h6 class="font-bold text-indigo-700">Form Setoran Hafalan</h6> {{-- Mengganti m-0 font-weight-bold text-primary --}}
        </div>

        <form action="{{ route('ustadz.hafalan.store') }}" method="POST" class="space-y-4"> {{-- Menambahkan space-y-4 untuk jarak antar form-group --}}
            @csrf

            <div class="mb-4"> {{-- Mengganti form-group --}}
                <label for="kelas_id" class="block text-gray-700 text-sm font-bold mb-2">Pilih Kelas:</label>
                @if ($selectedKelasId)
                    {{-- Jika ustadz adalah wali kelas, tampilkan kelas yang diampu saja --}}
                    <input type="text" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-100 cursor-not-allowed" value="{{ $kelas->first()->nama_kelas }}" disabled>
                    <input type="hidden" name="kelas_id" id="kelas_id" value="{{ $selectedKelasId }}">
                @else
                    {{-- Jika bukan wali kelas, tampilkan dropdown semua kelas --}}
                    <select name="kelas_id" id="kelas_id" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kelas_id') border-red-500 @enderror" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelas as $kls)
                            <option value="{{ $kls->id }}" {{ old('kelas_id') == $kls->id ? 'selected' : '' }}>
                                {{ $kls->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                    @error('kelas_id')
                        <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> {{-- Mengganti invalid-feedback --}}
                    @enderror
                @endif
            </div>

            <div class="mb-4"> {{-- Mengganti form-group --}}
                <label for="santri_id" class="block text-gray-700 text-sm font-bold mb-2">Pilih Santri:</label>
                <select name="santri_id" id="santri_id" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('santri_id') border-red-500 @enderror" required>
                    <option value="">-- Pilih Santri --</option>
                    {{-- Opsi santri akan dimuat via JavaScript --}}
                </select>
                @error('santri_id')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> {{-- Mengganti invalid-feedback --}}
                @enderror
            </div>

            <div class="mb-4"> {{-- Mengganti form-group --}}
                <label for="mata_pelajaran_id" class="block text-gray-700 text-sm font-bold mb-2">Pilih Mata Pelajaran Hafalan:</label>
                <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('mata_pelajaran_id') border-red-500 @enderror" required>
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    @foreach ($mataPelajaranHafalan as $mapel)
                        <option value="{{ $mapel->id }}" {{ old('mata_pelajaran_id') == $mapel->id ? 'selected' : '' }}>
                            {{ $mapel->nama_mapel }}
                        </option>
                    @endforeach
                </select>
                @error('mata_pelajaran_id')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> {{-- Mengganti invalid-feedback --}}
                @enderror
            </div>

            <div class="mb-4"> {{-- Mengganti form-group --}}
                <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Setoran:</label>
                <div class="flex items-center space-x-4"> {{-- Mengganti form-check form-check-inline --}}
                    <div class="flex items-center">
                        <input class="form-radio h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500" type="radio" name="jenis_setoran" id="jenis_setoran_hafalan_baru" value="Hafalan Baru" {{ old('jenis_setoran') == 'Hafalan Baru' ? 'checked' : '' }} required>
                        <label class="ml-2 text-gray-700" for="jenis_setoran_hafalan_baru">Hafalan Baru</label>
                    </div>
                    <div class="flex items-center">
                        <input class="form-radio h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500" type="radio" name="jenis_setoran" id="jenis_setoran_murojaah" value="Murojaah" {{ old('jenis_setoran') == 'Murojaah' ? 'checked' : '' }} required>
                        <label class="ml-2 text-gray-700" for="jenis_setoran_murojaah">Murojaah</label>
                    </div>
                </div>
                @error('jenis_setoran')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> {{-- Mengganti invalid-feedback d-block --}}
                @enderror
            </div>

            <div id="hafalan_baru_fields" style="display: {{ old('jenis_setoran') == 'Hafalan Baru' ? 'block' : 'none' }};" class="space-y-4">
                <div class="mb-4"> {{-- Mengganti form-group --}}
                    <label for="halaman_awal" class="block text-gray-700 text-sm font-bold mb-2">Halaman Awal:</label>
                    <input type="number" name="halaman_awal" id="halaman_awal" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('halaman_awal') border-red-500 @enderror" value="{{ old('halaman_awal') }}" min="1">
                    @error('halaman_awal')
                        <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> {{-- Mengganti invalid-feedback --}}
                    @enderror
                </div>

                <div class="mb-4"> {{-- Mengganti form-group --}}
                    <label for="halaman_akhir" class="block text-gray-700 text-sm font-bold mb-2">Halaman Akhir:</label>
                    <input type="number" name="halaman_akhir" id="halaman_akhir" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('halaman_akhir') border-red-500 @enderror" value="{{ old('halaman_akhir') }}" min="1">
                    @error('halaman_akhir')
                        <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> {{-- Mengganti invalid-feedback --}}
                    @enderror
                </div>
            </div>

            <div class="mb-4"> {{-- Mengganti form-group --}}
                <label for="surat_ayat" class="block text-gray-700 text-sm font-bold mb-2">Surat/Ayat (Opsional):</label>
                <input type="text" name="surat_ayat" id="surat_ayat" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('surat_ayat') border-red-500 @enderror" value="{{ old('surat_ayat') }}">
                @error('surat_ayat')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> {{-- Mengganti invalid-feedback --}}
                @enderror
            </div>

            <div class="mb-4"> {{-- Mengganti form-group --}}
                <label for="nilai" class="block text-gray-700 text-sm font-bold mb-2">Nilai:</label>
                <input type="number" name="nilai" id="nilai" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nilai') border-red-500 @enderror" value="{{ old('nilai') }}" min="0" max="100" required>
                @error('nilai')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> {{-- Mengganti invalid-feedback --}}
                @enderror
            </div>

            <div class="mb-4"> {{-- Mengganti form-group --}}
                <label for="tanggal_setoran" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Setoran:</label>
                <input type="date" name="tanggal_setoran" id="tanggal_setoran" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal_setoran') border-red-500 @enderror" value="{{ old('tanggal_setoran', date('Y-m-d')) }}" required>
                @error('tanggal_setoran')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> {{-- Mengganti invalid-feedback --}}
                @enderror
            </div>

            <div class="mb-6"> {{-- Mengganti form-group --}}
                <label for="keterangan" class="block text-gray-700 text-sm font-bold mb-2">Keterangan (Opsional):</label>
                <textarea name="keterangan" id="keterangan" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('keterangan') border-red-500 @enderror" rows="3">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p> {{-- Mengganti invalid-feedback --}}
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-300 ease-in-out transform hover:scale-105">Simpan Setoran</button> {{-- Mengganti btn btn-primary --}}
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const kelasSelect = document.getElementById('kelas_id');
        const santriSelect = document.getElementById('santri_id');
        const jenisSetoranRadios = document.querySelectorAll('input[name="jenis_setoran"]');
        const hafalanBaruFields = document.getElementById('hafalan_baru_fields');
        const halamanAwalInput = document.getElementById('halaman_awal');
        const halamanAkhirInput = document.getElementById('halaman_akhir');

        // Fungsi untuk memuat santri berdasarkan kelas
        function loadSantri(kelasId) {
            santriSelect.innerHTML = '<option value="">-- Memuat Santri --</option>';
            if (!kelasId) {
                santriSelect.innerHTML = '<option value="">-- Pilih Santri --</option>';
                return;
            }

            fetch(`/ustadz/hafalan/get-santri-by-kelas?kelas_id=${kelasId}`)
                .then(response => response.json())
                .then(data => {
                    santriSelect.innerHTML = '<option value="">-- Pilih Santri --</option>';
                    data.forEach(santri => {
                        const option = document.createElement('option');
                        option.value = santri.id;
                        option.textContent = santri.nama_lengkap;
                        // Pertahankan nilai old() jika ada
                        if ("{{ old('santri_id') }}" == santri.id) {
                            option.selected = true;
                        }
                        santriSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error fetching santri:', error);
                    santriSelect.innerHTML = '<option value="">-- Gagal memuat santri --</option>';
                });
        }

        // Fungsi untuk mengatur visibilitas field Hafalan Baru
        function toggleHafalanBaruFields() {
            let selectedJenisSetoran = document.querySelector('input[name="jenis_setoran"]:checked');
            if (selectedJenisSetoran && selectedJenisSetoran.value === 'Hafalan Baru') {
                hafalanBaruFields.style.display = 'block';
                halamanAwalInput.setAttribute('required', 'required'); // Make required when visible
                halamanAkhirInput.setAttribute('required', 'required'); // Make required when visible
            } else {
                hafalanBaruFields.style.display = 'none';
                halamanAwalInput.removeAttribute('required'); // Remove required when hidden
                halamanAkhirInput.removeAttribute('required'); // Remove required when hidden
                halamanAwalInput.value = ''; // Clear value when hidden
                halamanAkhirInput.value = ''; // Clear value when hidden
            }
        }

        // Muat santri saat halaman dimuat jika ada kelas yang sudah dipilih (misal dari old input atau otomatis)
        // Cek apakah kelas_id adalah input hidden atau select
        const initialKelasIdElement = document.getElementById('kelas_id');
        const initialKelasId = initialKelasIdElement.tagName === 'INPUT' ? initialKelasIdElement.value : initialKelasIdElement.value;
        if (initialKelasId) {
            loadSantri(initialKelasId);
        }

        // Event listener saat pilihan kelas berubah (hanya jika ada dropdown)
        if (kelasSelect.tagName === 'SELECT') {
            kelasSelect.addEventListener('change', function() {
                loadSantri(this.value);
            });
        }

        // Event listener untuk jenis setoran radio buttons
        jenisSetoranRadios.forEach(radio => {
            radio.addEventListener('change', toggleHafalanBaruFields);
        });

        // Panggil saat DOMContentLoaded untuk mengatur tampilan awal berdasarkan old input
        toggleHafalanBaruFields();
    });
</script>
@endsection