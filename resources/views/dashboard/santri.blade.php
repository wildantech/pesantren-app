@extends('layouts.tailwind') {{-- Pastikan Anda menggunakan layout yang sesuai dengan Tailwind --}}

@section('title', 'Dashboard Santri')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-3">Selamat Datang, {{ $santri->nama_lengkap ?? 'Santri' }}!</h1>
        <p class="text-lg text-gray-700">Ini adalah halaman dashboard Anda. Anda dapat melihat informasi penting dan mengakses fitur-fitur.</p>
    </div>

    @if (session('success'))
        <div class="mb-6 px-4 py-3 bg-green-100 border border-green-400 text-green-700 rounded relative">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-6 px-4 py-3 bg-red-100 border border-red-400 text-red-700 rounded relative">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif
    @if (session('info'))
        <div class="mb-6 px-4 py-3 bg-blue-100 border border-blue-400 text-blue-700 rounded relative">
            <strong class="font-bold">Informasi!</strong>
            <span class="block sm:inline">{{ session('info') }}</span>
        </div>
    @endif

    {{-- Bagian Informasi Umum Santri --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center border-l-4 border-indigo-500">
            <i class="fas fa-school text-indigo-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Kelas Anda</h5>
            <p class="text-gray-600 text-lg">{{ $santri->kelas->nama_kelas ?? 'N/A' }}</p>
        </div>
        <div class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center border-l-4 border-yellow-500">
            <i class="fas fa-bed text-yellow-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Asrama Anda</h5>
            <p class="text-gray-600 text-lg">{{ $santri->asrama->nama_asrama ?? 'N/A' }}</p>
        </div>
        <div class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center border-l-4 border-green-500">
            <i class="fas fa-book-open text-green-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Total Progres Hafalan</h5>
            <p class="text-gray-600 text-lg">{{ $progressHafalan ?? '0' }} Poin</p>
        </div>
    </div>

    {{-- Bagian Jadwal Pelajaran Hari Ini --}}
    <div class="mb-8 bg-white shadow-md rounded-lg p-6">
        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Jadwal Pelajaran Hari Ini</h3>
        @if ($jadwalPelajaranHariIni->isEmpty())
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Informasi!</strong>
                <span class="block sm:inline">Tidak ada jadwal pelajaran untuk hari ini.</span>
            </div>
        @else
            <div class="overflow-x-auto rounded-lg shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Jam</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Mata Pelajaran</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Pengajar</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach ($jadwalPelajaranHariIni as $jadwal)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $jadwal->mataPelajaran->nama_mapel ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $jadwal->ustadz->nama_lengkap ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Bagian Jadwal Pengurus Hari Ini --}}
    <div class="mb-8 bg-white shadow-md rounded-lg p-6">
        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Tugas Hari Ini</h3>
        @if ($jadwalPengurusHariIni->isEmpty())
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Informasi!</strong>
                <span class="block sm:inline">Tidak ada jadwal pengurus untuk hari ini.</span>
            </div>
        @else
            @foreach (['takmir', 'kebersihan', 'dapur', 'keamanan'] as $jabatan)
                @if ($jadwalPengurusHariIni->has($jabatan))
                    <div class="mb-6 border-b pb-4 last:border-b-0 last:pb-0">
                        <h4 class="text-xl font-semibold text-gray-700 mb-3 capitalize">{{ $jabatan }}</h4>
                        <div class="overflow-x-auto rounded-lg shadow-sm">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Waktu</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Jenis Jadwal</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Deskripsi</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Lokasi</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Ditugaskan Kepada</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @foreach ($jadwalPengurusHariIni[$jabatan] as $jadwal)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ \Carbon\Carbon::parse($jadwal->waktu)->format('H:i') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $jadwal->jenis_jadwal }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-600">{{ $jadwal->deskripsi ?? '-' }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $jadwal->lokasi ?? '-' }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-600">
                                                @if ($jadwal->santriAnggota->isNotEmpty())
                                                    @foreach ($jadwal->santriAnggota as $santriAnggota)
                                                        {{ $santriAnggota->nama_lengkap }} (Santri)<br>
                                                    @endforeach
                                                @endif
                                                @if ($jadwal->ustadzAnggota->isNotEmpty())
                                                    @foreach ($jadwal->ustadzAnggota as $ustadzAnggota)
                                                        {{ $ustadzAnggota->nama_lengkap }} (Ustadz)<br>
                                                    @endforeach
                                                @endif
                                                @if ($jadwal->santriAnggota->isEmpty() && $jadwal->ustadzAnggota->isEmpty())
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            @endforeach
        @endif
    </div>

    {{-- Menu/Fitur Utama Santri --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        {{-- Link ke Jadwal Pelajaran --}}
        <a href="{{ route('santri.jadwal') }}" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-blue-500 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-calendar-alt text-blue-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Jadwal Pelajaran</h5>
            <p class="text-gray-600 mb-4 flex-grow">Lihat jadwal pelajaran Anda.</p>
            <span class="mt-auto px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg">
                Lihat Jadwal
            </span>
        </a>

        {{-- Link ke Nilai --}}
        <a href="{{ route('santri.nilai') }}" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-purple-500 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-award text-purple-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Nilai Saya</h5>
            <p class="text-gray-600 mb-4 flex-grow">Periksa nilai-nilai mata pelajaran Anda.</p>
            <span class="mt-auto px-4 py-2 bg-purple-600 text-white font-semibold rounded-lg">
                Lihat Nilai
            </span>
        </a>

        {{-- Link ke Kehadiran --}}
        <a href="{{ route('santri.kehadiran') }}" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-green-500 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-user-check text-green-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Kehadiran Saya</h5>
            <p class="text-gray-600 mb-4 flex-grow">Lihat riwayat kehadiran Anda.</p>
            <span class="mt-auto px-4 py-2 bg-green-600 text-white font-semibold rounded-lg">
                Lihat Kehadiran
            </span>
        </a>

        {{-- Link ke Pelanggaran --}}
        <a href="{{ route('santri.pelanggaran') }}" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-red-500 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-exclamation-triangle text-red-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Pelanggaran</h5>
            <p class="text-gray-600 mb-4 flex-grow">Lihat catatan pelanggaran Anda.</p>
            <span class="mt-auto px-4 py-2 bg-red-600 text-white font-semibold rounded-lg">
                Lihat Pelanggaran
            </span>
        </a>

        {{-- Link ke Perizinan --}}
        <a href="{{ route('santri.perizinan') }}" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-orange-500 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-paper-plane text-orange-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Ajukan Izin</h5>
            <p class="text-gray-600 mb-4 flex-grow">Ajukan permohonan izin tidak masuk.</p>
            <span class="mt-auto px-4 py-2 bg-orange-600 text-white font-semibold rounded-lg">
                Ajukan Izin
            </span>
        </a>

        {{-- Link ke Progres Hafalan --}}
        <a href="{{ route('santri.hafalan.progress.index') }}" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-teal-500 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-quran text-teal-500 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Progres Hafalan</h5>
            <p class="text-gray-600 mb-4 flex-grow">Lihat progres hafalan Al-Qur'an Anda.</p>
            <span class="mt-auto px-4 py-2 bg-teal-600 text-white font-semibold rounded-lg">
                Lihat Progres
            </span>
        </a>

        {{-- Link ke Dashboard Pengurus (Hanya Tampil Jika Santri adalah Pengurus Aktif) --}}
        @if ($isPengurusAktif)
        <a href="{{ route('santri.pengurus.jadwal.index') }}" class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center h-full border-l-4 border-purple-600 cursor-pointer hover:bg-gray-50 transition duration-200">
            <i class="fas fa-user-tie text-purple-600 mb-3 text-4xl"></i>
            <h5 class="text-xl font-semibold text-gray-800 mb-2">Dashboard Pengurus</h5>
            <p class="text-gray-600 mb-4 flex-grow">Akses fitur khusus Anda sebagai pengurus pondok.</p>
            <span class="mt-auto px-4 py-2 bg-purple-700 text-white font-semibold rounded-lg">
                Buka Dashboard Pengurus
            </span>
        </a>
        @endif
    </div>
</div>
@endsection
