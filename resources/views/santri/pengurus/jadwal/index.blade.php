@extends('layouts.tailwind')

@section('title', 'Dashboard Pengurus')

@section('content')
<div class="container mx-auto px-4 py-8">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Selamat Datang, Pengurus {{ ucfirst($pengurusAktif->jabatan) }} {{ ucfirst($pengurusAktif->divisi) }}!
        </h1>
        <p class="text-gray-600 mt-1">
            Anda saat ini menjabat sebagai <span class="font-semibold">{{ ucfirst($pengurusAktif->jabatan) }}</span>
            di divisi <span class="font-semibold">{{ ucfirst($pengurusAktif->divisi) }}</span>.
        </p>
    </div>

    {{-- Alert Session --}}
    @foreach (['success' => 'green', 'error' => 'red', 'info' => 'blue'] as $key => $color)
        @if (session($key))
            <div class="mb-4 px-4 py-3 bg-{{ $color }}-100 border border-{{ $color }}-400 text-{{ $color }}-700 rounded">
                <strong class="font-bold">
                    {{ ucfirst($key) }}!
                </strong>
                <span class="block sm:inline">{{ session($key) }}</span>
            </div>
        @endif
    @endforeach

    {{-- Tombol Buat Jadwal --}}
  @php
    $label = 'Buat Jadwal';
    $routeName = 'santri.pengurus.jadwal.create';

    if ($pengurusAktif->jabatan === 'bendahara') {
        $label = 'Catat Pembayaran';
        $routeName = 'bendahara.pembayaran.index'; // Ganti dengan route bendahara yang valid
    } elseif ($pengurusAktif->jabatan === 'sekretaris') {
        $label = 'Kesekretariatan';
        $routeName = 'santri.pengurus.jadwal.create'; // atau route khusus sekretaris jika ada
    }
@endphp

<div class="mb-8">
    <a href="{{ route($routeName) }}"
       class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition">
        {{ $label }}
    </a>
</div>

    {{-- Jadwal yang dibuat --}}
    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Jadwal yang Anda Buat</h2>

        @if ($mySchedules->isEmpty())
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded text-center">
                Anda belum membuat jadwal apapun.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full table-auto text-sm text-left border border-collapse border-gray-300">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-2 border">Hari</th>
                            <th class="px-4 py-2 border">Waktu</th>
                            <th class="px-4 py-2 border">Jenis Jadwal</th>
                            <th class="px-4 py-2 border">Petugas</th>
                            <th class="px-4 py-2 border">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-800">
                        @foreach ($mySchedules as $schedule)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 border">{{ $schedule->hari ?? '-' }}</td>
                                <td class="px-4 py-2 border">{{ \Carbon\Carbon::parse($schedule->waktu)->format('H:i') }}</td>
                                <td class="px-4 py-2 border">{{ $schedule->jenis_jadwal }}</td>
                                <td class="px-4 py-2 border">
                                    @php
                                        $petugasNames = [];
                                        foreach ($schedule->santriAnggota as $santri) {
                                            $petugasNames[] = $santri->nama_lengkap;
                                        }
                                        foreach ($schedule->ustadzAnggota as $ustadz) {
                                            $petugasNames[] = $ustadz->nama_lengkap;
                                        }
                                    @endphp
                                    {{ empty($petugasNames) ? '-' : implode(', ', $petugasNames) }}
                                </td>
                                <td class="px-4 py-2 border">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('santri.pengurus.jadwal.edit', $schedule->id) }}"
                                           class="px-3 py-1 bg-yellow-500 text-white rounded text-xs hover:bg-yellow-600 transition">Edit</a>
                                        <form action="{{ route('santri.pengurus.jadwal.destroy', $schedule->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $mySchedules->links() }}
            </div>
        @endif
    </div>
</div>
@endsection