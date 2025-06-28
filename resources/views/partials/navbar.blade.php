{{-- filepath: resources/views/partials/navbar.blade.php --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">Pesantren App</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.santri.index') }}">Santri</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.ustadz.index') }}">Ustadz</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.walis.index') }}">Wali Santri</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.kelas.index') }}">Kelas</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.mapel.index') }}">Mata Pelajaran</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.jadwal-pelajaran.index') }}">Jadwal Pelajaran</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.asrama.index') }}">Asrama</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.pembayaran.index') }}">Pembayaran</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.nilai.index') }}">Nilai</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.kehadiran.index') }}">Kehadiran</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.kategori-konten.index') }}">Kategori Konten</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.konten-informasi.index') }}">Konten Informasi</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.pelanggaran.index') }}">Pelanggaran</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.perizinan.index') }}">Perizinan</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.pengaturan.index') }}">Pengaturan</a></li>
            </ul>
        </div>
    </div>
</nav>