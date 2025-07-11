@extends('layouts.tailwind') {{-- Pastikan Anda menggunakan layout yang sesuai dengan Tailwind --}}

@section('title', 'Input Nilai: ' . $mapel->nama_mapel)

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Input Nilai untuk Mata Pelajaran: {{ $mapel->nama_mapel }}</h1>
    <p class="mb-4 text-gray-600">
        Tahun Ajaran: <strong class="font-semibold">{{ $currentTahunAjaran }}</strong>, Semester: <strong class="font-semibold">{{ $currentSemester }}</strong>
    </p>

    <div class="bg-white shadow-md rounded-lg mb-6">
        <div class="bg-gray-200 py-3 px-4 rounded-t-lg flex justify-between items-center">
            <h6 class="font-bold text-indigo-700">Daftar Santri & Form Penilaian</h6>
            <a href="{{ route('ustadz.nilai.index') }}" class="px-4 py-2 bg-gray-400 text-white text-sm font-semibold rounded-lg hover:bg-gray-500 transition duration-150 ease-in-out">Kembali ke Daftar Mapel</a>
        </div>
        <div class="p-4">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Sukses!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Terjadi kesalahan!</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ustadz.nilai.store') }}" method="POST">
                @csrf
                <input type="hidden" name="mata_pelajaran_id" value="{{ $mapel->id }}">
                <input type="hidden" name="current_tahun_ajaran" value="{{ $currentTahunAjaran }}">
                <input type="hidden" name="current_semester" value="{{ $currentSemester }}">

                <p class="text-gray-600 mb-4">Isi nilai Hafalan, Pembacaan, Pemahaman, serta catatan Ustadz. Anda tidak harus mengisi semua kolom untuk menyimpan.</p>

                @if ($santri->isEmpty())
                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
                        <strong class="font-bold">Informasi!</strong>
                        <span class="block sm:inline">Tidak ada santri yang ditemukan untuk mata pelajaran ini di kelas Anda.</span>
                    </div>
                @else
                    <div class="overflow-x-auto rounded-lg shadow-sm">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">#</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Nama Santri</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Kelas</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Hafalan</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Pembacaan</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Pemahaman</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Catatan Ustadz</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @foreach ($santri as $s)
                                    @php
                                        // Inisialisasi $currentNilai menjadi null di setiap iterasi
                                        $currentNilai = null;
                                        // Ambil data nilai yang sudah ada untuk santri ini
                                        // Pastikan $existingNilai adalah Collection yang di-key oleh santri_id
                                        if (isset($existingNilai)) {
                                            $currentNilai = $existingNilai->get($s->id);
                                        }
                                    @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $s->nama_lengkap }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $s->kelas->nama_kelas ?? 'N/A' }}</td>
                                        {{-- Input Nilai Hafalan --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <input type="number"
                                                class="shadow appearance-none border rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nilai_santri.' . $s->id . '.nilai_hafalan') border-red-500 @enderror"
                                                name="nilai_santri[{{ $s->id }}][nilai_hafalan]"
                                                value="{{ old('nilai_santri.' . $s->id . '.nilai_hafalan', $currentNilai ? $currentNilai->nilai_hafalan : '') }}"
                                                placeholder="Hafalan"
                                                min="0" max="100">
                                            @error('nilai_santri.' . $s->id . '.nilai_hafalan')
                                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                            @enderror
                                        </td>
                                        {{-- Input Nilai Pembacaan --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <input type="number"
                                                class="shadow appearance-none border rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nilai_santri.' . $s->id . '.nilai_pembacaan') border-red-500 @enderror"
                                                name="nilai_santri[{{ $s->id }}][nilai_pembacaan]"
                                                value="{{ old('nilai_santri.' . $s->id . '.nilai_pembacaan', $currentNilai ? $currentNilai->nilai_pembacaan : '') }}"
                                                placeholder="Pembacaan"
                                                min="0" max="100">
                                            @error('nilai_santri.' . $s->id . '.nilai_pembacaan')
                                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                            @enderror
                                        </td>
                                        {{-- Input Nilai Pemahaman --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <input type="number"
                                                class="shadow appearance-none border rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nilai_santri.' . $s->id . '.nilai_pemahaman') border-red-500 @enderror"
                                                name="nilai_santri[{{ $s->id }}][nilai_pemahaman]"
                                                value="{{ old('nilai_santri.' . $s->id . '.nilai_pemahaman', $currentNilai ? $currentNilai->nilai_pemahaman : '') }}"
                                                placeholder="Pemahaman"
                                                min="0" max="100">
                                            @error('nilai_santri.' . $s->id . '.nilai_pemahaman')
                                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                            @enderror
                                        </td>
                                        {{-- Input Catatan Ustadz --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <textarea class="shadow appearance-none border rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nilai_santri.' . $s->id . '.catatan_ustadz') border-red-500 @enderror"
                                                        name="nilai_santri[{{ $s->id }}][catatan_ustadz]"
                                                        placeholder="Catatan untuk Santri">{{ old('nilai_santri.' . $s->id . '.catatan_ustadz', $currentNilai ? $currentNilai->catatan_ustadz : '') }}</textarea>
                                            @error('nilai_santri.' . $s->id . '.catatan_ustadz')
                                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                            @enderror
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex justify-end mt-6">
                        <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300 ease-in-out transform hover:scale-105">
                            <i class="fas fa-save mr-2"></i> Simpan Nilai
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection
