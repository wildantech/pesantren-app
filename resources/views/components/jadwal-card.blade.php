@php
    $warnaList = ['primary', 'success', 'info', 'warning', 'danger', 'secondary', 'dark'];
    $index = crc32(strtolower($jadwal->mataPelajaran->nama_mapel)) % count($warnaList);
    $warna = $warnaList[$index];
@endphp

<div class="card border-left-{{ $warna }} shadow-sm h-100 mb-3">
    <div class="card-body d-flex align-items-start">
        <div class="mr-3 pt-1">
            <input type="checkbox" name="jadwal_ids[]" value="{{ $jadwal->id }}" id="jadwal_{{ $jadwal->id }}">
        </div>
        <div>
            <h6 class="mb-1 font-weight-bold text-{{ $warna }}">
                {{ $jadwal->mataPelajaran->nama_mapel }}
            </h6>
            <p class="mb-0">
                <span class="badge badge-pill badge-{{ $warna }}">Jam ke-{{ $jadwal->jam_ke }}</span><br>
                <small class="text-muted">Pengampu: {{ $jadwal->ustadz->nama_lengkap ?? '-' }}</small>
            </p>
        </div>
    </div>
</div>