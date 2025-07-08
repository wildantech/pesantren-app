<!-- Pastikan sampeyan nggunakake @error directive kanggo saben input -->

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
<div class="form-group">
    <label for="kelas_id">Kelas</label>
    <select name="kelas_id" id="kelas_id" class="form-control @error('kelas_id') is-invalid @enderror">
        <option value="">Pilih Kelas</option>
        @foreach($kelas as $k)
            <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
        @endforeach
    </select>
    @error('kelas_id')
        <div class="invalid-feedback text-danger">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="santri_id">Santri</label>
    <select name="santri_id" id="santri_id" class="form-control @error('santri_id') is-invalid @enderror">
        <option value="">Pilih Santri</option>
        <!-- Options will be loaded via AJAX -->
    </select>
    @error('santri_id')
        <div class="invalid-feedback text-danger">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="mata_pelajaran_id">Mata Pelajaran</label>
    <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="form-control @error('mata_pelajaran_id') is-invalid @enderror">
        <option value="">Pilih Mata Pelajaran</option>
        @foreach($mataPelajaran as $mp)
            <option value="{{ $mp->id }}" {{ old('mata_pelajaran_id') == $mp->id ? 'selected' : '' }}>{{ $mp->nama_pelajaran }}</option>
        @endforeach
    </select>
    @error('mata_pelajaran_id')
        <div class="invalid-feedback text-danger">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="tanggal_setoran">Tanggal Setoran</label>
    <input type="date" name="tanggal_setoran" id="tanggal_setoran" class="form-control @error('tanggal_setoran') is-invalid @enderror" value="{{ old('tanggal_setoran', date('Y-m-d')) }}">
    @error('tanggal_setoran')
        <div class="invalid-feedback text-danger">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="jenis_setoran">Jenis Setoran</label>
    <select name="jenis_setoran" id="jenis_setoran" class="form-control @error('jenis_setoran') is-invalid @enderror">
        <option value="">Pilih Jenis Setoran</option>
        <option value="Hafalan Baru" {{ old('jenis_setoran') == 'Hafalan Baru' ? 'selected' : '' }}>Hafalan Baru</option>
        <option value="Murojaah" {{ old('jenis_setoran') == 'Murojaah' ? 'selected' : '' }}>Murojaah</option>
    </select>
    @error('jenis_setoran')
        <div class="invalid-feedback text-danger">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="halaman_awal">Halaman Awal</label>
    <input type="number" name="halaman_awal" id="halaman_awal" class="form-control @error('halaman_awal') is-invalid @enderror" value="{{ old('halaman_awal') }}">
    @error('halaman_awal')
        <div class="invalid-feedback text-danger">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="halaman_akhir">Halaman Akhir</label>
    <input type="number" name="halaman_akhir" id="halaman_akhir" class="form-control @error('halaman_akhir') is-invalid @enderror" value="{{ old('halaman_akhir') }}">
    @error('halaman_akhir')
        <div class="invalid-feedback text-danger">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="surat_ayat">Surat/Ayat</label>
    <input type="text" name="surat_ayat" id="surat_ayat" class="form-control @error('surat_ayat') is-invalid @enderror" value="{{ old('surat_ayat') }}">
    @error('surat_ayat')
        <div class="invalid-feedback text-danger">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="nilai">Nilai</label>
    <input type="number" name="nilai" id="nilai" class="form-control @error('nilai') is-invalid @enderror" value="{{ old('nilai') }}">
    @error('nilai')
        <div class="invalid-feedback text-danger">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="form-group">
    <label for="keterangan">Keterangan</label>
    <textarea name="keterangan" id="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3">{{ old('keterangan') }}</textarea>
    @error('keterangan')
        <div class="invalid-feedback text-danger">
            {{ $message }}
        </div>
    @enderror
</div>
