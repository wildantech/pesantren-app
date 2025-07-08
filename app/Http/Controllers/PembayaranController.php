<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran; // Import Model Pembayaran
use App\Models\Santri;     // Import Model Santri
use App\Models\Wali;       // Pastikan model Wali diimport
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; // Import Carbon untuk manipulasi tanggal

class PembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua pembayaran (untuk Admin).
     */
    public function index()
    {
        $pembayaran = Pembayaran::with('santri')->latest()->paginate(10);
        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    /**
     * Menampilkan halaman rekap pembayaran dengan filter (untuk Admin).
     * Ini adalah metode yang akan menangani filter bulan dan santri.
     */
    public function rekapIndex(Request $request)
    {
        $santris = Santri::orderBy('nama_lengkap')->get(); // Ambil semua santri untuk dropdown filter

        $selectedSantriId = $request->input('santri_id');
        $selectedMonth = $request->input('month'); // Ambil filter bulan dari request

        $query = Pembayaran::with('santri'); // Mulai query dengan eager loading relasi santri

        // Terapkan filter santri jika ada
        if ($selectedSantriId) {
            $query->where('santri_id', $selectedSantriId);
        }

        // Terapkan filter bulan jika ada dan tidak kosong
        if ($selectedMonth && $selectedMonth != '') {
            $query->whereMonth('tanggal_bayar', $selectedMonth);
            // Anda bisa menambahkan filter tahun jika diperlukan, contoh:
            // $query->whereYear('tanggal_bayar', Carbon::now()->year);
        }

        // Urutkan data pembayaran dan ambil hasilnya
        $pembayarans = $query->orderBy('tanggal_bayar', 'desc')->get();

        // Hitung total pembayaran dari hasil filter
        $totalPembayaran = $pembayarans->sum('jumlah_bayar');

        // Kembalikan view dengan data yang sudah difilter
        return view('admin.rekap_pembayaran.index', compact('pembayarans', 'santris', 'selectedSantriId', 'totalPembayaran'));
    }


    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah pembayaran baru (untuk Admin).
     */
    public function create()
    {
        $santri = Santri::orderBy('nama_lengkap')->get(); // Ambil semua santri untuk dropdown
        return view('admin.pembayaran.create', compact('santri'));
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data pembayaran baru ke database (untuk Admin).
     */
    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'jenis_pembayaran' => 'required|string|max:255',
            'jumlah_bayar' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'status_pembayaran' => 'required|string',
            'metode_pembayaran' => [
                'required',
                'string',
                Rule::in(['Cash', 'Transfer'])
            ],
            'keterangan' => 'nullable|string',
            'bukti_pembayaran' => 'nullable|file',
            // validasi periode hanya jika jenis pembayaran adalah Syahriyah
            'periode' => $request->jenis_pembayaran === 'Syahriyah' ? 'required|string' : 'nullable|string',
        ]);

        Pembayaran::create($request->all());

        return redirect()->route('admin.pembayaran.index')->with('success', 'Data pembayaran berhasil ditambahkan!');
    }


    /**
     * Display the specified resource.
     * Menampilkan detail pembayaran tertentu (untuk Admin).
     */
    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load('santri'); // Muat relasi santri untuk pembayaran yang ditampilkan
        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit pembayaran tertentu (untuk Admin).
     */
    public function edit(Pembayaran $pembayaran)
    {
        $santri = Santri::orderBy('nama_lengkap')->get();
        return view('admin.pembayaran.edit', compact('pembayaran', 'santri'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data pembayaran di database (untuk Admin).
     */
    public function update(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'jenis_pembayaran' => 'required|string|max:255',
            'jumlah_bayar' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'status_pembayaran' => 'required|string',
            'metode_pembayaran' => [
                'required',
                'string',
                Rule::in(['Cash', 'Transfer'])
            ],
            'keterangan' => 'nullable|string',
            'bukti_pembayaran' => 'nullable|file',
            // validasi periode hanya jika jenis pembayaran adalah Syahriyah
            'periode' => $request->jenis_pembayaran === 'Syahriyah' ? 'required|string' : 'nullable|string',
        ]);

        $pembayaran->update($request->all());

        return redirect()->route('admin.pembayaran.index')->with('success', 'Data pembayaran berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus pembayaran dari database (untuk Admin).
     */
    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();
        return redirect()->route('admin.pembayaran.index')->with('success', 'Data pembayaran berhasil dihapus!');
    }

    /**
     * Menampilkan halaman cek pembayaran untuk Wali Santri.
     * @return \Illuminate\View\View
     */
    public function waliIndex()
    {
        $user = Auth::user();

        // 1. Cari record Wali yang terkait dengan user yang sedang login
        $wali = Wali::where('user_id', $user->id)->first();

        if (!$wali) {
            return redirect()->back()->with('error', 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.');
        }

        // 2. Cari santri yang terkait dengan Wali ini
        $santri = Santri::where('wali_id', $wali->id)->first();

        if (!$santri) {
            return redirect()->back()->with('error', 'Data santri anak tidak ditemukan untuk akun wali ini. Pastikan NISN anak sudah terdaftar dan terhubung dengan akun wali Anda.');
        }

        // Ambil semua pembayaran yang terkait dengan santri ini
        $pembayarans = Pembayaran::where('santri_id', $santri->id)
                                 ->latest('tanggal_bayar') // Urutkan berdasarkan tanggal bayar terbaru
                                 ->get();

        // Mengirimkan variabel $pembayarans (plural) agar konsisten
        return view('wali.pembayaran.index', compact('pembayarans', 'santri')); // Kirim juga objek santri ke view
    }

    /**
     * Mencetak kwitansi pembayaran.
     * @param int $id ID Pembayaran
     * @return \Illuminate\View\View
     */
    public function cetak($id)
    {
        $pembayaran = Pembayaran::with('santri')->findOrFail($id);
        return view('admin.pembayaran.kwitansi', compact('pembayaran'));
    }

    /**
     * Mengunggah kwitansi pembayaran.
     * @param \Illuminate\Http\Request $request
     * @param int $id ID Pembayaran
     * @return \Illuminate\Http\JsonResponse
     */
    public function uploadKwitansi(Request $request, $id)
    {
        if ($request->hasFile('image')) {
            $path = $request->file('image')->storeAs(
                'kwitansi',
                'kwitansi-' . $id . '-' . time() . '.png',
                'public'
            );

            return response()->json([
                'url' => asset('storage/' . $path)
            ]);
        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }
}
