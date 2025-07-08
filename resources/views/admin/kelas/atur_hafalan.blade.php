<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfigurasi Kitab Hafalan untuk Kelas: {{ $kelas->nama_kelas }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f6; }
        .container { max-width: 100%; padding: 1rem; }
        @media (min-width: 768px) { .container { max-width: 80%; margin: 0 auto; padding: 2rem; } }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="container bg-white p-6 rounded-lg shadow-xl w-full">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Konfigurasi Kitab Hafalan untuk Kelas: {{ $kelas->nama_kelas }}</h1>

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

        <form action="{{ route('admin.kelas.simpan_hafalan', $kelas->id) }}" method="POST">
            @csrf

            <div class="bg-white shadow-md rounded-lg p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">Pilih dan Atur Properti Kitab Hafalan</h2>
                <p class="text-gray-600 mb-4">Centang kitab yang diajarkan di kelas ini. Isi "Total Bait" untuk menandainya sebagai kitab hafalan.</p>

                @if ($allMataPelajaran->isEmpty())
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">Tidak ada mata pelajaran/kitab yang tersedia di sistem. Silakan tambahkan terlebih dahulu.</span>
                    </div>
                @else
                    <div class="overflow-x-auto rounded-lg shadow-md">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">
                                        Pilih untuk Kelas Ini
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                        Nama Kitab / Mata Pelajaran
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                        Total Bait (Kosongkan jika bukan hafalan)
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                        Tipe Unit
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">
                                        Status Kitab Hafalan Global
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($allMataPelajaran as $mapel)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <input
                                                type="checkbox"
                                                name="selected_mata_pelajaran_ids[]"
                                                value="{{ $mapel->id }}"
                                                {{ in_array($mapel->id, $kelasMataPelajaranIds) ? 'checked' : '' }}
                                                class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
                                            >
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $mapel->nama_mapel }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <input
                                                type="number"
                                                name="mata_pelajaran_data[{{ $mapel->id }}][total_halaman_ayat_bait]"
                                                value="{{ old('mata_pelajaran_data.' . $mapel->id . '.total_halaman_ayat_bait', $mapel->total_target_units) }}"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 p-2"
                                                placeholder="Cth: 300"
                                                min="0"
                                            >
                                            {{-- Input hidden untuk mengirim ID mata pelajaran --}}
                                            <input type="hidden" name="mata_pelajaran_data[{{ $mapel->id }}][id]" value="{{ $mapel->id }}">
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <select name="mata_pelajaran_data[{{ $mapel->id }}][unit_type]"
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 p-2">
                                                <option value="">Pilih Unit</option>
                                                <option value="Bait" {{ old('mata_pelajaran_data.' . $mapel->id . '.unit_type', $mapel->unit_type) == 'Bait' ? 'selected' : '' }}>Bait</option>
                                                <option value="Halaman" {{ old('mata_pelajaran_data.' . $mapel->id . '.unit_type', $mapel->unit_type) == 'Halaman' ? 'selected' : '' }}>Halaman</option>
                                                <option value="Ayat" {{ old('mata_pelajaran_data.' . $mapel->id . '.unit_type', $mapel->unit_type) == 'Ayat' ? 'selected' : '' }}>Ayat</option>
                                                <option value="Surah" {{ old('mata_pelajaran_data.' . $mapel->id . '.unit_type', $mapel->unit_type) == 'Surah' ? 'selected' : '' }}>Surah</option>
                                                <!-- Tambahkan unit lain jika diperlukan -->
                                            </select>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $mapel->is_hafalan_book ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $mapel->is_hafalan_book ? 'Kitab Hafalan' : 'Bukan Kitab Hafalan' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.kelas.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Kembali
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Simpan Konfigurasi
                </button>
            </div>
        </form>
    </div>
</body>
</html>
