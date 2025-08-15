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
    RekapPembayaranController,
    PondokInfoController,
    KepengurusanController,
    PengurusJadwalController
};
use App\Http\Controllers\Auth\WaliRegisterController;
use App\Http\Controllers\Ustadz\HafalanSetoranController;
use Illuminate\Support\Facades\Auth;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Rute untuk halaman utama (welcome)
Route::get('/', [KontenInformasiController::class, 'showWelcomePage'])->name('welcome');

// Rute untuk registrasi wali (publik)
Route::get('/register-wali', [WaliRegisterController::class, 'showForm'])->name('register.wali');
Route::post('/register-wali', [WaliRegisterController::class, 'submitForm'])->name('register.wali.submit');

// Rute untuk detail konten informasi publik
Route::get('/konten-informasi/{kontenInformasi:slug}', [KontenInformasiController::class, 'showPublic'])->name('konten-informasi.show-public');

// Grup rute yang memerlukan autentikasi
Route::middleware(['auth'])->group(function () {

    // Dashboard sesuai role pengguna
    Route::get('/dashboard', function () {
        $user = Auth::user();
        if ($user->isAdmin()) { // Menggunakan method isAdmin()
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('Ustadz')) { // Tetap hasRole jika 'Ustadz' adalah role langsung
            return redirect()->route('ustadz.dashboard');
        } elseif ($user->hasRole('Wali Santri')) { // Tetap hasRole jika 'Wali Santri' adalah role langsung
            return view('dashboard.wali');
        } elseif ($user->hasRole('Santri')) { // Tetap hasRole jika 'Santri' adalah role langsung
            return redirect()->route('santri.dashboard');
        } else {
            return view('dashboard');
        }
    })->name('dashboard');

    // Rute Profil Pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute umum untuk upload kwitansi (terautentikasi, bisa diakses oleh admin/bendahara)
    Route::post('/upload-kwitansi/{id}', [PembayaranController::class, 'uploadKwitansi'])->name('upload.kwitansi');

    /*
    |--------------------------------------------------------------------------
    | Rute Admin
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:Admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/rekap-pembayaran', [RekapPembayaranController::class, 'index'])->name('rekap.pembayaran.index');

        Route::get('/kelas/{kelas}/atur-hafalan', [KelasController::class, 'aturHafalanForm'])->name('kelas.atur_hafalan_form');
        Route::post('/kelas/{kelas}/simpan-hafalan', [KelasController::class, 'simpanHafalan'])->name('kelas.simpan_hafalan');

        Route::get('/kehadiran', [KehadiranController::class, 'adminOverallRecap'])->name('kehadiran.index');
        Route::get('/kehadiran/rekap', [KehadiranController::class, 'adminRecap'])->name('kehadiran.rekap');
        Route::get('/kehadiran/presensi/form', [KehadiranController::class, 'formPresensi'])->name('kehadiran.presensi.form');
        Route::post('/kehadiran/store', [KehadiranController::class, 'storePresensi'])->name('kehadiran.store');
        Route::resource('kehadiran', KehadiranController::class)->except(['index']);

        Route::resources([
            'users' => UserController::class,
            'santri' => SantriController::class,
            'ustadz' => UstadzController::class,
            'walis' => WaliController::class,
            'mapel' => MataPelajaranController::class,
            'jadwal-pelajaran' => JadwalPelajaranController::class,
            'asrama' => AsramaController::class,
            'nilai' => NilaiController::class,
            'kategori-konten' => KategoriKontenController::class,
            'konten-informasi' => KontenInformasiController::class,
            'pelanggaran' => PelanggaranController::class,
            'perizinan' => PerizinanController::class,
            'kepengurusan' => KepengurusanController::class,
            'pembayaran' => PembayaranController::class,
            'hafalan_santri' => HafalanSantriController::class, // Ini sudah ada
        ]);

        Route::resource('kelas', KelasController::class)->parameters([
            'kelas' => 'kelas'
        ]);

        // Rute KHUSUS untuk menampilkan kwitansi dalam format HTML di browser untuk Admin
        Route::get('/pembayaran/{pembayaran}/kwitansi', [PembayaranController::class, 'showKwitansi'])->name('pembayaran.kwitansi');

        // Rute untuk MENGUNDUH PDF kwitansi (rute yang sudah Anda miliki) untuk Admin
        Route::get('/pembayaran/{pembayaran}/cetak', [PembayaranController::class, 'cetak'])->name('pembayaran.cetak');

        // Rute BARU untuk mengirim kwitansi via WhatsApp
        Route::post('/pembayaran/{pembayaran}/send-whatsapp', [PembayaranController::class, 'sendKwitansiToWhatsapp'])->name('pembayaran.send_whatsapp');

        Route::get('/pondok-info', [PondokInfoController::class, 'edit'])->name('pondok_info.edit');
        Route::put('/pondok-info', [PondokInfoController::class, 'update'])->name('pondok_info.update');

        Route::view('/pengaturan', 'admin.pengaturan.index')->name('pengaturan.index');
    });

    /*
    |--------------------------------------------------------------------------
    | Rute Ustadz
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:Ustadz'])->prefix('ustadz')->name('ustadz.')->group(function () {
        Route::get('/dashboard', [UstadzController::class, 'dashboard'])->name('dashboard');
        Route::get('/rapor', [UstadzController::class, 'showRaporIndex'])->name('rapor.index');
        Route::get('/rapor/{santriId}', [UstadzController::class, 'showRaporDetail'])->name('rapor.show');

        // PERBAIKAN DI SINI: Gunakan Route::resource() untuk hafalan-santri
        // Dan override nama rute yang sudah Anda buat secara manual
        Route::resource('hafalan-santri', HafalanSantriController::class)->except(['create', 'store', 'show', 'update', 'destroy'])->names([
            'index' => 'hafalan_santri.index', // Ini sudah ada di controller Anda
            'edit' => 'hafalan_santri.edit_progress', // Ini adalah rute yang Anda cari
        ]);

        // Jika Anda masih ingin mempertahankan nama rute 'store_update_progress'
        // Anda bisa menambahkannya secara manual setelah resource
        Route::post('hafalan-santri/{santri}/update', [HafalanSantriController::class, 'storeUpdateProgress'])->name('hafalan_santri.store_update_progress');


        Route::get('/santri/{santri_id}/progress', [HafalanSetoranController::class, 'showHafalanProgress'])->name('santri.showHafalanProgress');

        Route::get('izin-mapel', [UstadzController::class, 'izinMapelSaya'])->name('izin.mapel');

        Route::get('/kehadiran', [KehadiranController::class, 'ustadzIndex'])->name('kehadiran.index');
        Route::post('/kehadiran/{jadwal_id}/simpan', [KehadiranController::class, 'simpanPresensi'])->name('kehadiran.simpan');

        Route::post('/perizinan/{perizinan}/setujui', [PerizinanController::class, 'setStatusUstadz'])
            ->name('perizinan.setujui');

        Route::get('/nilai', [NilaiController::class, 'ustadzIndex'])->name('nilai.index');
        Route::get('/nilai/input/{mapel}', [NilaiController::class, 'inputNilaiByMapel'])->name('nilai.input_form');
        Route::post('/nilai/store', [NilaiController::class, 'storeUstadzNilai'])->name('nilai.store');

        Route::post('/izin-mapel/{izin}/setujui', [UstadzController::class, 'setujuiIzinMapel'])
            ->name('mapel.izinkan');

        Route::get('/pelanggaran', [PelanggaranController::class, 'ustadzIndex'])->name('pelanggaran.index');
        Route::get('/pelanggaran/create', [PelanggaranController::class, 'create'])->name('pelanggaran.create');
        Route::post('/pelanggaran', [PelanggaranController::class, 'storeUstadzPelanggaran'])->name('pelanggaran.store');

        Route::get('/perizinan', [PerizinanController::class, 'ustadzIndex'])->name('perizinan.index');
        Route::get('/perizinan/{id}', [PerizinanController::class, 'ustadzShow'])->name('perizinan.show');

        Route::post('/perizinan/{id}/tolak', [PerizinanController::class, 'ustadzTolak'])->name('perizinan.tolak');

        Route::get('/presensi/{jadwal}/form', [KehadiranController::class, 'formIsiPresensi'])->name('presensi.form');
        Route::get('/jadwal', [JadwalPelajaranController::class, 'ustadzIndex'])->name('jadwal.index');

        Route::get('/jadwal-imam', [UstadzController::class, 'showImamSchedules'])->name('jadwal.imam');
    });

    /*
    |--------------------------------------------------------------------------
    | Rute Wali Santri
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:Wali Santri'])->prefix('wali')->name('wali.')->group(function () {
        Route::get('/pembayaran', [PembayaranController::class, 'waliIndex'])->name('pembayaran.index');
        Route::get('/nilai', [NilaiController::class, 'waliIndex'])->name('nilai.index');
        Route::get('/kehadiran', [KehadiranController::class, 'waliIndex'])->name('kehadiran.index');

        Route::get('/perizinan', [PerizinanController::class, 'waliIndex'])->name('perizinan.index');
        Route::get('/perizinan/ajukan', [PerizinanController::class, 'ajukan'])->name('perizinan.ajukan');
        Route::post('/perizinan/store', [PerizinanController::class, 'storeWaliPerizinan'])->name('perizinan.simpan');

        Route::get('/info', [SantriController::class, 'waliInfo'])->name('info');
        Route::get('/pelanggaran', [PelanggaranController::class, 'waliIndex'])->name('pelanggaran.index');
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
        Route::get('/perizinan', [PerizinanController::class, 'createFormSantri'])->name('perizinan');
        Route::post('/perizinan', [PerizinanController::class, 'store'])->name('perizinan.store');
        Route::get('/perizinan/create', [PerizinanController::class, 'createFormSantri'])->name('perizinan.create');

        Route::get('/hafalan-progress', [SantriController::class, 'showHafalanProgress'])->name('hafalan.progress.index');

        Route::post('/perizinan/izin-mapel', [PerizinanController::class, 'storeIzinMapelSantri'])->name('perizinan.storeMapel');

        Route::get('/pengurus/jadwal', [PengurusJadwalController::class, 'index'])->name('pengurus.jadwal.index');
        Route::get('/pengurus/jadwal/create', [PengurusJadwalController::class, 'create'])->name('pengurus.jadwal.create');
        Route::post('/pengurus/jadwal', [PengurusJadwalController::class, 'store'])->name('pengurus.jadwal.store');
        Route::get('/pengurus/jadwal/{jadwal_pengurus}/edit', [PengurusJadwalController::class, 'edit'])->name('pengurus.jadwal.edit');
        Route::put('/pengurus/jadwal/{jadwal_pengurus}', [PengurusJadwalController::class, 'update'])->name('pengurus.jadwal.update');
        Route::delete('/pengurus/jadwal/{jadwal_pengurus}', [PengurusJadwalController::class, 'destroy'])->name('pengurus.jadwal.destroy');

        Route::get('/pelanggaran/create', [PelanggaranController::class, 'create'])->name('pelanggaran.create');
        Route::post('/pelanggaran', [PelanggaranController::class, 'store'])->name('pelanggaran.store');
    });
});

// Grup rute Bendahara
Route::middleware(['auth', 'role:Bendahara'])->prefix('bendahara')->name('bendahara.')->group(function () {
    // Rute CRUD pembayaran untuk Bendahara (tanpa resource)
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/create', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::get('/pembayaran/{pembayaran}/edit', [PembayaranController::class, 'edit'])->name('pembayaran.edit');
    Route::get('/pembayaran/{pembayaran}', [PembayaranController::class, 'show'])->name('pembayaran.show');
    Route::delete('/pembayaran/{pembayaran}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');

    // Rute KHUSUS untuk menampilkan kwitansi dalam format HTML di browser untuk Bendahara
    Route::get('/pembayaran/{pembayaran}/kwitansi', [PembayaranController::class, 'showKwitansi'])->name('pembayaran.kwitansi');

    // Rute untuk MENGUNDUH PDF kwitansi (rute yang sudah Anda miliki) untuk Bendahara
    Route::get('/pembayaran/{pembayaran}/cetak', [PembayaranController::class, 'cetak'])->name('pembayaran.cetak');

    // Jika Bendahara juga perlu mengirim via WhatsApp, tambahkan rute ini:
    // Route::post('/pembayaran/{pembayaran}/send-whatsapp', [PembayaranController::class, 'sendKwitansiToWhatsapp'])->name('pembayaran.send_whatsapp');
});

require __DIR__ . '/auth.php';
