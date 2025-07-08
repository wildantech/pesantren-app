<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    ProfileController,
    AdminController,
    SantriController,
    UstadzController,
    WaliController,
    KelasController,
    MataPelajaranController,
    JadwalPelajaranController,
    AsramaController,
    PembayaranController,
    NilaiController,
    KehadiranController,
    KategoriKontenController,
    KontenInformasiController,
    PelanggaranController,
    PerizinanController,
    UserController,
    HafalanSantriController,
    RekapPembayaranController
};
use App\Http\Controllers\Auth\WaliRegisterController;
use App\Http\Controllers\Ustadz\HafalanSetoranController; // <<< PASTIKAN INI DI-IMPORT

// Rute untuk registrasi wali
Route::get('/register-wali', [WaliRegisterController::class, 'showForm'])->name('register.wali');
Route::post('/register-wali', [WaliRegisterController::class, 'submitForm'])->name('register.wali.submit');

// Rute awal (welcome)
Route::get('/', fn () => view('welcome'));

// Rute resource untuk Hafalan Santri (jika ini untuk manajemen global HafalanSantri)
Route::resource('hafalan_santri', HafalanSantriController::class);

// Rute publik (di luar autentikasi)
Route::get('/admin/pembayaran/{id}/cetak', [PembayaranController::class, 'cetak'])->name('admin.pembayaran.cetak');
Route::post('/upload-kwitansi/{id}', [PembayaranController::class, 'uploadKwitansi'])->name('upload.kwitansi');

// Grup rute yang memerlukan autentikasi
Route::middleware(['auth'])->group(function () {

    // Dashboard sesuai role pengguna
    Route::get('/dashboard', function () {
        if (auth()->user()->hasRole('Admin')) {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->hasRole('Ustadz')) {
            return redirect()->route('ustadz.dashboard');
        } elseif (auth()->user()->hasRole('Wali Santri')) {
            return view('dashboard.wali');
        } elseif (auth()->user()->hasRole('Santri')) {
            return redirect()->route('santri.dashboard');
        } else {
            return view('dashboard');
        }
    })->name('dashboard');

    // Rute Profil Pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Rute Admin
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:Admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
// Route untuk rekap pembayaran
    Route::get('/rekap-pembayaran', [RekapPembayaranController::class, 'index'])->name('rekap.pembayaran.index');
    // Ing grup rute admin
 Route::get('kelas/{kelas}/atur-hafalan', [KelasController::class, 'aturHafalanForm'])->name('kelas.atur_hafalan');
    Route::post('kelas/{kelas}/simpan-hafalan', [KelasController::class, 'simpanHafalan'])->name('kelas.simpan_hafalan');


        // Manajemen Kehadiran (khusus Admin)
        Route::get('/kehadiran', [KehadiranController::class, 'adminOverallRecap'])->name('kehadiran.index');
        Route::get('/kehadiran/rekap', [KehadiranController::class, 'adminRecap'])->name('kehadiran.rekap');
        Route::get('/kehadiran/presensi/form', [KehadiranController::class, 'formPresensi'])->name('kehadiran.presensi.form');
        Route::post('/kehadiran/store', [KehadiranController::class, 'storePresensi'])->name('kehadiran.store');
        Route::resource('kehadiran', KehadiranController::class)->except(['index']);

        // Rute untuk mengatur dan menyimpan hafalan santri di kelas
        Route::get('/kelas/{kelas}/atur-hafalan', [KelasController::class, 'aturHafalanForm'])->name('kelas.atur_hafalan_form');
        Route::post('/kelas/{kelas}/simpan-hafalan', [KelasController::class, 'simpanHafalan'])->name('kelas.simpan_hafalan');

        // Kelompok rute resource yang lain
        Route::resources([
            'users'             => UserController::class,
            'santri'            => SantriController::class,
            'ustadz'            => UstadzController::class, // Ini adalah UstadzController utama
            'walis'             => WaliController::class,
            'mapel'             => MataPelajaranController::class,
            'jadwal-pelajaran'  => JadwalPelajaranController::class,
            'asrama'            => AsramaController::class,
            'pembayaran'        => PembayaranController::class,
            'nilai'             => NilaiController::class,
            'kategori-konten'   => KategoriKontenController::class,
            'konten-informasi'  => KontenInformasiController::class,
            'pelanggaran'       => PelanggaranController::class,
            'perizinan'         => PerizinanController::class,
        ]);

        // Rute resource untuk Kelas dengan parameter yang jelas
        Route::resource('kelas', KelasController::class)->parameters([
            'kelas' => 'kelas'
        ]);

        // Rute view untuk pengaturan admin
        Route::view('/pengaturan', 'admin.pengaturan.index')->name('pengaturan.index');
    });

    /*
    |--------------------------------------------------------------------------
    | Rute Ustadz
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:Ustadz'])->prefix('ustadz')->name('ustadz.')->group(function () {
        Route::get('/dashboard', [UstadzController::class, 'dashboard'])->name('dashboard');

        // Rute untuk Setoran Hafalan
        Route::get('hafalan-santri', [HafalanSantriController::class, 'index'])->name('hafalan_santri.index');
    Route::get('hafalan-santri/{santri}/edit', [HafalanSantriController::class, 'editProgress'])->name('hafalan_santri.edit_progress');
    Route::post('hafalan-santri/{santri}/update', [HafalanSantriController::class, 'storeUpdateProgress'])->name('hafalan_santri.store_update_progress');


        // Rute untuk menampilkan progres hafalan santri oleh Ustadz
        // Ini adalah koreksi dari sebelumnya yang menggunakan SantriController
        Route::get('/santri/{santri_id}/progress', [HafalanSetoranController::class, 'showHafalanProgress'])->name('santri.showHafalanProgress');

        Route::get('izin-mapel', [UstadzController::class, 'izinMapelSaya'])->name('izin.mapel');

        Route::get('/kehadiran', [KehadiranController::class, 'ustadzIndex'])->name('kehadiran.index');
        Route::post('/kehadiran/{jadwal_id}/simpan', [KehadiranController::class, 'simpanPresensi'])->name('kehadiran.simpan');

        Route::post('/perizinan/{perizinan}/setujui', [PerizinanController::class, 'setStatusUstadz'])
            ->name('perizinan.setujui');

        // Rute Nilai untuk Ustadz
        Route::get('/nilai', [NilaiController::class, 'ustadzIndex'])->name('nilai.index');
        Route::get('/nilai/input/{mapel}', [NilaiController::class, 'inputNilaiByMapel'])->name('nilai.input_form');
        Route::post('/nilai/store', [NilaiController::class, 'storeUstadzNilai'])->name('nilai.store');

        Route::post('/izin-mapel/{izin}/setujui', [UstadzController::class, 'setujuiIzinMapel'])
            ->name('mapel.izinkan');

        Route::get('/pelanggaran', [PelanggaranController::class, 'ustadzIndex'])->name('pelanggaran.index');
        Route::post('/pelanggaran', [PelanggaranController::class, 'storeUstadzPelanggaran'])->name('pelanggaran.store');

        Route::get('/perizinan', [PerizinanController::class, 'ustadzIndex'])->name('perizinan.index');
        Route::get('/perizinan/{id}', [PerizinanController::class, 'ustadzShow'])->name('perizinan.show');
        
        Route::post('/perizinan/{id}/tolak', [PerizinanController::class, 'ustadzTolak'])->name('perizinan.tolak');

        Route::get('/presensi/{jadwal}/form', [KehadiranController::class, 'formIsiPresensi'])->name('presensi.form');
        Route::get('/jadwal', [JadwalPelajaranController::class, 'ustadzIndex'])->name('jadwal.index');
    });

    /*
    |--------------------------------------------------------------------------
    | Rute Wali Santri
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:Wali Santri'])
        ->prefix('wali')
        ->name('wali.')
        ->group(function () {
            Route::get('/pembayaran', [PembayaranController::class, 'waliIndex'])->name('pembayaran.index');
            Route::get('/nilai', [NilaiController::class, 'waliIndex'])->name('nilai.index');
            Route::get('/kehadiran', [KehadiranController::class, 'waliIndex'])->name('kehadiran.index');

            // Rute Perizinan untuk Wali Santri
            Route::get('/perizinan', [PerizinanController::class, 'waliIndex'])->name('perizinan.index');
            Route::get('/perizinan/ajukan', [PerizinanController::class, 'ajukan'])->name('perizinan.ajukan');
            Route::post('/perizinan/store', [PerizinanController::class, 'storeWaliPerizinan'])->name('perizinan.simpan');

            Route::get('/info', [SantriController::class, 'waliInfo'])->name('info');
        });
    /*
    |--------------------------------------------------------------------------
    | Rute Santri
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:Santri'])->prefix('santri')->name('santri.')->group(function () {
        Route::get('/dashboard', [SantriController::class, 'dashboardSantri'])->name('dashboard');
        Route::get('/jadwal', [SantriController::class, 'showJadwal'])->name('jadwal');
        Route::get('/nilai', [SantriController::class, 'showNilai'])->name('nilai');
        Route::get('/kehadiran', [SantriController::class, 'showKehadiranPribadi'])->name('kehadiran');
        Route::get('/pelanggaran', [SantriController::class, 'showPelanggaran'])->name('pelanggaran');
        Route::get('/perizinan', [SantriController::class, 'showPerizinanForm'])->name('perizinan');
        Route::post('/perizinan', [PerizinanController::class, 'store'])->name('perizinan.store');
        Route::get('/perizinan/create', [PerizinanController::class, 'createFormSantri'])->name('perizinan.create');

        Route::get('/hafalan-progress', [SantriController::class, 'showHafalanProgress'])->name('hafalan.progress.index');
        

        // Tambahkan ini untuk rute izin per mapel
        Route::post('/perizinan/izin-mapel', [PerizinanController::class, 'storeIzinMapelSantri'])->name('perizinan.storeMapel');
    });
});

require __DIR__.'/auth.php';
