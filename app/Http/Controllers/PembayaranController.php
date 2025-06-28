<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran; // Import Model Pembayaran
use App\Models\Santri;     // Import Model Santri untuk dropdown
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;


class PembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua pembayaran.
     */
    public function index()
    {
        $pembayaran = Pembayaran::with('santri')->latest()->paginate(10);

        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah pembayaran baru.
     */
    public function create()
    {
        $santri = Santri::orderBy('nama_lengkap')->get(); // Ambil semua santri untuk dropdown
        return view('admin.pembayaran.create', compact('santri'));
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data pembayaran baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'jenis_pembayaran' => 'required|string|max:255',
            'jumlah_bayar' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'metode_pembayaran' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        Pembayaran::create($request->all());

        return redirect()->route('admin.pembayaran.index')->with('success', 'Data pembayaran berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     * Menampilkan detail pembayaran tertentu.
     */
    public function show(Pembayaran $pembayaran)
    {
        $pembayaranList = Pembayaran::with('santri')->get();
        return view('admin.pembayaran.show', compact('pembayaran', 'pembayaranList'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit pembayaran tertentu.
     */
    public function edit(Pembayaran $pembayaran)
    {
        $santri = Santri::orderBy('nama_lengkap')->get();
        return view('admin.pembayaran.edit', compact('pembayaran', 'santri'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data pembayaran di database.
     */
    public function update(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'jenis_pembayaran' => 'required|string|max:255',
            'jumlah_bayar' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'metode_pembayaran' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $pembayaran->update($request->all());

        return redirect()->route('admin.pembayaran.index')->with('success', 'Data pembayaran berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus pembayaran dari database.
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
   $santri = Santri::where('wali_user_id', $user->id)->first();

    if (!$santri) {
        return redirect()->route('dashboard')->with('error', 'Santri tidak ditemukan untuk user login.');
    }

    $pembayarans = $santri->pembayaran()->latest()->get();

   return view('wali.pembayaran.index', ['pembayaran' => $pembayarans]);
}


    public function cetak($id)
{
    $pembayaran = Pembayaran::with('santri')->findOrFail($id);
    return view('admin.pembayaran.kwitansi', compact('pembayaran'));
}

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

namespace App\Helpers;

class Terbilang {
    public static function rupiah($angka) {
        $f = new \NumberFormatter("id", \NumberFormatter::SPELLOUT);
        return $f->format($angka);
    }

}

