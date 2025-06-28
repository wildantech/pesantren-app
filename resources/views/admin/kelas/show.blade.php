@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Kelas: {{ $kelas->nama_kelas }}</h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Nama Kelas:</strong> {{ $kelas->nama_kelas }}</p>
           
            <p><strong>Tahun Ajaran:</strong> {{ $kelas->tahun_ajaran }}</p>
            <p><strong>Wali Kelas:</strong> {{ $kelas->ustadz->nama_lengkap ?? 'Belum Ditentukan' }} (NIP: {{ $kelas->ustadz->nip ?? '-' }})</p>
        
            {{-- Opsional: Tampilkan daftar santri di kelas ini --}}
            {{--
            <h3>Daftar Santri di Kelas Ini:</h3>
            @if ($kelas->santri->count() > 0)
                <ul>
                    @foreach ($kelas->santri as $santri)
                        <li>{{ $santri->nama_lengkap }} (NISN: {{ $santri->nisn }})</li>
                    @endforeach
                </ul>
            @else
                <p>Belum ada santri di kelas ini.</p>
            @endif
            --}}
        </div>
    </div>

    <a href="{{ route('admin.kelas.edit', $kelas->id) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('admin.kelas.destroy', $kelas->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">Kembali ke Daftar Kelas</a>
</div>
@endsection