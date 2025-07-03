@extends('layouts.app')

@section('title', 'Informasi Data Anak')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Informasi Data Anak Saya</h1>

    {{-- Tampilkan alert jika ada error --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Loop semua santri --}}
    {{-- Mengasumsikan controller mengirimkan variabel $santri yang merupakan koleksi --}}
    @if(isset($santri) && $santri->count() > 0)
        @foreach($santri as $s) {{-- Menggunakan $s untuk iterasi agar tidak konflik dengan nama koleksi $santri --}}
        <div class="card shadow mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    Profil Santri: {{ $s->nama_lengkap }}
                </h6>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-4 text-center mb-3">
                        <img src="{{ $s->foto_profil ? asset($s->foto_profil) : 'https://placehold.co/150x150/cccccc/333333?text=No+Photo' }}"
                            class="rounded-circle shadow-sm img-fluid" alt="Foto Profil"
                            style="width: 150px; height: 150px; object-fit: cover;">
                        <h5 class="mt-3 font-weight-bold text-dark">{{ $s->nama_lengkap }}</h5>
                        <p class="text-muted mb-0">{{ $s->nisn }}</p>
                    </div>
                    <div class="col-md-8">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Nama Panggilan:</strong> {{ $s->nama_panggilan ?? '-' }}</li>
                            <li class="list-group-item"><strong>Tempat, Tanggal Lahir:</strong>
                                {{ $s->tempat_lahir ?? '-' }},
                                {{ $s->tanggal_lahir ? \Carbon\Carbon::parse($s->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                            </li>
                            <li class="list-group-item"><strong>Jenis Kelamin:</strong> {{ $s->jenis_kelamin ?? '-' }}</li>
                            <li class="list-group-item"><strong>Agama:</strong> {{ $s->agama ?? '-' }}</li>
                            <li class="list-group-item"><strong>Alamat:</strong> {{ $s->alamat ?? '-' }}</li>
                            <li class="list-group-item"><strong>No. HP Santri:</strong> {{ $s->no_hp_santri ?? '-' }}</li>
                            <li class="list-group-item"><strong>Angkatan Masuk:</strong> {{ $s->angkatan_masuk ?? '-' }}</li>
                            <li class="list-group-item"><strong>Status Aktif:</strong> {{ $s->status_aktif ?? '-' }}</li>
                            {{-- Menggunakan optional chaining untuk relasi --}}
                            <li class="list-group-item"><strong>Kelas:</strong> {{ $s->kelas?->nama_kelas ?? '-' }}</li>
                            <li class="list-group-item"><strong>Asrama:</strong> {{ $s->asrama?->nama_asrama ?? '-' }}</li>
                            <li class="list-group-item"><strong>Email Login:</strong> {{ $s->user?->email ?? '-' }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    @else
        <div class="alert alert-warning text-center">
            Data anak santri tidak ditemukan untuk akun Anda.
        </div>
    @endif

    {{-- Tombol kembali --}}
    <a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
    </a>
</div>

{{-- CSS untuk memastikan teks terlihat --}}
<style>
    .list-group-item {
        color: #000 !important; /* Memaksa warna teks menjadi hitam */
    }
    .list-group-item strong {
        color: #000 !important; /* Memaksa warna teks untuk strong tag juga menjadi hitam */
    }
</style>
@endsection
