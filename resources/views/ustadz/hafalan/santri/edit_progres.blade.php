<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Hafalan Kitab {{ $santri->nama_lengkap }}</title>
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
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Input Hafalan Kitab untuk {{ $santri->nama_lengkap }}</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Terjadi Kesalahan!</strong>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('ustadz.hafalan_santri.store_update_progress', $santri->id) }}" method="POST" class="space-y-6">
            @csrf
            @forelse ($kitabHafalan as $kitab) {{-- Menggunakan $kitabHafalan dari MataPelajaran --}}
                <div class="bg-gray-50 p-4 rounded-lg shadow-sm">
                    <h2 class="text-xl font-semibold text-gray-800 mb-3">{{ $kitab->nama_mapel }}</h2>
                    <p class="text-gray-600 mb-2">Target: {{ $kitab->total_target_units }} {{ $kitab->unit_type ?? 'Bait' }}</p>

                    <input type="hidden" name="progress[{{ $loop->index }}][jenis_hafalan_master_id]" value="{{ $kitab->id }}">

                    <div class="mb-3">
                        <label for="progress_point_{{ $kitab->id }}" class="block text-sm font-medium text-gray-700">Jumlah {{ $kitab->unit_type ?? 'Bait' }} Hafalan Saat Ini:</label>
                        <input type="number"
                               name="progress[{{ $loop->index }}][progress_point]"
                               id="progress_point_{{ $kitab->id }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2"
                               value="{{ old('progress.' . $loop->index . '.progress_point', $santriHafalan[$kitab->id]->progress_point ?? 0) }}"
                               step="1" min="0" max="{{ $kitab->total_target_units }}"
                               required>
                        @error('progress.' . $loop->index . '.progress_point') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="tanggal_setoran_{{ $kitab->id }}" class="block text-sm font-medium text-gray-700">Tanggal Setor:</label>
                        <input type="date"
                               name="progress[{{ $loop->index }}][tanggal_setoran]"
                               id="tanggal_setoran_{{ $kitab->id }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2"
                               value="{{ old('progress.' . $loop->index . '.tanggal_setoran', ($santriHafalan[$kitab->id]->tanggal_setoran ?? null) ? \Carbon\Carbon::parse($santriHafalan[$kitab->id]->tanggal_setoran)->format('Y-m-d') : \Carbon\Carbon::now()->format('Y-m-d')) }}"
                               required>
                        @error('progress.' . $loop->index . '.tanggal_setoran') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            @empty
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">Belum ada jenis kitab hafalan yang ditentukan oleh Admin.</span>
                </div>
            @endforelse

            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ route('ustadz.hafalan_santri.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Simpan Progress
                </button>
            </div>
        </form>
    </div>
</body>
</html>
