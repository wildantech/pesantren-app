@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Wali Santri: {{ $wali->nama_lengkap }}</h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Nama Lengkap:</strong> {{ $wali->nama_lengkap }}</p>
            <p><strong>Nomor HP:</strong> {{ $wali->no_hp_wali }}</p>
            <p><strong>Email:</strong> {{ $wali->email_wali ?? '-' }}</p>
            <p><strong>Alamat:</strong> {{ $wali->alamat_wali }}</p>
            <p><strong>Hubungan dengan Santri:</strong> {{ $wali->hubungan_dengan_santri }}</p>
           
           <p><strong>Santri yang Diasuh:</strong><br>
    @forelse ($wali->santri as $santri)
        • {{ $santri->nama_lengkap }} (NISN: {{ $santri->nisn }})<br>
    @empty
        <em>Tidak ada santri terkait</em>
    @endforelse
</p>
        </div>
    </div>

    <a href="{{ route('admin.walis.edit', $wali->id) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('admin.walis.destroy', $wali->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus wali ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="{{ route('admin.walis.index') }}" class="btn btn-secondary">Kembali ke Daftar Wali Santri</a>
</div>
@endsection