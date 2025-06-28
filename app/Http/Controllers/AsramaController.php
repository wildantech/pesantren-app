<?php

namespace App\Http\Controllers;

use App\Models\Asrama; // Import Model Asrama
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AsramaController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua asrama.
     */
    public function index()
    {
        $asrama = Asrama::latest()->paginate(10);

        return view('admin.asrama.index', compact('asrama'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah asrama baru.
     */
    public function create()
    {
        return view('admin.asrama.create');
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data asrama baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_asrama' => 'required|string|max:255|unique:asrama,nama_asrama',
            'jenis_asrama' => 'required|in:Putra,Putri',
            'kapasitas' => 'required|integer|min:1',
            'lokasi' => 'nullable|string|max:255',
        ]);

        Asrama::create($request->all());

        return redirect()->route('admin.asrama.index')->with('success', 'Data asrama berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     * Menampilkan detail asrama tertentu.
     */
    public function show(Asrama $asrama)
    {
        return view('admin.asrama.show', compact('asrama'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit asrama tertentu.
     */
    public function edit(Asrama $asrama)
    {
        return view('admin.asrama.edit', compact('asrama'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data asrama di database.
     */
    public function update(Request $request, Asrama $asrama)
    {
        $request->validate([
            'nama_asrama' => ['required', 'string', 'max:255', Rule::unique('asrama')->ignore($asrama->id)],
            'jenis_asrama' => 'required|in:Putra,Putri',
            'kapasitas' => 'required|integer|min:1',
            'lokasi' => 'nullable|string|max:255',
        ]);

        $asrama->update($request->all());

        return redirect()->route('admin.asrama.index')->with('success', 'Data asrama berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus asrama dari database.
     */
    public function destroy(Asrama $asrama)
    {
        // Opsional: Anda mungkin ingin menambahkan logika untuk memeriksa apakah ada santri yang masih terdaftar di asrama ini
        // sebelum menghapusnya, atau set asrama_id di santri menjadi null.
        // Contoh:
        // if ($asrama->santri->count() > 0) {
        //     return redirect()->route('admin.asrama.index')->with('error', 'Tidak dapat menghapus asrama karena masih ada santri yang menempatinya.');
        // }

        $asrama->delete();

        return redirect()->route('admin.asrama.index')->with('success', 'Data asrama berhasil dihapus!');
    }
}