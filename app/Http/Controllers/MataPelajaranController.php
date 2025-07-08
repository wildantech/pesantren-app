<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran; // Import Model MataPelajaran
use App\Models\Ustadz; // Import Model Ustadz, diperlukan jika ada ustadz_pengampu_id
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // Sudah ada, biarkan saja
use Illuminate\Support\Facades\DB; // Sudah ada, biarkan saja

class MataPelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua mata pelajaran.
     */
    public function index(Request $request) // Tambahkan Request $request untuk pencarian
    {
        $query = MataPelajaran::query();

        // Fitur pencarian
        if ($search = $request->query('search')) {
            $query->where('nama_mapel', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%');
        }

        $mataPelajaran = $query->latest()->paginate(10);
        $mataPelajaran->appends($request->query()); // Pertahankan query pencarian di paginasi

        return view('admin.mapel.index', compact('mataPelajaran'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah mata pelajaran baru.
     */
    public function create()
    {
        $ustadzList = Ustadz::orderBy('nama_lengkap')->get(); // Ambil daftar ustadz
        return view('admin.mapel.create', compact('ustadzList'));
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
            'ustadz_pengampu_id' => 'nullable|exists:ustadz,id', // Validasi ustadz_pengampu_id
            'is_hafalan_book' => 'boolean', // Validasi untuk checkbox
            'total_halaman_ayat_bait' => 'nullable|integer|min:0', // Validasi untuk kolom baru
        ]);

        try {
            MataPelajaran::create([
                'nama_mapel' => $request->nama_mapel,
                'deskripsi' => $request->deskripsi,
                'ustadz_pengampu_id' => $request->ustadz_pengampu_id,
                'is_hafalan_book' => $request->has('is_hafalan_book'), // Checkbox akan mengirim nilai jika dicentang
                'total_halaman_ayat_bait' => $request->total_halaman_ayat_bait,
            ]);
            return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan mata pelajaran: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     * Menampilkan detail mata pelajaran tertentu.
     */
    public function show(MataPelajaran $mapel)
    {
        // Parameter di route adalah 'mapel', jadi harus sesuai dengan variabel di sini
        $mapel->load('ustadzPengampu'); // Eager load relasi jika ada
        return view('admin.mapel.show', compact('mapel'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit mata pelajaran tertentu.
     */
    public function edit(MataPelajaran $mapel)
    {
        $ustadzList = Ustadz::orderBy('nama_lengkap')->get(); // Ambil daftar ustadz
        return view('admin.mapel.edit', compact('mapel', 'ustadzList'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data mata pelajaran di database.
     */
    public function update(Request $request, MataPelajaran $mapel) // Menggunakan $mapel sesuai dengan parameter route
    {
        $request->validate([
            'nama_mapel' => [
                'required',
                'string',
                'max:255',
                Rule::unique('mata_pelajaran', 'nama_mapel')->ignore($mapel->id), // Pastikan nama unik kecuali untuk dirinya sendiri
            ],
            'deskripsi' => 'nullable|string',
            'ustadz_pengampu_id' => 'nullable|exists:ustadz,id',
            'is_hafalan_book' => 'boolean',
            'total_halaman_ayat_bait' => 'nullable|integer|min:0',
        ]);

        try {
            $mapel->update([
                'nama_mapel' => $request->nama_mapel,
                'deskripsi' => $request->deskripsi,
                'ustadz_pengampu_id' => $request->ustadz_pengampu_id,
                'is_hafalan_book' => $request->has('is_hafalan_book'),
                'total_halaman_ayat_bait' => $request->total_halaman_ayat_bait,
            ]);
            return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui mata pelajaran: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus mata pelajaran dari database.
     */
    public function destroy(MataPelajaran $mapel) // Menggunakan $mapel sesuai dengan parameter route
    {
        try {
            $mapel->delete();
            return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus mata pelajaran: ' . $e->getMessage());
        }
    }

    // Metode waliIndex() telah dihapus dari controller ini karena tidak relevan dengan MataPelajaran.
    // Pastikan metode ini dipindahkan ke controller yang sesuai (misal: WaliController atau PenilaianController).
}
