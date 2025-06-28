@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Asrama: {{ $asrama->nama_asrama }}</h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Nama Asrama:</strong> {{ $asrama->nama_asrama }}</p>
            <p><strong>Jenis Asrama:</strong> {{ $asrama->jenis_asrama }}</p>
            <p><strong>Kapasitas:</strong> {{ $asrama->kapasitas }}</p>
            <p><strong>Lokasi:</strong> {{ $asrama->lokasi ?? '-' }}</p>
            {{-- Opsional: Tampilkan daftar santri di asrama ini --}}
            {{--
            <h3>Daftar Santri di Asrama Ini:</h3>
            @if ($asrama->santri->count() > 0)
                <ul>
                    @foreach ($asrama->santri as $santri)
                        <li>{{ $santri->nama_lengkap }} (NISN: {{ $santri->nisn }})</li>
                    @endforeach
                </ul>
            @else
                <p>Belum ada santri di asrama ini.</p>
            @endif
            --}}
        </div>
    </div>

    <a href="{{ route('admin.asrama.edit', $asrama->id) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('admin.asrama.destroy', $asrama->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus asrama ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="{{ route('admin.asrama.index') }}" class="btn btn-secondary">Kembali ke Daftar Asrama</a>
</div>
@endsection