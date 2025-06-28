<?php

namespace App\Http\Controllers;

use App\Models\Kelas; // Import Model Kelas
use App\Models\Ustadz; // Import Model Ustadz untuk relasi wali kelas
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua kelas.
     */
    public function index()
    {
        // Mengambil semua data kelas beserta relasi ke ustadz (wali kelas)
        $kelas = Kelas::with('ustadz')->latest()->paginate(10);

        return view('admin.kelas.index', compact('kelas'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah kelas baru.
     */
    public function create()
    {
        $ustadz = Ustadz::all(); // Mengambil semua data ustadz untuk dropdown wali kelas
        return view('admin.kelas.create', compact('ustadz'));
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data kelas baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255|unique:kelas,nama_kelas',
        
            'tahun_ajaran' => 'required|string|max:9', // Contoh: 2023/2024
            'mustahiq_id' => 'nullable|exists:ustadz,id', // Wali kelas bisa kosong, tapi jika diisi harus ID ustadz yang valid
            
        ]);

        Kelas::create($request->all());

        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     * Menampilkan detail kelas tertentu.
     */
    public function show(Kelas $kelas) // Variabel $kelas sesuai dengan nama resource default
    {
        return view('admin.kelas.show', compact('kelas'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit kelas tertentu.
     */
    public function edit(Kelas $kelas) // Variabel $kelas sesuai dengan nama resource default
    {
        $ustadz = Ustadz::all();
        return view('admin.kelas.edit', compact('kelas', 'ustadz'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data kelas di database.
     */
    public function update(Request $request, Kelas $kelas)
{
    $request->validate([
        'nama_kelas' => ['required', 'string', 'max:255', Rule::unique('kelas')->ignore($kelas->id)],
       
        'tahun_ajaran' => 'required|string|max:9',
        'mustahiq_id' => 'nullable|exists:ustadz,id',
        
    ]);

    $kelas->update($request->all());

    return redirect()->route('admin.kelas.index')->with('success', 'Data berhasil diperbarui!');
}


    /**
     * Remove the specified resource from storage.
     * Menghapus kelas dari database.
     */
    public function destroy(Kelas $kelas) // Variabel $kelas sesuai dengan nama resource default
    {
        // Opsional: Anda mungkin ingin menambahkan logika untuk memeriksa apakah ada santri yang masih terdaftar di kelas ini
        // sebelum menghapusnya, atau set santri_id di santri menjadi null.
        // Contoh:
        // if ($kelas->santri->count() > 0) {
        //     return redirect()->route('admin.kelas.index')->with('error', 'Tidak dapat menghapus kelas karena masih ada santri yang terdaftar.');
        // }

        $kelas->delete();

        return redirect()->route('admin.kelas.index')->with('success', 'Data kelas berhasil dihapus!');
    }
}
