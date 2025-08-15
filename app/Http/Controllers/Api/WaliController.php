<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Penting untuk Auth::user()
use App\Models\Santri;
use App\Models\Nilai;
use App\Models\Pelanggaran;
use App\Models\Perizinan;
use App\Models\HafalanSantri; // Tambahkan ini untuk data hafalan
use App\Models\Wali; // Tambahkan ini untuk mengakses model Wali
use App\Models\Pembayaran; // <-- TAMBAHKAN INI
use App\Models\Kehadiran; // <-- TAMBAHKAN INI

use App\Http\Resources\SantriResource;
use App\Http\Resources\NilaiResource;
use App\Http\Resources\PelanggaranResource;
use App\Http\Resources\PerizinanResource;
use App\Http\Resources\HafalanSantriResource; // Tambahkan ini
use App\Http\Resources\PembayaranResource; // <-- TAMBAHKAN INI
use App\Http\Resources\KehadiranResource; // <-- TAMBAHKAN INI

class WaliController extends Controller
{
    // Metode resource dasar (index, store, show, update, destroy) tetap kosong jika tidak digunakan

    /**
     * Menampilkan dashboard untuk Wali Santri.
     * Endpoint: GET /api/wali/dashboard
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function dashboardWali(Request $request)
    {
        $user = Auth::user();

        // Pastikan user login dan memiliki role Wali Santri
        if (!$user || !$user->hasRole('Wali Santri')) {
            return response()->json(['message' => 'Unauthorized. Wali Santri access required.'], 403);
        }

        // Ambil objek Wali yang terkait dengan user yang login
        $wali = $user->wali; // Asumsi relasi 'wali' ada di model User

        if (!$wali) {
            return response()->json(['message' => 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.'], 404);
        }

        // Ambil santri-santri yang terkait dengan wali ini melalui wali_id di tabel santri
        $santris = Santri::where('wali_id', $wali->id) // Perbaikan: Menggunakan 'wali_id'
                             ->with(['kelas', 'user']) // Muat relasi kelas dan user santri jika diperlukan
                             ->get();

        if ($santris->isEmpty()) {
            return response()->json(['message' => 'Tidak ada santri yang terhubung dengan akun wali ini.'], 404);
        }

        $dashboardData = [];
        foreach ($santris as $santri) {
            // Ambil nilai terbaru (misal 5 nilai terakhir)
            $nilaiTerbaru = Nilai::where('santri_id', $santri->id)
                                 ->with(['mataPelajaran', 'ustadzPencatat']) // Pastikan relasi ada di model Nilai
                                 ->latest('created_at')
                                 ->limit(5)
                                 ->get();

            // Ambil pelanggaran terbaru (misal 5 pelanggaran terakhir)
            $pelanggaranTerbaru = Pelanggaran::where('santri_id', $santri->id)
                                             ->latest('tanggal_pelanggaran')
                                             ->limit(5)
                                             ->get();

            // Ambil perizinan terbaru (misal 5 perizinan terakhir)
            $perizinanTerbaru = Perizinan::where('santri_id', $santri->id)
                                         ->with(['ustadzPenyetuju']) // Pastikan relasi ada di model Perizinan
                                         ->latest('created_at')
                                         ->limit(5)
                                         ->get();

            // Ambil hafalan santri terbaru (misal 5 hafalan terakhir)
            $hafalanTerbaru = HafalanSantri::where('santri_id', $santri->id)
                                           ->with(['jenisHafalanMaster']) // Pastikan relasi ada di model HafalanSantri
                                           ->latest('updated_at')
                                           ->limit(5)
                                           ->get();

            // Ambil pembayaran terbaru (misal 5 pembayaran terakhir)
            $pembayaranTerbaru = Pembayaran::where('santri_id', $santri->id) // <-- TAMBAHKAN INI
                                           ->latest('tanggal_bayar') // Sesuaikan dengan kolom tanggal pembayaran Anda
                                           ->limit(5)
                                           ->get();

            // Ambil kehadiran terbaru (misal 5 kehadiran terakhir)
            $kehadiranTerbaru = Kehadiran::where('santri_id', $santri->id) // <-- TAMBAHKAN INI
                                         ->latest('tanggal') // Sesuaikan dengan kolom tanggal kehadiran Anda
                                         ->limit(5)
                                         ->get();

            $dashboardData[] = [
                'santri' => new SantriResource($santri),
                'nilai_terbaru' => NilaiResource::collection($nilaiTerbaru),
                'pelanggaran_terbaru' => PelanggaranResource::collection($pelanggaranTerbaru),
                'perizinan_terbaru' => PerizinanResource::collection($perizinanTerbaru),
                'hafalan_terbaru' => HafalanSantriResource::collection($hafalanTerbaru),
                'pembayaran_terbaru' => PembayaranResource::collection($pembayaranTerbaru), // <-- TAMBAHKAN INI
                'kehadiran_terbaru' => KehadiranResource::collection($kehadiranTerbaru), // <-- TAMBAHKAN INI
            ];
        }

        return response()->json([
            'message' => 'Dashboard Wali Santri berhasil dimuat.',
            'data_anak_santri' => $dashboardData,
        ]);
    }

    /**
     * Menampilkan daftar nilai untuk santri yang diasuh oleh wali ini.
     * Endpoint: GET /api/wali/nilai
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function nilai(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('Wali Santri')) {
            return response()->json(['message' => 'Unauthorized. Wali Santri access required.'], 403);
        }

        $wali = $user->wali;
        if (!$wali) {
            return response()->json(['message' => 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.'], 404);
        }

        $santriIds = Santri::where('wali_id', $wali->id)->pluck('id'); // Perbaikan: Menggunakan 'wali_id'

        if ($santriIds->isEmpty()) {
            return response()->json(['message' => 'Tidak ada santri yang terhubung dengan akun wali ini.'], 404);
        }

        $nilai = Nilai::whereIn('santri_id', $santriIds)
                      ->with(['mataPelajaran', 'ustadzPencatat', 'santri']) // Muat relasi santri juga
                      ->orderByDesc('created_at')
                      ->paginate(10); // Gunakan paginate untuk daftar

        return NilaiResource::collection($nilai);
    }

    /**
     * Menampilkan daftar pelanggaran untuk santri yang diasuh oleh wali ini.
     * Endpoint: GET /api/wali/pelanggaran
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function pelanggaran(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('Wali Santri')) {
            return response()->json(['message' => 'Unauthorized. Wali Santri access required.'], 403);
        }

        $wali = $user->wali;
        if (!$wali) {
            return response()->json(['message' => 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.'], 404);
        }

        $santriIds = Santri::where('wali_id', $wali->id)->pluck('id'); // Perbaikan: Menggunakan 'wali_id'

        if ($santriIds->isEmpty()) {
            return response()->json(['message' => 'Tidak ada santri yang terhubung dengan akun wali ini.'], 404);
        }

        $pelanggaran = Pelanggaran::whereIn('santri_id', $santriIds)
                                  ->with(['santri', 'santriPencatat']) // Muat relasi santri dan santriPencatat
                                  ->orderByDesc('tanggal_pelanggaran')
                                  ->paginate(10); // Gunakan paginate untuk daftar

        return PelanggaranResource::collection($pelanggaran);
    }

    /**
     * Menampilkan daftar perizinan untuk santri yang diasuh oleh wali ini.
     * Endpoint: GET /api/wali/perizinan
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function perizinan(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('Wali Santri')) {
            return response()->json(['message' => 'Unauthorized. Wali Santri access required.'], 403);
        }

        $wali = $user->wali;
        if (!$wali) {
            return response()->json(['message' => 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.'], 404);
        }

        $santriIds = Santri::where('wali_id', $wali->id)->pluck('id'); // Perbaikan: Menggunakan 'wali_id'

        if ($santriIds->isEmpty()) {
            return response()->json(['message' => 'Tidak ada santri yang terhubung dengan akun wali ini.'], 404);
        }

        $perizinan = Perizinan::whereIn('santri_id', $santriIds)
                               ->with(['santri', 'ustadzPenyetuju']) // Muat relasi santri dan ustadzPenyetuju
                               ->orderByDesc('created_at')
                               ->paginate(10); // Gunakan paginate untuk daftar

        return PerizinanResource::collection($perizinan);
    }

    /**
     * Menampilkan daftar hafalan santri untuk santri yang diasuh oleh wali ini.
     * Endpoint: GET /api/wali/hafalan-santri
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function hafalanSantri(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('Wali Santri')) {
            return response()->json(['message' => 'Unauthorized. Wali Santri access required.'], 403);
        }

        $wali = $user->wali;
        if (!$wali) {
            return response()->json(['message' => 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.'], 404);
        }

        $santriIds = Santri::where('wali_id', $wali->id)->pluck('id');

        if ($santriIds->isEmpty()) {
            return response()->json(['message' => 'Tidak ada santri yang terhubung dengan akun wali ini.'], 200);
        }

        // Pastikan relasi 'jenisHafalanMaster' dimuat di sini
        $hafalanSantri = HafalanSantri::whereIn('santri_id', $santriIds)
                                     ->with(['santri', 'jenisHafalanMaster']) // <--- PASTIKAN 'jenisHafalanMaster' ADA DI SINI
                                     ->orderByDesc('updated_at') 
                                     ->paginate(10);

        return HafalanSantriResource::collection($hafalanSantri);
    }

    /**
     * Menampilkan daftar pembayaran untuk santri yang diasuh oleh wali ini.
     * Endpoint: GET /api/wali/pembayaran
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function pembayaran(Request $request) // <-- METODE BARU
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('Wali Santri')) {
            return response()->json(['message' => 'Unauthorized. Wali Santri access required.'], 403);
        }

        $wali = $user->wali;
        if (!$wali) {
            return response()->json(['message' => 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.'], 404);
        }

        $santriIds = Santri::where('wali_id', $wali->id)->pluck('id');

        if ($santriIds->isEmpty()) {
            return response()->json(['message' => 'Tidak ada santri yang terhubung dengan akun wali ini.'], 404);
        }

        $pembayaran = Pembayaran::whereIn('santri_id', $santriIds)
                                ->with(['santri']) // Muat relasi santri
                                ->orderByDesc('tanggal_bayar') // Sesuaikan dengan kolom tanggal pembayaran Anda
                                ->paginate(10);

        return PembayaranResource::collection($pembayaran);
    }

    /**
     * Menampilkan daftar kehadiran untuk santri yang diasuh oleh wali ini.
     * Endpoint: GET /api/wali/kehadiran
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function kehadiran(Request $request) // <-- METODE BARU
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('Wali Santri')) {
            return response()->json(['message' => 'Unauthorized. Wali Santri access required.'], 403);
        }

        $wali = $user->wali;
        if (!$wali) {
            return response()->json(['message' => 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.'], 404);
        }

        $santriIds = Santri::where('wali_id', $wali->id)->pluck('id');

        if ($santriIds->isEmpty()) {
            return response()->json(['message' => 'Tidak ada santri yang terhubung dengan akun wali ini.'], 404);
        }

        $kehadiran = Kehadiran::whereIn('santri_id', $santriIds)
                               ->with(['santri', 'jadwalPelajaran']) // Muat relasi santri dan jadwalPelajaran jika ada
                               ->orderByDesc('tanggal') // Sesuaikan dengan kolom tanggal kehadiran Anda
                               ->paginate(10);

        return KehadiranResource::collection($kehadiran);
    }

    /**
     * Menampilkan informasi santri yang diasuh oleh wali ini.
     * Endpoint: GET /api/wali/santri-info
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function santriInfo(Request $request) // <-- METODE BARU
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('Wali Santri')) {
            return response()->json(['message' => 'Unauthorized. Wali Santri access required.'], 403);
        }

        $wali = $user->wali;
        if (!$wali) {
            return response()->json(['message' => 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.'], 404);
        }

        $santris = Santri::where('wali_id', $wali->id)
                             ->with(['kelas', 'user'])
                             ->get();

        if ($santris->isEmpty()) {
            return response()->json(['message' => 'Tidak ada santri yang terhubung dengan akun wali ini.'], 404);
        }

        return SantriResource::collection($santris);
    }
}
