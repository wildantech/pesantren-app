@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Detail Izin</h3>
    <p><strong>Santri:</strong> {{ $perizinan->santri->nama_lengkap }}</p>
    <p><strong>Alasan:</strong> {{ $perizinan->alasan }}</p>
    <p><strong>Waktu:</strong> {{ $perizinan->tanggal_awal }} - {{ $perizinan->tanggal_akhir }}</p>
    <p><strong>Status:</strong> {{ $perizinan->status }}</p>

    @if($perizinan->status === 'Menunggu')
    <form method="POST" action="{{ route('ustadz.perizinan.setujui', $perizinan->id) }}">
        @csrf
        <button class="btn btn-success">Setujui</button>
    </form>
    <form method="POST" action="{{ route('ustadz.perizinan.tolak', $perizinan->id) }}" class="mt-2">
        @csrf
        <button class="btn btn-danger">Tolak</button>
    </form>
    @endif
</div>
@endsection
