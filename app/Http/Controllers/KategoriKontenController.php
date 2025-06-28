<?php

namespace App\Http\Controllers;

use App\Models\KategoriKonten; // Import Model KategoriKonten
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class KategoriKontenController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua kategori konten.
     */
    public function index()
    {
        $kategoriKonten = KategoriKonten::latest()->paginate(10);

        return view('admin.kategori_konten.index', compact('kategoriKonten'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah kategori konten baru.
     */
    public function create()
    {
        return view('admin.kategori_konten.create');
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data kategori konten baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_konten,nama_kategori',
            'deskripsi' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->nama_kategori);

        KategoriKonten::create($data);

        return redirect()->route('admin.kategori-konten.index')->with('success', 'Kategori konten berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     * Menampilkan detail kategori konten tertentu.
     */
    public function show(KategoriKonten $kategoriKonten)
    {
        return view('admin.kategori_konten.show', compact('kategoriKonten'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit kategori konten tertentu.
     */
    public function edit(KategoriKonten $kategoriKonten)
    {
        return view('admin.kategori_konten.edit', compact('kategoriKonten'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data kategori konten di database.
     */
    public function update(Request $request, KategoriKonten $kategoriKonten)
    {
        $request->validate([
            'nama_kategori' => ['required', 'string', 'max:255', Rule::unique('kategori_konten')->ignore($kategoriKonten->id)],
            'deskripsi' => 'nullable|string',
        ]);

        $kategoriKonten->update($request->all());

        return redirect()->route('admin.kategori-konten.index')->with('success', 'Kategori konten berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus kategori konten dari database.
     */
    public function destroy(KategoriKonten $kategoriKonten)
    {
        // Opsional: Anda mungkin ingin menambahkan logika untuk memeriksa apakah ada Konten Informasi yang masih menggunakan kategori ini
        // sebelum menghapusnya, atau set kategori_konten_id di Konten Informasi menjadi null.
        // Contoh:
        // if ($kategoriKonten->kontenInformasi->count() > 0) {
        //     return redirect()->route('admin.kategori-konten.index')->with('error', 'Tidak dapat menghapus kategori karena masih ada konten informasi yang menggunakannya.');
        // }

        $kategoriKonten->delete();

        return redirect()->route('admin.kategori-konten.index')->with('success', 'Kategori konten berhasil dihapus!');
    }
}