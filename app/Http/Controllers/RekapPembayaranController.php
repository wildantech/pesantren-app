<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran; // Import model Pembayaran Anda
use App\Models\Santri;     // Import model Santri Anda
use Illuminate\Http\Request;
use Carbon\Carbon; // Pastikan Anda mengimpor Carbon jika ingin menggunakan tanggal

class RekapPembayaranController extends Controller
{
    public function index(Request $request)
    {
        $santris = Santri::orderBy('nama_lengkap')->get();

        $selectedSantriId = $request->input('santri_id');
        $selectedMonth = $request->input('month'); // Ambil filter bulan

        $query = Pembayaran::with('santri');

        // Terapkan filter santri
        if ($selectedSantriId) {
            $query->where('santri_id', $selectedSantriId);
        }

        // Terapkan filter bulan
        if ($selectedMonth && $selectedMonth != '') {
            $query->whereMonth('tanggal_bayar', $selectedMonth);
            // Anda juga bisa menambahkan filter tahun jika diperlukan
            // $query->whereYear('tanggal_bayar', Carbon::now()->year); // Asumsi tahun ini
        }

        $pembayarans = $query->orderBy('tanggal_bayar', 'desc')->get();
        $totalPembayaran = $pembayarans->sum('jumlah_bayar');

        return view('admin.rekap_pembayaran.index', compact('pembayarans', 'santris', 'selectedSantriId', 'totalPembayaran'));
    }
}