<?php

namespace App\Http\Controllers;

use App\Models\KontenInformasi;   // Import Model KontenInformasi
use App\Models\KategoriKonten;   // Import Model KategoriKonten
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Untuk upload/hapus gambar
use Illuminate\Support\Str;

class KontenInformasiController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua konten informasi.
     */
    public function index()
    {
        $kontenInformasi = KontenInformasi::with('kategoriKonten')->latest()->paginate(10);

        return view('admin.konten_informasi.index', compact('kontenInformasi'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah konten informasi baru.
     */
    public function create()
    {
        $kategoriKonten = KategoriKonten::orderBy('nama_kategori')->get();
        $penulis = \App\Models\User::all(); // Tambahkan ini

        return view('admin.konten_informasi.create', compact('kategoriKonten', 'penulis'));
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data konten informasi baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori_konten_id' => 'nullable|exists:kategori_konten,id',
            'judul' => 'required|string|max:255',
            'isi_konten' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Max 2MB
            'penulis' => 'nullable|string|max:255',
            'tanggal_publikasi' => 'nullable|date',
            'penulis_id' => 'required|exists:users,id',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->judul); // Tambahkan ini

        // Handle file upload
        if ($request->hasFile('gambar')) {
            $imageName = time().'.'.$request->gambar->extension();
            $request->gambar->storeAs('public/konten_informasi', $imageName);
            $data['gambar'] = 'konten_informasi/' . $imageName; // Simpan path relatif
        }

        KontenInformasi::create($data);

        return redirect()->route('admin.konten-informasi.index')->with('success', 'Konten informasi berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     * Menampilkan detail konten informasi tertentu.
     */
    public function show(KontenInformasi $kontenInformasi)
    {
        $kontenInformasi->load('kategoriKonten');
        return view('admin.konten_informasi.show', compact('kontenInformasi'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit konten informasi tertentu.
     */
    public function edit(KontenInformasi $kontenInformasi)
    {
        $kategoriKonten = KategoriKonten::all();
        $penulis = \App\Models\User::all(); // atau model user yang sesuai

        return view('admin.konten_informasi.edit', compact('kontenInformasi', 'kategoriKonten', 'penulis'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data konten informasi di database.
     */
    public function update(Request $request, KontenInformasi $kontenInformasi)
    {
        $request->validate([
            'kategori_konten_id' => 'nullable|exists:kategori_konten,id',
            'judul' => 'required|string|max:255',
            'isi_konten' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Max 2MB
            'penulis' => 'nullable|string|max:255',
            'tanggal_publikasi' => 'nullable|date',
            'penulis_id' => 'required|exists:users,id',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->judul); // Tambahkan ini

        // Handle file upload
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($kontenInformasi->gambar && Storage::exists('public/' . $kontenInformasi->gambar)) {
                Storage::delete('public/' . $kontenInformasi->gambar);
            }

            $imageName = time().'.'.$request->gambar->extension();
            $request->gambar->storeAs('public/konten_informasi', $imageName);
            $data['gambar'] = 'konten_informasi/' . $imageName;
        } else {
            // Jika tidak ada gambar baru diupload, tetap gunakan gambar lama
            unset($data['gambar']); // Pastikan 'gambar' tidak dihapus dari data jika tidak ada upload baru
        }

        $kontenInformasi->update($data);

        return redirect()->route('admin.konten-informasi.index')->with('success', 'Konten informasi berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus konten informasi dari database.
     */
    public function destroy(KontenInformasi $kontenInformasi)
    {
        // Hapus gambar terkait jika ada
        if ($kontenInformasi->gambar && Storage::exists('public/' . $kontenInformasi->gambar)) {
            Storage::delete('public/' . $kontenInformasi->gambar);
        }

        $kontenInformasi->delete();

        return redirect()->route('admin.konten-informasi.index')->with('success', 'Konten informasi berhasil dihapus!');
    }
}