<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Ustadz;
use App\Models\Perizinan;
use App\Models\MataPelajaran; // Asumsi ini untuk 'Total Kitab'
use App\Models\Pelanggaran; // Untuk 'Pelanggaran Terbaru' dan 'Statistik Pelanggaran Bulanan'
use Carbon\Carbon; // Pastikan Carbon diimpor jika belum

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Jika Anda menggunakan Auth di dashboard

class AdminController extends Controller
{
    public function index()
    {
        // Data untuk Card Statistik
        $totalSantri = Santri::count();
        $totalUstadz = Ustadz::count();
        $perizinanPending = Perizinan::where('status_persetujuan', 'Menunggu Persetujuan')->count();
        $totalKitab = MataPelajaran::count(); // Asumsi 'Total Kitab' diambil dari MataPelajaran

        // Data untuk Tabel Pelanggaran Terbaru
        $pelanggaranTerbaru = Pelanggaran::with('santri') // Eager load santri untuk nama_lengkap
                                        ->orderBy('tanggal_pelanggaran', 'desc')
                                        ->limit(5) // Ambil 5 pelanggaran terbaru
                                        ->get();

        // --- Data untuk Grafik ---

        // 1. Santri Berdasarkan Jenis Kelamin (Doughnut Chart)
        $santriPerJenisKelamin = Santri::selectRaw('jenis_kelamin, count(*) as total')
                                        ->groupBy('jenis_kelamin')
                                        ->pluck('total', 'jenis_kelamin')
                                        ->toArray();
        // dd('Data Santri Per Jenis Kelamin:', $santriPerJenisKelamin); // AKTIFKAN INI UNTUK DEBUG

        // 2. Statistik Pelanggaran Bulanan (Bar Chart)
        $pelanggaranBulanan = [];
        // Ambil data untuk 12 bulan terakhir
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $count = Pelanggaran::whereMonth('tanggal_pelanggaran', $month->month)
                                ->whereYear('tanggal_pelanggaran', $month->year)
                                ->count();
            // Gunakan format bulan yang sesuai dengan label di Chart.js
            $pelanggaranBulanan[$month->shortMonthName] = $count; // Contoh: Jan, Feb, Mar
            // Atau jika ingin nama bulan lengkap: $pelanggaranBulanan[$month->translatedFormat('M')] = $count;
        }
        // dd('Data Pelanggaran Bulanan:', $pelanggaranBulanan); // AKTIFKAN INI UNTUK DEBUG


        // Kirim semua data ke view
        return view('admin.dashboard', compact(
            'totalSantri',
            'totalUstadz',
            'perizinanPending',
            'totalKitab',
            'pelanggaranTerbaru',
            'santriPerJenisKelamin', // Variabel ini sekarang berisi data sebenarnya
            'pelanggaranBulanan'    // Variabel ini sekarang berisi data sebenarnya
        ));
    }
}
