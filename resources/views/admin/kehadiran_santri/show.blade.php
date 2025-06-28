@extends('layouts.app')

@section('title', 'Detail Kehadiran Santri')

@section('content')
<div class="container">
    <h1 class="mb-4">Detail Kehadiran</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>Nama Santri:</strong> {{ $kehadiran->santri->user->name ?? '-' }}</p>
            <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($kehadiran->tanggal)->format('d-m-Y') }}</p>
            <p><strong>Status:</strong> {{ $kehadiran->status_kehadiran }}</p>
            <p><strong>Keterangan:</strong> {{ $kehadiran->keterangan ?? '-' }}</p>
        </div>
    </div>

    <a href="{{ route('admin.kehadiran.rekap') }}" class="btn btn-secondary mt-3">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>
@endsection
