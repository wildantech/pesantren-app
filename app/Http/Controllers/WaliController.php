<?php

namespace App\Http\Controllers;

use App\Models\Wali; // Import Model Wali
use App\Models\Santri; // Import Model Santri untuk relasi
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Pembayaran;


use Illuminate\Support\Facades\Auth;
class WaliController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua wali.
     */
    public function index()
    {
        // Mengambil semua data wali beserta relasi ke santri yang diasuh
        $walis = Wali::with('santri')->latest()->paginate(10);

        return view('admin.walis.index', compact('walis'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah wali baru.
     */
    public function create()
    {
        $santri = Santri::all(); // Mengambil semua data santri untuk dropdown
        return view('admin.walis.create', compact('santri'));
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data wali baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_wali' => 'required|string|max:255',
            'no_hp_wali' => 'required|string|unique:walis,no_hp_wali|max:15', // Tambahkan max:15 untuk panjang HP
            'email_wali' => 'nullable|email|max:255|unique:walis,email_wali',
            'alamat_wali' => 'required|string', // Pastikan ini alamat_wali, bukan alamat
            'hubungan_dengan_santri' => 'required|string|max:255',
            'santri_id' => 'required|exists:santri,id', // Harus merujuk ke ID santri yang valid
        ]);

        Wali::create($request->all());

        return redirect()->route('admin.walis.index')->with('success', 'Data wali berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     * Menampilkan detail wali tertentu.
     */
    public function show(Wali $wali)
    {
        // Pastikan relasi santri dimuat saat menampilkan detail
        $wali->load('santri');
        return view('admin.walis.show', compact('wali'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit wali tertentu.
     */
    public function edit(Wali $wali)
    {
        $santri = Santri::all();
        return view('admin.walis.edit', compact('wali', 'santri'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data wali di database.
     */
    public function update(Request $request, Wali $wali)
    {
        $request->validate([
            'nama_wali' => 'required|string|max:255',
            'no_hp_wali' => ['required', 'string', 'max:15', Rule::unique('walis')->ignore($wali->id, 'id')], // Tambahkan 'id' sebagai kolom primary key
            'email_wali' => ['nullable', 'email', 'max:255', Rule::unique('walis')->ignore($wali->id, 'id')], // Tambahkan 'id'
            'alamat_wali' => 'required|string', // Pastikan ini alamat_wali, bukan alamat
            'hubungan_dengan_santri' => 'required|string|max:255',
            'santri_id' => 'required|exists:santri,id',
        ]);

        $wali->update($request->all());

        return redirect()->route('admin.walis.index')->with('success', 'Data wali berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus wali dari database.
     */
    public function destroy(Wali $wali)
    {
        $wali->delete();

        return redirect()->route('admin.walis.index')->with('success', 'Data wali berhasil dihapus!');
    }


    public function infoAnak()
    {
        $santri = Auth::user()->wali->santri ?? null;
        return view('wali.info', compact('santri'));
    }

public function cekPembayaran()
{
    $user = auth()->user();

    $santriList = $user->santriWali;

    // Ambil pembayaran semua anak
    $pembayaran = Pembayaran::whereIn('santri_id', $santriList->pluck('id'))->get();

    return view('wali.pembayaran.index', compact('pembayaran'));
}

public function waliInfo()
{
    $santriList = auth()->user()->santriWali; // relasi hasMany
    return view('wali.santri.info', compact('santriList'));
}

    public function waliIndex()
{
    $user = auth()->user();
    $santri = $user->santri; // relasi dari model User
    $nilai = $santri ? $santri->nilai : collect(); // jika null, pakai collection kosong

    return view('wali.nilai.index', compact('nilai'));

}

public function lihatNilai()
{
    $user = auth()->user();
    $santriList = $user->santriWali;

    $nilai = \App\Models\Nilai::with(['santri', 'mataPelajaran'])
        ->whereIn('santri_id', $santriList->pluck('id'))
        ->latest()
        ->get();

    return view('wali.nilai.index', compact('nilai'));
}
    public function cekKehadiran()
    {
        $kehadiran = Auth::user()->wali->santri->kehadiran ?? collect();
        return view('wali.kehadiran', compact('kehadiran'));
    }

    public function ajukanPerizinan()
    {
        $santri = Auth::user()->wali->santri;
        return view('wali.perizinan', compact('santri'));
    }
}