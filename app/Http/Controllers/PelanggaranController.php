<?php

namespace App\Http\Controllers;

use App\Models\Pelanggaran; // Import Model Pelanggaran
use App\Models\Santri;       // Import Model Santri
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class PelanggaranController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua data pelanggaran.
     */
    public function index()
    {
        $pelanggaran = Pelanggaran::with('santri')->latest()->paginate(10);

        return view('admin.pelanggaran.index', compact('pelanggaran'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah data pelanggaran baru.
     */
    public function create()
    {
        $user = Auth::user();
        $isKeamanan = $user->santri
            && $user->santri->kepengurusan()
                ->where('jabatan', 'Keamanan')
                ->exists();

        if (!$isKeamanan) {
            abort(403, 'Hanya santri keamanan yang boleh mencatat pelanggaran.');
        }

        $santriList = \App\Models\Santri::orderBy('nama_lengkap')->get();
        return view('santri.pelanggaran.create', compact('santriList'));
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data pelanggaran baru ke database.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $isKeamanan = $user->santri
            && $user->santri->kepengurusan()
                ->where('jabatan', 'Keamanan')
                ->exists();

        if (!$isKeamanan) {
            abort(403, 'Hanya santri keamanan yang boleh mencatat pelanggaran.');
        }

        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'tanggal_pelanggaran' => 'required|date',
            'jenis_pelanggaran' => 'required|in:Ringan,Sedang,Berat',
            'deskripsi_pelanggaran' => 'required|string',
            'poin_pelanggaran' => 'required|integer|min:0',
            'tindakan_disipliner' => 'nullable|string|max:255',
            // Hapus validasi ustadz_pencatat_id dari request
        ]);

        $data = $request->all();
        

        Pelanggaran::create([
            'santri_id' => $request->santri_id,
            'jenis_pelanggaran' => $request->jenis_pelanggaran,
            'deskripsi_pelanggaran' => $request->deskripsi_pelanggaran,
            'poin_pelanggaran' => $request->poin_pelanggaran,
            'tanggal_pelanggaran' => $request->tanggal_pelanggaran,
            'santri_pencatat_id' => Auth::user()->santri->id, // jika santri keamanan login
            'tindakan_disipliner' => $request->tindakan_disipliner,
        ]);

      return redirect()->route('santri.pelanggaran')->with('success', 'Data pelanggaran berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     * Menampilkan detail data pelanggaran tertentu.
     */
    public function show(Pelanggaran $pelanggaran)
    {
        $pelanggaran->load('santri');
        return view('santri.pelanggaran', compact('pelanggaran'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit data pelanggaran tertentu.
     */
    public function edit(Pelanggaran $pelanggaran)
    {
        $santri = \App\Models\Santri::all();
        $jenis_pelanggaran_options = ['Ringan', 'Sedang', 'Berat'];
        $ustadz = \App\Models\User::all(); // Pastikan ini ada

        return view('admin.pelanggaran.edit', compact('pelanggaran', 'santri', 'jenis_pelanggaran_options', 'ustadz'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data pelanggaran di database.
     */
    public function update(Request $request, Pelanggaran $pelanggaran)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'tanggal_pelanggaran' => 'required|date',
            'jenis_pelanggaran' => 'required|in:Ringan,Sedang,Berat',
            'deskripsi_pelanggaran' => 'required|string',
            'poin_pelanggaran' => 'required|integer|min:0',
            'tindakan_disipliner' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        // Jika ingin tetap tidak bisa diubah, jangan update ustadz_pencatat_id
        unset($data['ustadz_pencatat_id']);

        $pelanggaran->update($data);

        return redirect()->route('admin.pelanggaran.index')->with('success', 'Data pelanggaran berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus data pelanggaran dari database.
     */
    public function destroy(Pelanggaran $pelanggaran)
    {
        $pelanggaran->delete();

        return redirect()->route('admin.pelanggaran.index')->with('success', 'Data pelanggaran berhasil dihapus!');
    }

     /**
     * Menampilkan halaman untuk mencatat/melihat pelanggaran (untuk Ustadz).
     * @return \Illuminate\View\View
     */
    public function ustadzIndex()
    {
        // Contoh logika: Tampilkan daftar santri atau daftar pelanggaran yang perlu ditinjau ustadz.
        $santri = Santri::orderBy('nama_lengkap')->get();
        // $pelanggarans = Pelanggaran::where('ustadz_id', Auth::id())->get(); // Jika pelanggaran dicatat oleh ustadz tertentu

        $pelanggarans = []; // Data dummy
        $pelanggarans = collect($pelanggarans);
        return view('ustadz.pelanggaran.index', compact('santri', 'pelanggarans'));
    }

    /**
     * Menampilkan halaman pelanggaran pribadi untuk Santri.
     * @return \Illuminate\View\View
     */
    public function santriIndex()
    {
        // Contoh logika: Ambil daftar pelanggaran santri yang sedang login
        // $santri = Auth::user()->santri;
        // $pelanggaranPribadi = $santri ? $santri->pelanggaran : collect();

        $pelanggaranPribadi = []; // Data dummy
        return view('santri.pelanggaran.index', compact('pelanggaranPribadi'));
    }

    public function showPelanggaran()
{
    $santri = auth()->user()->santri;

    if (!$santri) {
        abort(403, 'Akses tidak sah');
    }

    $pelanggaran = $santri->pelanggaran()->latest('tanggal_pelanggaran')->get();

    return view('santri.pelanggaran', compact('pelanggaran'));
}

public function waliIndex()
{
    $wali = Auth::user()->wali;

    if (!$wali) {
        abort(403, 'Akses tidak sah sebagai wali.');
    }

    $santriDiasuh = Santri::where('wali_id', $wali->id)->get();

    $pelanggarans = Pelanggaran::whereIn('santri_id', $santriDiasuh->pluck('id'))
        ->with('santri')
        ->latest()
        ->get();

    return view('wali.pelanggaran.index', compact('pelanggarans'));
}
}

