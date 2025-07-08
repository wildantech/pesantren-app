<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Santri; // Diperlukan untuk daftar santri di kelas
use App\Models\MataPelajaran; // Diperlukan untuk daftar mata pelajaran/kitab
use App\Models\HafalanSantri; // Diperlukan untuk menyimpan data hafalan
use App\Models\Ustadz; // BARIS INI DITAMBAHKAN!
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB; // Jika masih diperlukan untuk query kompleks

use Carbon\Carbon; // Untuk mendapatkan tanggal saat ini

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua kelas.
     *
     * @return \Illuminate\Http\Response
     */
   public function index(Request $request)
{
    $query = Kelas::with('ustadz'); // 👉 ini yang penting

    if ($search = $request->query('search')) {
        $query->where('nama_kelas', 'like', '%' . $search . '%')
              ->orWhere('deskripsi', 'like', '%' . $search . '%');
    }

    $kelas = $query->latest()->paginate(10);
    $kelas->appends($request->query());

    return view('admin.kelas.index', compact('kelas'));
}

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk membuat kelas baru.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $ustadz = Ustadz::all(); // Mengambil semua data ustadz dari database

        // Baris dd($ustadz); yang Anda tambahkan sebelumnya akan dihilangkan
        // karena ini hanya untuk debugging dan tidak diperlukan di produksi.

        // Mengirim variabel 'ustadz' ke view
        return view('admin.kelas.create', compact('ustadz'));
    }
    /**
     * Store a newly created resource in storage.
     * Menyimpan kelas baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255|unique:kelas,nama_kelas',
            'deskripsi' => 'nullable|string',
        ]);

        try {
            Kelas::create($request->all());
            return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan kelas: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     * Menampilkan detail kelas tertentu.
     *
     * @param  \App\Models\Kelas  $kelas
     * @return \Illuminate\Http\Response
     */
    public function show(Kelas $kelas)
{
    $kelas->load(['santri', 'ustadz']); // pastikan relasi ke ustadz dimuat
    return view('admin.kelas.show', compact('kelas'));
}

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit kelas.
     *
     * @param  \App\Models\Kelas  $kelas
     * @return \Illuminate\Http\Response
     */
    public function edit(Kelas $kelas)
{
    $ustadz = Ustadz::all(); // atau bisa difilter sesuai kebutuhan
    return view('admin.kelas.edit', compact('kelas', 'ustadz'));
}

    /**
     * Update the specified resource in storage.
     * Memperbarui kelas di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Kelas  $kelas
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Kelas $kelas)
    {
        $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kelas', 'nama_kelas')->ignore($kelas->id),
            ],
            'deskripsi' => 'nullable|string',
        ]);

        try {
            $kelas->update($request->all());
            return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui kelas: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus kelas dari database.
     *
     * @param  \App\Models\Kelas  $kelas
     * @return \Illuminate\Http\Response
     */
    public function destroy(Kelas $kelas)
    {
        try {
            $kelas->delete();
            return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus kelas: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for setting up hafalan for a specific class and subject.
     * Menampilkan form untuk mengatur hafalan untuk kelas dan mata pelajaran tertentu.
     *
     * @param  \App\Models\Kelas  $kelas
     * @return \Illuminate\Http\Response
     */
     public function aturHafalanForm(Kelas $kelas)
    {
        $allMataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();
        $kelasMataPelajaranIds = $kelas->mataPelajaran()->pluck('mata_pelajaran.id')->toArray();

        return view('admin.kelas.atur_hafalan', compact('kelas', 'allMataPelajaran', 'kelasMataPelajaranIds'));
    }

    
    /**
     * Menyimpan konfigurasi mata pelajaran hafalan untuk kelas.
     */
    public function simpanHafalan(Request $request, Kelas $kelas)
    {
        $request->validate([
            'selected_mata_pelajaran_ids' => 'nullable|array',
            'selected_mata_pelajaran_ids.*' => 'exists:mata_pelajaran,id',
            'mata_pelajaran_data' => 'nullable|array',
            'mata_pelajaran_data.*.total_halaman_ayat_bait' => 'nullable|integer|min:0',
            'mata_pelajaran_data.*.unit_type' => 'nullable|string|max:50', // Tambahkan validasi untuk unit_type
        ]);

        // Sinkronkan mata pelajaran yang dipilih untuk kelas ini
        $kelas->mataPelajaran()->sync($request->input('selected_mata_pelajaran_ids', []));

        // Update properti is_hafalan_book dan total_target_units untuk setiap mata pelajaran
        if ($request->has('mata_pelajaran_data')) {
            foreach ($request->input('mata_pelajaran_data') as $mapelId => $data) {
                $mapel = MataPelajaran::find($mapelId);
                if ($mapel) {
                    $totalTargetUnits = $data['total_halaman_ayat_bait'] ?? null;
                    $unitType = $data['unit_type'] ?? null; // Ambil unit_type dari request

                    // Jika total_target_units diisi, set is_hafalan_book menjadi true
                    // Jika tidak diisi, set is_hafalan_book menjadi false
                    $isHafalanBook = !empty($totalTargetUnits) && $totalTargetUnits > 0;

                    $mapel->update([
                        'is_hafalan_book' => $isHafalanBook,
                        'total_target_units' => $totalTargetUnits,
                        'unit_type' => $unitType, // Simpan unit_type
                    ]);
                }
            }
        }

      
    
        // ... (kode panjenengan kagem nyimpen data) ...

        // Ganti 'admin.kelas.atur_hafalan' dados 'admin.kelas.atur_hafalan_form'
        return redirect()->route('admin.kelas.atur_hafalan_form', $kelas->id)->with('success', 'Konfigurasi kitab hafalan berhasil disimpan!');
    
    }
}
