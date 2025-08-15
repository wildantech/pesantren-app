@extends('layouts.tailwind')

@section('title', 'Dashboard Wali Santri')

@section('content')
<div class="container mx-auto px-4 py-8">

    {{-- Bagian Selamat Datang --}}
    <div class="mb-6">
        <div class="bg-white shadow-md rounded-lg p-6 flex justify-between items-center">
            <div>
                <h5 class="text-xl font-semibold text-indigo-700 mb-1">Selamat Datang, {{ Auth::user()->name }}!</h5>
                <p class="text-gray-600 mb-0">Pantau informasi perkembangan putra/putri Anda di sini.</p>
                @isset($pesan_error_santri)
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mt-2" role="alert">
                        {{ $pesan_error_santri }}
                    </div>
                @endisset
            </div>
            <i class="fas fa-restroom text-gray-300 text-4xl"></i>
        </div>
    </div>

    {{-- Bagian Kartu Navigasi Cepat --}}
    @php
        $cards = [
            ['title' => 'Informasi Anak', 'desc' => 'Lihat Profil', 'icon' => 'fa-child', 'color' => 'indigo', 'route' => 'wali.info', 'btn' => 'Lihat Info'],
            ['title' => 'Pembayaran', 'desc' => 'Status Pembayaran', 'icon' => 'fa-dollar-sign', 'color' => 'green', 'route' => 'wali.pembayaran.index', 'btn' => 'Cek Pembayaran'],
            ['title' => 'Nilai Anak', 'desc' => 'Perkembangan Akademik', 'icon' => 'fa-chart-line', 'color' => 'blue', 'route' => 'wali.nilai.index', 'btn' => 'Lihat Nilai'],
            ['title' => 'Kehadiran', 'desc' => 'Presensi Anak', 'icon' => 'fa-user-clock', 'color' => 'yellow', 'route' => 'wali.kehadiran.index', 'btn' => 'Lihat Detail'],
            ['title' => 'Perizinan', 'desc' => 'Ajukan Izin', 'icon' => 'fa-file-signature', 'color' => 'red', 'route' => 'wali.perizinan.index', 'btn' => 'Lihat Perizinan'],
            ['title' => 'Pelanggaran Anak', 'desc' => 'Catatan Disipliner', 'icon' => 'fa-exclamation-triangle', 'color' => 'orange', 'route' => 'wali.pelanggaran.index', 'btn' => 'Lihat Pelanggaran'],
        ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($cards as $card)
        <div class="bg-white border-l-4 border-{{ $card['color'] }}-500 shadow-md rounded-lg p-6 flex flex-col justify-between h-full">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <div class="text-sm font-bold text-{{ $card['color'] }}-600 uppercase mb-1">{{ $card['title'] }}</div>
                    <div class="text-lg font-semibold text-gray-800">{{ $card['desc'] }}</div>
                </div>
                <i class="fas {{ $card['icon'] }} text-gray-300 text-3xl"></i>
            </div>
            <div class="text-right">
                <a href="{{ route($card['route']) }}" class="inline-block px-4 py-2 bg-{{ $card['color'] }}-600 text-white text-sm font-semibold rounded-lg hover:bg-{{ $card['color'] }}-700 transition duration-150 ease-in-out">
                    {{ $card['btn'] }}
                </a>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection