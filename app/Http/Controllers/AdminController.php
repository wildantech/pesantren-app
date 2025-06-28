<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Santri; // Contoh untuk menampilkan jumlah santri
use App\Models\Ustadz; // Contoh untuk menampilkan jumlah ustadz
use App\Models\Perizinan; // Contoh untuk menampilkan perizinan pending
use App\Models\Pelanggaran; // Contoh untuk menampilkan pelanggaran terbaru
use App\Models\MataPelajaran; 

class AdminController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin utama.
     */
    public function index()
    {
        // Contoh data statistik (bisa disesuaikan)
        $totalSantri = Santri::count();
        $totalUstadz = Ustadz::count();
        $perizinanPending = Perizinan::where('status_persetujuan', 'Pending')->count();
        $pelanggaranTerbaru = Pelanggaran::latest()->take(5)->get(); // 5 pelanggaran terbaru
        $totalKitab = MataPelajaran::count();

        return view('admin.dashboard', compact(
            'totalSantri',
            'totalUstadz',
            'perizinanPending',
            'totalKitab',
            'pelanggaranTerbaru'
        ));
    }
}