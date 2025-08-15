<?php
// =====================================================================
// File: routes/api.php
// Deskripsi: Definisi rute API untuk aplikasi
// =====================================================================
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SantriController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\UstadzController as ApiUstadzController;
use App\Http\Controllers\Api\WaliController as ApiWaliController;
use App\Http\Controllers\Api\KelasController as ApiKelasController;
use App\Http\Controllers\Api\MataPelajaranController as ApiMataPelajaranController;
use App\Http\Controllers\Api\JadwalPelajaranController as ApiJadwalPelajaranController;
use App\Http\Controllers\Api\AsramaController as ApiAsramaController;
use App\Http\Controllers\Api\PembayaranController as ApiPembayaranController;
use App\Http\Controllers\Api\NilaiController as ApiNilaiController;
use App\Http\Controllers\Api\KehadiranController as ApiKehadiranController;
use App\Http\Controllers\Api\KategoriKontenController as ApiKategoriKontenController;
use App\Http\Controllers\Api\KontenInformasiController as ApiKontenInformasiController;
use App\Http\Controllers\Api\PelanggaranController as ApiPelanggaranController;
use App\Http\Controllers\Api\PerizinanController as ApiPerizinanController;
use App\Http\Controllers\Api\UserController as ApiUserController;
use App\Http\Controllers\Api\HafalanSantriController as ApiHafalanSantriController;
use App\Http\Controllers\Api\Ustadz\HafalanSetoranController as ApiHafalanSetoranController;
use App\Http\Controllers\Api\RekapPembayaranController as ApiRekapPembayaranController;
use App\Http\Controllers\Api\PondokInfoController as ApiPondokInfoController;
use App\Http\Controllers\Api\KepengurusanController as ApiKepengurusanController;
use App\Http\Controllers\Api\PengurusJadwalController as ApiPengurusJadwalController;
use App\Http\Controllers\Api\NilaiController;




/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Rute Publik
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/konten-informasi/{kontenInformasi:slug}', [ApiKontenInformasiController::class, 'showPublic'])->name('api.konten-informasi.show-public');

// Rute ini sepertinya tidak memerlukan autentikasi, jadi biarkan di public
Route::get('/pelanggaran', [ApiPelanggaranController::class, 'waliIndex'])->name('pelanggaran.index');


// Grup rute yang memerlukan autentikasi token (dilindungi oleh Laravel Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // <-- PASTIKAN BARIS INI ADA DAN BENAR -->
    Route::get('/user', function (Request $request) {
        // Memuat relasi 'role' agar data peran tersedia
        $user = $request->user()->load('role'); 
        return $user;
    });

    // Rute untuk data spesifik peran (sudah ada, pastikan tidak duplikat)
    Route::get('/specific-role-data', [DashboardController::class, 'getSpecificRoleData']);
    
    Route::patch('/profile', [ApiUserController::class, 'updateProfile'])->name('api.profile.update');
    Route::delete('/profile', [ApiUserController::class, 'destroyProfile'])->name('api.profile.destroy');

    Route::apiResource('santris', SantriController::class)->except(['store', 'update', 'destroy', 'create', 'edit']);

    Route::apiResource('kelas', ApiKelasController::class);
    Route::apiResource('mapels', ApiMataPelajaranController::class);
    Route::apiResource('jadwal-pelajarans', ApiJadwalPelajaranController::class);
    Route::apiResource('asramas', ApiAsramaController::class);
    Route::apiResource('kategori-kontens', ApiKategoriKontenController::class);
    Route::apiResource('konten-informasis', ApiKontenInformasiController::class);
    Route::apiResource('hafalan-santris', ApiHafalanSantriController::class);
    Route::apiResource('perizinans', ApiPerizinanController::class);


    Route::middleware(['role:Admin'])->prefix('admin')->name('api.admin.')->group(function () {
        Route::get('/dashboard', [ApiUserController::class, 'adminDashboard'])->name('dashboard');
        Route::get('/rekap-pembayaran', [ApiRekapPembayaranController::class, 'index'])->name('rekap.pembayaran.index');
        Route::get('/kehadiran/rekap', [ApiKehadiranController::class, 'adminRecap'])->name('kehadiran.rekap');
        Route::post('/kehadiran/store', [ApiKehadiranController::class, 'storePresensi'])->name('kehadiran.store');
        Route::apiResource('kehadiran', ApiKehadiranController::class)->except(['index']);
        Route::apiResource('users', ApiUserController::class);
        Route::get('/pembayaran/{id}/preview', [ApiPembayaranController::class, 'preview'])->name('pembayaran.preview');
        Route::post('/pembayaran/mark-paid', [ApiPembayaranController::class, 'markPaid'])->name('pembayaran.mark-paid');
        Route::get('/pembayaran/riwayat-bulanan', [ApiPembayaranController::class, 'riwayatBulanan'])->name('pembayaran.riwayat-bulanan');
        Route::get('/santri/{santri}/pembayaran', [ApiPembayaranController::class, 'riwayatPembayaranPerSantri'])->name('pembayaran.riwayat_per_santri');
        Route::get('/kwitansi/generate-image/{id}', [ApiPembayaranController::class, 'generateImage'])->name('kwitansi.generateImage');
        Route::get('/kwitansi/preview/{id}', [ApiPembayaranController::class, 'previewKwitansi'])->name('kwitansi.preview');
        Route::get('/kwitansi/cetak/{id}', [ApiPembayaranController::class, 'generateImage'])->name('kwitansi.cetak');
        Route::get('/pondok-info', [ApiPondokInfoController::class, 'edit'])->name('pondok_info.edit');
        Route::put('/pondok-info', [ApiPondokInfoController::class, 'update'])->name('pondok_info.update');
        Route::apiResource('kepengurusans', ApiKepengurusanController::class);
    });

      // Ustadz Routes (Dengan Prefix 'ustadz')
    Route::middleware(['role:Ustadz'])->prefix('ustadz')->name('api.ustadz.')->group(function () {
        Route::get('/dashboard', [ApiUstadzController::class, 'dashboard'])->name('dashboard');
        Route::get('/rapor', [ApiUstadzController::class, 'showRaporIndex'])->name('rapor.index');
        Route::get('/rapor/{santriId}', [ApiUstadzController::class, 'showRaporDetail'])->name('rapor.show');
        
        // --- Rute Baru untuk Mata Pelajaran Hafalan ---
        Route::get('mata-pelajaran-hafalan', [ApiHafalanSetoranController::class, 'getMataPelajaranHafalan'])->name('mata_pelajaran_hafalan.index');
        // --- Akhir Rute Baru ---

        // Hafalan Santri (Disesuaikan untuk menerima query parameter mapel_id)
        Route::get('hafalan-santri', [ApiHafalanSetoranController::class, 'indexByUstadz'])->name('hafalan_santri.index');
        Route::get('hafalan-santri/{santri}/edit', [ApiHafalanSetoranController::class, 'editProgress'])->name('hafalan_santri.edit_progresss');
        Route::post('hafalan-santri/{santri}/update', [ApiHafalanSetoranController::class, 'storeUpdateProgress'])->name('hafalan_santri.store_update_progress');
        Route::get('/santri/{santri_id}/progress', [ApiHafalanSetoranController::class, 'showHafalanProgress'])->name('santri.showHafalanProgress');
        
        // Izin Mapel (ini untuk daftar izin mapel yang diampu ustadz)
        Route::get('izin-mapel', [ApiUstadzController::class, 'izinMapelSaya'])->name('izin.mapel');
        
        // Kehadiran
        Route::get('/kehadiran', [ApiUstadzController::class, 'ustadzIndexKehadiran'])->name('kehadiran.index');
        Route::post('/kehadiran/{jadwal_id}/simpan', [ApiKehadiranController::class, 'simpanPresensi'])->name('kehadiran.simpan');
        Route::get('/presensi/{jadwal}/form', [ApiKehadiranController::class, 'formIsiPresensi'])->name('presensi.form');

        // >>> RUTE PENTING UNTUK AKSI SETUJUI/TOLAK PERIZINAN
        Route::post('/perizinan/{perizinan}/setujui', [ApiPerizinanController::class, 'setStatusUstadz'])->name('perizinan.setujui');
        Route::post('/perizinan/{perizinan}/tolak', [ApiPerizinanController::class, 'ustadzTolak'])->name('perizinan.tolak');
        // <<< END RUTE PENTING

        // Nilai
        Route::get('/nilai', [NilaiController::class, 'ustadzIndex'])->name('nilai.index'); 
        Route::get('/mata-pelajaran', [NilaiController::class, 'getMataPelajaranUstadz']); 
        Route::get('/nilai/input/{mapel}', [NilaiController::class, 'inputNilaiByMapel'])->name('nilai.input_form'); 
        Route::post('/nilai/store', [NilaiController::class, 'storeUstadzNilai'])->name('nilai.store'); 
        
        // Pelanggaran
        Route::get('/pelanggaran', [ApiPelanggaranController::class, 'ustadzIndex'])->name('pelanggaran.index');
        Route::post('/pelanggaran', [ApiPelanggaranController::class, 'storeUstadzPelanggaran'])->name('pelanggaran.store');
        
        // Perizinan (daftar dan detail)
        Route::get('/perizinan', [ApiPerizinanController::class, 'ustadzIndex'])->name('perizinan.index');
        Route::get('/perizinan/{id}', [ApiPerizinanController::class, 'ustadzShow'])->name('perizinan.show');
        // Menyetujui atau menolak perizinan
Route::post('/perizinan/{perizinan}/setujui', [ApiPerizinanController::class, 'setujui']);
Route::post('/perizinan/{perizinan}/tolak', [ApiPerizinanController::class, 'tolak']);

        
        // Jadwal
        Route::get('/jadwal', [ApiJadwalPelajaranController::class, 'ustadzIndex'])->name('jadwal.index');
        Route::get('/jadwal-imam', [ApiUstadzController::class, 'showImamSchedules'])->name('jadwal.imam');
    });

    // ================= SANTRI =================
    Route::middleware(['role:Santri'])->prefix('santri')->name('api.santri.')->group(function () {
        Route::get('/dashboard', [SantriController::class, 'dashboardSantri'])->name('dashboard');
        Route::get('/jadwal', [SantriController::class, 'showJadwal'])->name('jadwal');
        Route::get('/nilai', [SantriController::class, 'showNilai'])->name('nilai');
        Route::get('/kehadiran', [SantriController::class, 'showKehadiranPribadi'])->name('kehadiran');
        Route::get('/pelanggaran', [SantriController::class, 'showPelanggaran'])->name('pelanggaran');
        Route::post('/perizinan', [SantriController::class, 'storePerizinanSantri'])->name('perizinan.store');
        Route::get('/perizinan', [SantriController::class, 'showPerizinan'])->name('perizinan.index');
        Route::get('/hafalan-progress', [SantriController::class, 'showHafalanProgress'])->name('hafalan.progress.index');
        Route::get('/jadwal-pengurus', [ApiPengurusJadwalController::class, 'indexForSantri'])->name('jadwal_pengurus.index');
        Route::get('/jadwal-pengurus/{jadwal_penguru}', [ApiPengurusJadwalController::class, 'showForSantri'])->name('jadwal_pengurus.show');
        Route::get('/pembayaran', [SantriController::class, 'showPembayaran'])->name('pembayaran.index');
        Route::get('/mapel-by-date', [SantriController::class, 'getMapelByDate']); // <-- Tambahkan baris ini

        // --- Rute Baru untuk Santri Pengurus Membuat Jadwal ---
        Route::post('/jadwal-pengurus/store', [ApiPengurusJadwalController::class, 'storeForSantri'])->name('jadwal_pengurus.store');
        // --- Akhir Rute Baru ---
        
    
    });

    // ================= WALI SANTRI =================
    Route::middleware(['role:Wali Santri'])->prefix('wali')->name('api.wali.')->group(function () {
        Route::get('/pembayaran', [ApiPembayaranController::class, 'waliIndex'])->name('pembayaran.index');
        Route::get('/nilai', [ApiNilaiController::class, 'waliIndex'])->name('nilai.index');
        Route::get('/kehadiran', [ApiKehadiranController::class, 'waliIndex'])->name('kehadiran.index');
        Route::get('/perizinan', [ApiPerizinanController::class, 'waliIndex'])->name('perizinan.index');
        Route::post('/perizinan/store', [ApiPerizinanController::class, 'storeWaliPerizinan'])->name('perizinan.simpan');
        Route::get('/info', [SantriController::class, 'waliInfo'])->name('info');
        Route::get('/pelanggaran', [ApiPelanggaranController::class, 'waliIndex'])->name('pelanggaran.index');
        Route::get('/dashboard', [ApiWaliController::class, 'dashboardWali'])->name('dashboard');
        Route::get('hafalan-santri', [ApiWaliController::class, 'hafalanSantri'])->name('hafalan-santri');
    });
});
