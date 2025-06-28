@extends('layouts.app')
@section('title', 'Informasi Anak')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Informasi Anak</h1>

    <div class="row">
        @forelse ($santriList as $santri)
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h5 class="card-title">{{ $santri->nama_lengkap }}</h5>
                    <p><strong>NISN:</strong> {{ $santri->nisn }}</p>
                    <p><strong>Kelas:</strong> {{ $santri->kelas->nama_kelas ?? '-' }}</p>
                    <p><strong>Asrama:</strong> {{ $santri->asrama->nama_asrama ?? '-' }}</p>
                    <p><strong>Status Aktif:</strong>
                        <span class="badge bg-{{ $santri->status_aktif === 'Aktif' ? 'success' : 'secondary' }}">
                            {{ $santri->status_aktif }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">Belum ada anak yang terdaftar di akun ini.</div>
        </div>
        @endforelse
    </div>
</div>
@endsection