<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran; // Import Model MataPelajaran
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class MataPelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua mata pelajaran.
     */
    public function index()
    {
        $mataPelajaran = MataPelajaran::latest()->paginate(10);

        return view('admin.mapel.index', compact('mataPelajaran'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah mata pelajaran baru.
     */
    public function create()
    {
        return view('admin.mapel.create');
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data mata pelajaran baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:255|unique:mata_pelajaran,nama_mapel',
            'deskripsi' => 'nullable|string',
        ]);

        MataPelajaran::create($request->all());

        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     * Menampilkan detail mata pelajaran tertentu.
     */
    public function show(MataPelajaran $mapel)
    {
        // Parameter di route adalah 'mapel', jadi harus sesuai dengan variabel di sini
        return view('admin.mapel.show', compact('mapel'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit mata pelajaran tertentu.
     */
    public function edit(MataPelajaran $mapel)
    {
        return view('admin.mapel.edit', compact('mapel'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data mata pelajaran di database.
     */
    public function waliIndex()
{
    $user = auth()->user();

    // Ambil satu santri milik wali
    $santri = DB::table('santris')->where('wali_user_id', $user->id)->first();

    if (!$santri) {
        return redirect()->back()->with('error', 'Santri tidak ditemukan.');
    }

    // Ambil semua penilaian santri
    $penilaians = DB::table('penilaians')
        ->join('mata_pelajarans', 'penilaians.mata_pelajaran_id', '=', 'mata_pelajarans.id')
        ->where('penilaians.santri_id', $santri->id)
        ->orderByDesc('penilaians.tahun_ajaran')
        ->orderByDesc('penilaians.semester')
        ->select(
            'mata_pelajarans.nama as nama_mapel',
            'penilaians.nilai_hafalan',
            'penilaians.nilai_pembacaan',
            'penilaians.nilai_pemahaman',
            'penilaians.catatan_ustadz',
            'penilaians.tahun_ajaran',
            'penilaians.semester',
            'penilaians.created_at'
        )
        ->get();

    return view('wali.penilaian.index', compact('penilaians', 'santri'));
}

}