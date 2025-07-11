{{-- Pastikan Anda menggunakan @error directive untuk setiap input --}}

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

<div class="mb-4"> {{-- Replaced form-group with mb-4 for spacing --}}
    <label for="kelas_id" class="block text-gray-700 text-sm font-bold mb-2">Kelas</label> {{-- Tailwind label styling --}}
    <select name="kelas_id" id="kelas_id" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kelas_id') border-red-500 @enderror"> {{-- Tailwind form-control styling --}}
        <option value="">Pilih Kelas</option>
        @foreach($kelas as $k)
            <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
        @endforeach
    </select>
    @error('kelas_id')
        <p class="text-red-500 text-xs italic mt-2"> {{-- Tailwind invalid-feedback styling --}}
            {{ $message }}
        </p>
    @enderror
</div>

<div class="mb-4"> {{-- Replaced form-group with mb-4 for spacing --}}
    <label for="santri_id" class="block text-gray-700 text-sm font-bold mb-2">Santri</label> {{-- Tailwind label styling --}}
    <select name="santri_id" id="santri_id" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('santri_id') border-red-500 @enderror"> {{-- Tailwind form-control styling --}}
        <option value="">Pilih Santri</option>
        <!-- Options will be loaded via AJAX -->
    </select>
    @error('santri_id')
        <p class="text-red-500 text-xs italic mt-2"> {{-- Tailwind invalid-feedback styling --}}
            {{ $message }}
        </p>
    @enderror
</div>

<div class="mb-4"> {{-- Replaced form-group with mb-4 for spacing --}}
    <label for="mata_pelajaran_id" class="block text-gray-700 text-sm font-bold mb-2">Mata Pelajaran</label> {{-- Tailwind label styling --}}
    <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('mata_pelajaran_id') border-red-500 @enderror"> {{-- Tailwind form-control styling --}}
        <option value="">Pilih Mata Pelajaran</option>
        @foreach($mataPelajaran as $mp)
            <option value="{{ $mp->id }}" {{ old('mata_pelajaran_id') == $mp->id ? 'selected' : '' }}>{{ $mp->nama_pelajaran }}</option>
        @endforeach
    </select>
    @error('mata_pelajaran_id')
        <p class="text-red-500 text-xs italic mt-2"> {{-- Tailwind invalid-feedback styling --}}
            {{ $message }}
        </p>
    @enderror
</div>

<div class="mb-4"> {{-- Replaced form-group with mb-4 for spacing --}}
    <label for="tanggal_setoran" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Setoran</label> {{-- Tailwind label styling --}}
    <input type="date" name="tanggal_setoran" id="tanggal_setoran" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal_setoran') border-red-500 @enderror" value="{{ old('tanggal_setoran', date('Y-m-d')) }}"> {{-- Tailwind form-control styling --}}
    @error('tanggal_setoran')
        <p class="text-red-500 text-xs italic mt-2"> {{-- Tailwind invalid-feedback styling --}}
            {{ $message }}
        </p>
    @enderror
</div>

<div class="mb-4"> {{-- Replaced form-group with mb-4 for spacing --}}
    <label for="jenis_setoran" class="block text-gray-700 text-sm font-bold mb-2">Jenis Setoran</label> {{-- Tailwind label styling --}}
    <select name="jenis_setoran" id="jenis_setoran" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jenis_setoran') border-red-500 @enderror"> {{-- Tailwind form-control styling --}}
        <option value="">Pilih Jenis Setoran</option>
        <option value="Hafalan Baru" {{ old('jenis_setoran') == 'Hafalan Baru' ? 'selected' : '' }}>Hafalan Baru</option>
        <option value="Murojaah" {{ old('jenis_setoran') == 'Murojaah' ? 'selected' : '' }}>Murojaah</option>
    </select>
    @error('jenis_setoran')
        <p class="text-red-500 text-xs italic mt-2"> {{-- Tailwind invalid-feedback styling --}}
            {{ $message }}
        </p>
    @enderror
</div>

<div class="mb-4"> {{-- Replaced form-group with mb-4 for spacing --}}
    <label for="halaman_awal" class="block text-gray-700 text-sm font-bold mb-2">Halaman Awal</label> {{-- Tailwind label styling --}}
    <input type="number" name="halaman_awal" id="halaman_awal" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('halaman_awal') border-red-500 @enderror" value="{{ old('halaman_awal') }}"> {{-- Tailwind form-control styling --}}
    @error('halaman_awal')
        <p class="text-red-500 text-xs italic mt-2"> {{-- Tailwind invalid-feedback styling --}}
            {{ $message }}
        </p>
    @enderror
</div>

<div class="mb-4"> {{-- Replaced form-group with mb-4 for spacing --}}
    <label for="halaman_akhir" class="block text-gray-700 text-sm font-bold mb-2">Halaman Akhir</label> {{-- Tailwind label styling --}}
    <input type="number" name="halaman_akhir" id="halaman_akhir" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('halaman_akhir') border-red-500 @enderror" value="{{ old('halaman_akhir') }}"> {{-- Tailwind form-control styling --}}
    @error('halaman_akhir')
        <p class="text-red-500 text-xs italic mt-2"> {{-- Tailwind invalid-feedback styling --}}
            {{ $message }}
        </p>
    @enderror
</div>

<div class="mb-4"> {{-- Replaced form-group with mb-4 for spacing --}}
    <label for="surat_ayat" class="block text-gray-700 text-sm font-bold mb-2">Surat/Ayat</label> {{-- Tailwind label styling --}}
    <input type="text" name="surat_ayat" id="surat_ayat" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('surat_ayat') border-red-500 @enderror" value="{{ old('surat_ayat') }}"> {{-- Tailwind form-control styling --}}
    @error('surat_ayat')
        <p class="text-red-500 text-xs italic mt-2"> {{-- Tailwind invalid-feedback styling --}}
            {{ $message }}
        </p>
    @enderror
</div>

<div class="mb-4"> {{-- Replaced form-group with mb-4 for spacing --}}
    <label for="nilai" class="block text-gray-700 text-sm font-bold mb-2">Nilai</label> {{-- Tailwind label styling --}}
    <input type="number" name="nilai" id="nilai" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nilai') border-red-500 @enderror" value="{{ old('nilai') }}"> {{-- Tailwind form-control styling --}}
    @error('nilai')
        <p class="text-red-500 text-xs italic mt-2"> {{-- Tailwind invalid-feedback styling --}}
            {{ $message }}
        </p>
    @enderror
</div>

<div class="mb-4"> {{-- Replaced form-group with mb-4 for spacing --}}
    <label for="keterangan" class="block text-gray-700 text-sm font-bold mb-2">Keterangan</label> {{-- Tailwind label styling --}}
    <textarea name="keterangan" id="keterangan" class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('keterangan') border-red-500 @enderror" rows="3">{{ old('keterangan') }}</textarea> {{-- Tailwind form-control styling --}}
    @error('keterangan')
        <p class="text-red-500 text-xs italic mt-2"> {{-- Tailwind invalid-feedback styling --}}
            {{ $message }}
        </p>
    @enderror
</div>