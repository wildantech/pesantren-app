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
    JadwalPelajaranController, // Pastikan ini diimpor
    AsramaController,
    PembayaranController,
    NilaiController,
    KehadiranController,
    KategoriKontenController,
    KontenInformasiController,
    PelanggaranController,
    PerizinanController,
    UserController
};

// Route awal (welcome)
Route::get('/', fn () => view('welcome'));

// Route publik (di luar auth)
Route::get('/admin/pembayaran/{id}/cetak', [PembayaranController::class, 'cetak'])->name('admin.pembayaran.cetak');
Route::post('/upload-kwitansi/{id}', [PembayaranController::class, 'uploadKwitansi'])->name('upload.kwitansi');

// Middleware Auth Group
Route::middleware(['auth'])->group(function () {

    // Dashboard sesuai role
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

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:Admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');

        // Manajemen Kehadiran (khusus Admin)
        Route::get('/kehadiran', [KehadiranController::class, 'adminOverallRecap'])->name('kehadiran.index');
        Route::get('/kehadiran/rekap', [KehadiranController::class, 'adminRecap'])->name('kehadiran.rekap');
        Route::get('/kehadiran/presensi/form', [KehadiranController::class, 'formPresensi'])->name('kehadiran.presensi.form');
        Route::post('/kehadiran/store', [KehadiranController::class, 'storePresensi'])->name('kehadiran.store');
        Route::resource('kehadiran', KehadiranController::class)->except(['index']);

        // Kelompok resource routes yang lain
        Route::resources([
            'users'             => UserController::class,
            'santri'            => SantriController::class,
            'ustadz'            => UstadzController::class,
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

        Route::resource('kelas', KelasController::class)->parameters([
            'kelas' => 'kelas'
        ]);

        Route::view('/pengaturan', 'admin.pengaturan.index')->name('pengaturan.index');
    });

    /*
    |--------------------------------------------------------------------------
    | Ustadz Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:Ustadz'])->prefix('ustadz')->name('ustadz.')->group(function () {
        Route::get('/dashboard', [UstadzController::class, 'dashboard'])->name('dashboard');

        Route::get('/kehadiran', [KehadiranController::class, 'ustadzIndex'])->name('kehadiran.index');
        Route::post('/kehadiran/{jadwal_id}/simpan', [KehadiranController::class, 'simpanPresensi'])->name('kehadiran.simpan');

        // Rute Nilai untuk Ustadz
        Route::get('/nilai', [NilaiController::class, 'ustadzIndex'])->name('nilai.index'); // Daftar mapel yang diajar
        Route::get('/nilai/input/{mapel}', [NilaiController::class, 'inputNilaiByMapel'])->name('nilai.input_form');
        Route::post('/nilai/store', [NilaiController::class, 'storeUstadzNilai'])->name('nilai.store');

        Route::get('/pelanggaran', [PelanggaranController::class, 'ustadzIndex'])->name('pelanggaran.index');
        Route::post('/pelanggaran', [PelanggaranController::class, 'storeUstadzPelanggaran'])->name('pelanggaran.store');

        Route::get('/perizinan', [PerizinanController::class, 'ustadzIndex'])->name('perizinan.index');
        Route::get('/perizinan/{id}', [PerizinanController::class, 'ustadzShow'])->name('perizinan.show');
        Route::post('/perizinan/{id}/setujui', [PerizinanController::class, 'ustadzSetujui'])->name('perizinan.setujui');
        Route::post('/perizinan/{id}/tolak', [PerizinanController::class, 'ustadzTolak'])->name('perizinan.tolak');

        Route::get('/presensi/{jadwal}/form', [KehadiranController::class, 'formIsiPresensi'])->name('presensi.form');
        Route::get('/jadwal', [JadwalPelajaranController::class, 'ustadzIndex'])->name('jadwal.index');
    });

    /*
    |--------------------------------------------------------------------------
    | Wali Santri Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:Wali Santri'])
    ->prefix('wali')
    ->name('wali.')
    ->group(function () {
        Route::get('/pembayaran', [PembayaranController::class, 'waliIndex'])->name('pembayaran.index');
        Route::get('/nilai', [NilaiController::class, 'waliIndex'])->name('nilai.index');
        Route::get('/kehadiran', [KehadiranController::class, 'waliIndex'])->name('kehadiran.index');

        Route::get('/perizinan', [PerizinanController::class, 'waliIndex'])->name('perizinan.index');
        Route::get('/perizinan/ajukan', [PerizinanController::class, 'ajukan'])->name('perizinan.ajukan');
        Route::post('/perizinan/ajukan', [PerizinanController::class, 'storeWaliPerizinan'])->name('perizinan.simpan');

        Route::get('/info', [SantriController::class, 'waliInfo'])->name('info');
    });
    /*
    |--------------------------------------------------------------------------
    | Santri Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:Santri'])->prefix('santri')->name('santri.')->group(function () {
        Route::get('/dashboard', [SantriController::class, 'dashboardSantri'])->name('dashboard');
        Route::get('/jadwal', [SantriController::class, 'showJadwal'])->name('jadwal.index'); // PASTIKAN NAMA RUTE INI ADALAH 'jadwal.index'
        Route::get('/nilai', [NilaiController::class, 'santriIndex'])->name('nilai.index');
        Route::get('/kehadiran', [SantriController::class, 'showKehadiranPribadi'])->name('kehadiran.index');
        Route::get('/pelanggaran', [PelanggaranController::class, 'showPelanggaran'])->name('pelanggaran.index');
        Route::get('/perizinan', [SantriController::class, 'showPerizinanForm'])->name('perizinan.index');
        Route::post('/perizinan', [SantriController::class, 'storePerizinanSantri'])->name('perizinan.store');
    });
});

require __DIR__.'/auth.php';
