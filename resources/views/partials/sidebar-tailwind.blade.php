<div id="sidebar-wrapper" class="fixed top-0 left-0 w-64 h-screen bg-teal-700 text-white shadow-lg z-50 overflow-y-auto">
    <div class="px-6 py-4 text-center text-lg font-bold uppercase border-b border-teal-600">
        Pesantren App
    </div>

    <nav class="py-2 text-sm space-y-1">
        {{-- Dashboard umum --}}
        <a href="{{ route('dashboard') }}" class="block px-6 py-2 hover:bg-teal-800 transition">
            <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
        </a>

        {{-- ADMIN MENU --}}
        @if (Auth::check() && Auth::user()->hasRole('Admin'))
            @foreach ([
                ['route' => 'admin.santri.index', 'icon' => 'fa-users', 'label' => 'Santri'],
                ['route' => 'admin.ustadz.index', 'icon' => 'fa-chalkboard-teacher', 'label' => 'Ustadz'],
                ['route' => 'admin.walis.index', 'icon' => 'fa-user-friends', 'label' => 'Wali Santri'],
                ['route' => 'admin.users.index', 'icon' => 'fa-user-cog', 'label' => 'Pengguna'],
                ['route' => 'admin.kelas.index', 'icon' => 'fa-chalkboard', 'label' => 'Kelas'],
                ['route' => 'admin.mapel.index', 'icon' => 'fa-book-open', 'label' => 'Kitab'],
                ['route' => 'admin.jadwal-pelajaran.index', 'icon' => 'fa-calendar-alt', 'label' => 'Jadwal'],
                ['route' => 'admin.asrama.index', 'icon' => 'fa-building', 'label' => 'Asrama'],
                ['route' => 'admin.pembayaran.index', 'icon' => 'fa-dollar-sign', 'label' => 'Pembayaran'],
                ['route' => 'admin.perizinan.index', 'icon' => 'fa-file-alt', 'label' => 'Perizinan'],
                ['route' => 'admin.kategori-konten.index', 'icon' => 'fa-tags', 'label' => 'Kategori Konten'],
                ['route' => 'admin.kehadiran.index', 'icon' => 'fa-user-check', 'label' => 'Kehadiran'],
                ['route' => 'admin.nilai.index', 'icon' => 'fa-graduation-cap', 'label' => 'Nilai'],
                ['route' => 'admin.konten-informasi.index', 'icon' => 'fa-info-circle', 'label' => 'Informasi'],
                ['route' => 'admin.kepengurusan.index', 'icon' => 'fa-cog', 'label' => 'Kepengurusan'],
            ] as $item)
                <a href="{{ route($item['route']) }}" class="block px-6 py-2 hover:bg-teal-800 transition">
                    <i class="fas {{ $item['icon'] }} mr-2"></i> {{ $item['label'] }}
                </a>
            @endforeach
        @endif

        {{-- USTADZ MENU --}}
        @if (Auth::check() && Auth::user()->hasRole('Ustadz'))
            @foreach ([
                ['route' => 'ustadz.nilai.index', 'icon' => 'fa-edit', 'label' => 'Input Nilai'],
                ['route' => 'ustadz.pelanggaran.index', 'icon' => 'fa-exclamation-circle', 'label' => 'Catat Pelanggaran'],
                ['route' => 'ustadz.perizinan.index', 'icon' => 'fa-clipboard-check', 'label' => 'Kelola Perizinan'],
                ['route' => 'ustadz.kehadiran.index', 'icon' => 'fa-user-plus', 'label' => 'Input Kehadiran'],
                ['route' => 'ustadz.jadwal.index', 'icon' => 'fa-calendar', 'label' => 'Lihat Jadwal'],
            ] as $item)
                <a href="{{ route($item['route']) }}" class="block px-6 py-2 hover:bg-teal-800 transition">
                    <i class="fas {{ $item['icon'] }} mr-2"></i> {{ $item['label'] }}
                </a>
            @endforeach
        @endif

        {{-- WALI SANTRI MENU --}}
       @if (Auth::check() && Auth::user()->hasRole('Wali Santri'))
    @foreach ([
        ['route' => 'wali.pembayaran.index', 'icon' => 'fa-dollar-sign', 'label' => 'Cek Pembayaran'],
        ['route' => 'wali.nilai.index', 'icon' => 'fa-chart-line', 'label' => 'Lihat Nilai Anak'],
        ['route' => 'wali.kehadiran.index', 'icon' => 'fa-user-check', 'label' => 'Cek Kehadiran Anak'],
        ['route' => 'wali.perizinan.index', 'icon' => 'fa-file-signature', 'label' => 'Ajukan Perizinan'],
        ['route' => 'wali.info', 'icon' => 'fa-child', 'label' => 'Informasi Anak'],
        ['route' => 'wali.pelanggaran.index', 'icon' => 'fa-exclamation-triangle', 'label' => 'Lihat Pelanggaran Anak'], // ⬅️ Tambahan baru
    ] as $item)
        <a href="{{ route($item['route']) }}" class="block px-6 py-2 hover:bg-teal-800 transition">
            <i class="fas {{ $item['icon'] }} mr-2"></i> {{ $item['label'] }}
        </a>
    @endforeach
@endif
        {{-- SANTRI MENU --}}
        @if (Auth::check() && Auth::user()->hasRole('Santri'))
            @foreach ([
                ['route' => 'santri.jadwal', 'icon' => 'fa-calendar', 'label' => 'Jadwal Pelajaran'],
                ['route' => 'santri.nilai', 'icon' => 'fa-clipboard-list', 'label' => 'Nilai'],
                ['route' => 'santri.kehadiran', 'icon' => 'fa-user-clock', 'label' => 'Kehadiran'],
                ['route' => 'santri.pelanggaran', 'icon' => 'fa-exclamation-triangle', 'label' => 'Catatan Pelanggaran'],
                ['route' => 'santri.perizinan', 'icon' => 'fa-file-alt', 'label' => 'Pengajuan Perizinan'],
            ] as $item)
                <a href="{{ route($item['route']) }}" class="block px-6 py-2 hover:bg-teal-800 transition">
                    <i class="fas {{ $item['icon'] }} mr-2"></i> {{ $item['label'] }}
                </a>
            @endforeach
        @endif

        <hr class="border-t border-teal-600 my-4">

        {{-- Logout --}}
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="block px-6 py-2 hover:bg-red-700 transition">
            <i class="fas fa-sign-out-alt mr-2"></i> Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    </nav>
</div>