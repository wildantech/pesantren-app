{{-- resources/views/ustadz/hafalan/input.blade.php --}}

@extends('layouts.app') {{-- Sesuaikan dengan layout Ustadz Anda --}}

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Input Setoran Hafalan Santri</h1>
    </div>

    
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Setoran Hafalan</h6>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('ustadz.hafalan.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="kelas_id">Pilih Kelas:</label>
                    @if ($selectedKelasId)
                        {{-- Jika ustadz adalah wali kelas, tampilkan kelas yang diampu saja --}}
                        <input type="text" class="form-control" value="{{ $kelas->first()->nama_kelas }}" disabled>
                        <input type="hidden" name="kelas_id" id="kelas_id" value="{{ $selectedKelasId }}">
                        {{-- <input type="hidden" name="kelas_id_hidden" value="{{ $selectedKelasId }}"> --}} {{-- Baris ini tidak diperlukan --}}
                    @else
                        {{-- Jika bukan wali kelas, tampilkan dropdown semua kelas --}}
                        <select name="kelas_id" id="kelas_id" class="form-control @error('kelas_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($kelas as $kls)
                                <option value="{{ $kls->id }}" {{ old('kelas_id') == $kls->id ? 'selected' : '' }}>
                                    {{ $kls->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @endif
                </div>

                <div class="form-group">
                    <label for="santri_id">Pilih Santri:</label>
                    <select name="santri_id" id="santri_id" class="form-control @error('santri_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Santri --</option>
                        {{-- Opsi santri akan dimuat via JavaScript --}}
                    </select>
                    @error('santri_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="mata_pelajaran_id">Pilih Mata Pelajaran Hafalan:</label>
                    <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="form-control @error('mata_pelajaran_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach ($mataPelajaranHafalan as $mapel)
                            <option value="{{ $mapel->id }}" {{ old('mata_pelajaran_id') == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                    @error('mata_pelajaran_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Jenis Setoran:</label><br>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_setoran" id="jenis_setoran_hafalan_baru" value="Hafalan Baru" {{ old('jenis_setoran') == 'Hafalan Baru' ? 'checked' : '' }} required>
                        <label class="form-check-label" for="jenis_setoran_hafalan_baru">Hafalan Baru</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_setoran" id="jenis_setoran_murojaah" value="Murojaah" {{ old('jenis_setoran') == 'Murojaah' ? 'checked' : '' }} required>
                        <label class="form-check-label" for="jenis_setoran_murojaah">Murojaah</label>
                    </div>
                    @error('jenis_setoran')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div id="hafalan_baru_fields" style="display: {{ old('jenis_setoran') == 'Hafalan Baru' ? 'block' : 'none' }};">
                    <div class="form-group">
                        <label for="halaman_awal">Halaman Awal:</label>
                        <input type="number" name="halaman_awal" id="halaman_awal" class="form-control @error('halaman_awal') is-invalid @enderror" value="{{ old('halaman_awal') }}" min="1">
                        @error('halaman_awal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="halaman_akhir">Halaman Akhir:</label>
                        <input type="number" name="halaman_akhir" id="halaman_akhir" class="form-control @error('halaman_akhir') is-invalid @enderror" value="{{ old('halaman_akhir') }}" min="1">
                        @error('halaman_akhir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="surat_ayat">Surat/Ayat (Opsional):</label>
                    <input type="text" name="surat_ayat" id="surat_ayat" class="form-control @error('surat_ayat') is-invalid @enderror" value="{{ old('surat_ayat') }}">
                    @error('surat_ayat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nilai">Nilai:</label>
                    <input type="number" name="nilai" id="nilai" class="form-control @error('nilai') is-invalid @enderror" value="{{ old('nilai') }}" min="0" max="100" required>
                    @error('nilai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tanggal_setoran">Tanggal Setoran:</label>
                    <input type="date" name="tanggal_setoran" id="tanggal_setoran" class="form-control @error('tanggal_setoran') is-invalid @enderror" value="{{ old('tanggal_setoran', date('Y-m-d')) }}" required>
                    @error('tanggal_setoran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="keterangan">Keterangan (Opsional):</label>
                    <textarea name="keterangan" id="keterangan" class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan Setoran</button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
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
@endpush
@endsection
