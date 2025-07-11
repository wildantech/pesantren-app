<?php

namespace App\Http\Controllers; // Namespace diubah menjadi App\Http\Controllers

use App\Models\KontenInformasi;   // Import Model KontenInformasi
use App\Models\KategoriKonten;    // Import Model KategoriKonten
use App\Models\User;              // Import Model User untuk penulis
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Untuk upload/hapus gambar
use Illuminate\Support\Str;        // Untuk membuat slug
use Carbon\Carbon;                 // Untuk tanggal publikasi

class KontenInformasiController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua konten informasi (untuk admin).
     */
    public function index()
    {
        $kontenInformasi = KontenInformasi::with('kategoriKonten', 'penulis')->latest()->paginate(10); // Muat relasi penulis
        return view('admin.konten_informasi.index', compact('kontenInformasi'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah konten informasi baru.
     */
    public function create()
    {
        $kategoriKonten = KategoriKonten::orderBy('nama_kategori')->get();
        // Ambil pengguna yang memiliki peran 'admin' atau 'ustadz' sebagai penulis
        $penulis = User::whereHas('roles', function($query) {
            $query->whereIn('name', ['admin', 'ustadz']);
        })->get();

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
            'penulis_id' => 'required|exists:users,id', // Hanya penulis_id yang diperlukan
            'tanggal_publikasi' => 'nullable|date',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->judul); // Tambahkan slug

        // Handle file upload
        if ($request->hasFile('gambar')) {
            $imageName = time().'.'.$request->gambar->extension();
            $request->gambar->storeAs('public/konten_informasi', $imageName);
            $data['gambar'] = 'konten_informasi/' . $imageName; // Simpan path relatif
        }

        // Jika tanggal publikasi tidak diisi, gunakan tanggal hari ini
        if (empty($data['tanggal_publikasi'])) {
            $data['tanggal_publikasi'] = Carbon::now();
        }

        KontenInformasi::create($data);

        return redirect()->route('admin.konten-informasi.index')->with('success', 'Konten informasi berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     * Menampilkan detail konten informasi tertentu (untuk admin).
     */
    public function show(KontenInformasi $kontenInformasi)
    {
        $kontenInformasi->load('kategoriKonten', 'penulis'); // Muat relasi penulis juga
        return view('admin.konten_informasi.show', compact('kontenInformasi'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit konten informasi tertentu.
     */
    public function edit(KontenInformasi $kontenInformasi)
    {
        $kategoriKonten = KategoriKonten::all();
        // Ambil pengguna yang memiliki peran 'admin' atau 'ustadz' sebagai penulis
        $penulis = User::whereHas('roles', function($query) {
            $query->whereIn('name', ['admin', 'ustadz']);
        })->get();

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
            'penulis_id' => 'required|exists:users,id', // Hanya penulis_id yang diperlukan
            'tanggal_publikasi' => 'nullable|date',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->judul); // Tambahkan slug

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
            // Jika tidak ada gambar baru diupload, pastikan gambar lama tidak terhapus dari data
            unset($data['gambar']);
        }

        // Jika tanggal publikasi tidak diisi, gunakan tanggal hari ini (jika sebelumnya kosong)
        if (empty($data['tanggal_publikasi']) && empty($kontenInformasi->tanggal_publikasi)) {
            $data['tanggal_publikasi'] = Carbon::now();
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

    /**
     * Menampilkan halaman selamat datang dengan konten informasi terbaru.
     * Metode ini akan digunakan untuk rute utama '/'.
     *
     * @return \Illuminate\View\View
     */
    public function showWelcomePage()
    {
        
        // Ambil 3 konten informasi terbaru, urutkan berdasarkan tanggal publikasi (atau created_at)
        // dan muat relasi penulis (user)
        $latestKonten = KontenInformasi::with('penulis')
                                        ->orderBy('tanggal_publikasi', 'desc') // Urutkan berdasarkan tanggal publikasi
                                        ->limit(3) // Ambil 3 item terbaru
                                        ->get();

        return view('welcome', compact('latestKonten'));
    }

    /**
     * Menampilkan detail satu konten informasi untuk publik.
     *
     * @param  \App\Models\KontenInformasi  $kontenInformasi
     * @return \Illuminate\View\View
     */
    public function showPublic(KontenInformasi $kontenInformasi)
    {
        $kontenInformasi->load('kategoriKonten', 'penulis');
        return view('public.konten-informasi.show', compact('kontenInformasi'));
    }
}
