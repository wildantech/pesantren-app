    @extends('layouts.tailwind')

    @section('title', 'Daftar Rapor Santri')

    @section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Rapor Santri Kelas Anda</h1>
        <p class="text-gray-600 mb-4">Tahun Ajaran: <strong class="font-semibold">{{ $currentTahunAjaran ?? 'N/A' }}</strong>, Semester: <strong class="font-semibold">{{ $currentSemester ?? 'N/A' }}</strong></p>

        @if (empty($raporData))
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
                <strong class="font-bold">Informasi!</strong>
                <span class="block sm:inline">Tidak ada data rapor santri untuk ditampilkan. Pastikan santri memiliki nilai di tahun ajaran dan semester ini.</span>
            </div>
        @else
            <div class="overflow-x-auto rounded-lg shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Nama Santri</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Rata-rata Nilai</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach ($raporData as $data)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $data['santri']->nama_lengkap ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $data['rata_rata_santri_total'] ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    {{-- Anda bisa membuat rute terpisah untuk menampilkan detail rapor atau mencetak PDF --}}
                                    <a href="{{ route('ustadz.rapor.show', $data['santri']->id) }}" class="px-3 py-1 bg-purple-600 text-white text-xs font-semibold rounded-md hover:bg-purple-700 transition">
                                        Cetak Rapor Detail
                                    </a>
                                    {{-- Contoh link detail rapor: route('ustadz.rapor.show', $data['santri']->id) --}}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="flex justify-center md:justify-start mt-6">
            <a href="{{ route('ustadz.dashboard') }}" class="px-5 py-2 bg-gray-400 text-white font-semibold rounded-lg hover:bg-gray-500 transition duration-300 ease-in-out transform hover:scale-105">Kembali ke Dashboard</a>
        </div>
    </div>
    @endsection
    