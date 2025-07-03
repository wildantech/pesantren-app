<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Santri;
use App\Models\MataPelajaran;
use App\Models\Ustadz;
use App\Models\JadwalPelajaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Wali; // Pastikan model Wali sudah ada
use Illuminate\Support\Facades\DB;

class NilaiController extends Controller
{
    /**
     * Display a listing of the resource (for Admin).
     */
    public function index()
    {
        $nilai = Nilai::with(['santri', 'mataPelajaran'])->latest()->paginate(10);
        return view('admin.nilai.index', compact('nilai'));
    }

    /**
     * Show the form for creating a new resource (for Admin).
     */
    public function create()
    {
        $santri = Santri::all();
        $mataPelajaran = MataPelajaran::all();
        return view('admin.nilai.create', compact('santri', 'mataPelajaran'));
    }

    /**
     * Store a newly created resource in storage (for Admin).
     */
    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'nilai_hafalan' => 'nullable|numeric|min:0|max:100',
            'nilai_pembacaan' => 'nullable|numeric|min:0|max:100',
            'nilai_pemahaman' => 'nullable|numeric|min:0|max:100',
            'semester' => 'required|integer|min:1|max:2',
            'tahun_ajaran' => 'required|string|max:9',
            'catatan_ustadz' => 'nullable|string|max:255',
        ]);

        Nilai::create([
            'santri_id' => $request->santri_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'nilai_hafalan' => $request->nilai_hafalan,
            'nilai_pembacaan' => $request->nilai_pembacaan,
            'nilai_pemahaman' => $request->nilai_pemahaman,
            'semester' => $request->semester,
            'tahun_ajaran' => $request->tahun_ajaran,
            'catatan_ustadz' => $request->catatan_ustadz,
            'ustadz_pencatat_id' => Auth::check() ? Auth::user()->id : null, // Pastikan user login
        ]);

        return redirect()->route('admin.nilai.index')->with('success', 'Nilai berhasil ditambahkan!');
    }

    /**
     * Display the specified resource (for Admin).
     */
    public function show(Nilai $nilai)
    {
        $nilai->load(['santri', 'mataPelajaran']);
        return view('admin.nilai.show', compact('nilai'));
    }

    /**
     * Show the form for editing the specified resource (for Admin).
     */
    public function edit(Nilai $nilai)
    {
        $santri = Santri::all();
        $mataPelajaran = MataPelajaran::all();
        return view('admin.nilai.edit', compact('nilai', 'santri', 'mataPelajaran'));
    }

    /**
     * Update the specified resource in storage (for Admin).
     */
    public function update(Request $request, Nilai $nilai)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'nilai_hafalan' => 'nullable|numeric|min:0|max:100',
            'nilai_pembacaan' => 'nullable|numeric|min:0|max:100',
            'nilai_pemahaman' => 'nullable|numeric|min:0|max:100',
            'semester' => 'required|integer|min:1|max:2',
            'tahun_ajaran' => 'required|string|max:9',
            'catatan_ustadz' => 'nullable|string|max:255',
        ]);

        $nilai->update([
            'nilai_hafalan' => $request->nilai_hafalan,
            'nilai_pembacaan' => $request->nilai_pembacaan,
            'nilai_pemahaman' => $request->nilai_pemahaman,
            'semester' => $request->semester,
            'tahun_ajaran' => $request->tahun_ajaran,
            'catatan_ustadz' => $request->catatan_ustadz,
            // 'ustadz_pencatat_id' => Auth::user()->id, // kalau mau update pencatatnya juga
        ]);

        return redirect()->route('admin.nilai.index')->with('success', 'Nilai berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage (for Admin).
     */
    public function destroy(Nilai $nilai)
    {
        $nilai->delete();
        return redirect()->route('admin.nilai.index')->with('success', 'Nilai berhasil dihapus!');
    }

    /**
     * Menampilkan daftar mata pelajaran yang diajarkan oleh Ustadz yang sedang login untuk penilaian.
     */
    public function ustadzIndex()
    {
        $user = Auth::user();
        $ustadz = Ustadz::where('user_id', $user->id)->first();

        if (!$ustadz) {
            return redirect()->back()->with('error', 'Profil Ustadz tidak ditemukan.');
        }

        // Ambil semua mata pelajaran yang diajarkan oleh ustadz ini melalui jadwal pelajaran
        $mataPelajaranDiajar = MataPelajaran::whereHas('jadwalPelajaran', function($query) use ($ustadz) {
            $query->where('ustadz_id', $ustadz->id);
        })
        ->orderBy('nama_mapel')
        ->get();

        return view('ustadz.nilai.index', compact('mataPelajaranDiajar', 'ustadz'));
    }

    /**
     * Menampilkan form untuk input/edit nilai santri berdasarkan mata pelajaran yang dipilih oleh Ustadz.
     */
    public function inputNilaiByMapel(MataPelajaran $mapel) // Menerima objek MataPelajaran melalui Route Model Binding
    {
        $user = Auth::user();
        $ustadz = Ustadz::where('user_id', $user->id)->first();

        if (!$ustadz) {
            return redirect()->back()->with('error', 'Profil Ustadz tidak ditemukan.');
        }

        // Pastikan ustadz ini memang mengajar mata pelajaran ini
        $isTeachingThisMapel = JadwalPelajaran::where('ustadz_id', $ustadz->id)
                                             ->where('mata_pelajaran_id', $mapel->id)
                                             ->exists();

        if (!$isTeachingThisMapel) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk menginput nilai mata pelajaran ini.');
        }

        // Tentukan tahun ajaran dan semester saat ini/aktif
        $currentYear = Carbon::now()->year;
        $nextYear = $currentYear + 1;
        $currentTahunAjaran = $currentYear . '/' . $nextYear;

        $currentMonth = Carbon::now()->month;
        // Asumsi: Semester 1 (Juli-Desember), Semester 2 (Januari-Juni)
        $currentSemester = ($currentMonth >= 7 && $currentMonth <= 12) ? 1 : 2;

        // Ambil semua santri yang terdaftar di kelas-kelas yang diajar mata pelajaran ini
        $santri = Santri::whereHas('kelas.jadwalPelajaran', function($query) use ($mapel) {
            $query->where('mata_pelajaran_id', $mapel->id);
        })
        ->with('kelas')
        ->orderBy('nama_lengkap')
        ->get();

        // Ambil nilai yang sudah ada untuk santri-santri ini, difilter berdasarkan mapel, tahun, dan semester aktif
        // Sekarang, hanya ada SATU record Nilai per santri-mapel-semester-tahun_ajaran
        $existingNilai = Nilai::whereIn('santri_id', $santri->pluck('id'))
                              ->where('mata_pelajaran_id', $mapel->id)
                              ->where('tahun_ajaran', $currentTahunAjaran)
                              ->where('semester', $currentSemester)
                              ->get()
                              ->keyBy('santri_id'); // Kunci berdasarkan santri_id untuk akses mudah

        return view('ustadz.nilai.input_nilai_by_mapel', compact(
            'mapel',
            'santri',
            'currentTahunAjaran',
            'currentSemester',
            'existingNilai'
        ));
    }


    /**
     * Store or Update nilai dari Ustadz.
     * Menerima array nilai untuk beberapa santri/kolom nilai sekaligus untuk satu mata pelajaran.
     */
    public function storeUstadzNilai(Request $request)
    {
        // dd($request->all()); // Debugging: Uncomment untuk melihat data yang dikirim

        $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'current_tahun_ajaran' => 'required|string|max:9',
            'current_semester' => 'required|integer|min:1|max:2',
            'nilai_santri' => 'nullable|array', // Nama input array di form
            'nilai_santri.*.nilai_hafalan' => 'nullable|numeric|min:0|max:100',
            'nilai_santri.*.nilai_pembacaan' => 'nullable|numeric|min:0|max:100',
            'nilai_santri.*.nilai_pemahaman' => 'nullable|numeric|min:0|max:100',
            'nilai_santri.*.catatan_ustadz' => 'nullable|string|max:1000',
        ]);

        $mapelId = $request->mata_pelajaran_id;
        $currentTahunAjaran = $request->current_tahun_ajaran;
        $currentSemester = $request->current_semester;

        if ($request->has('nilai_santri') && is_array($request->nilai_santri)) {
            foreach ($request->nilai_santri as $santriId => $data) {
                // Periksa apakah ada nilai atau catatan yang diisi untuk santri ini
                $hasData = ($data['nilai_hafalan'] !== null && $data['nilai_hafalan'] !== '') ||
                           ($data['nilai_pembacaan'] !== null && $data['nilai_pembacaan'] !== '') ||
                           ($data['nilai_pemahaman'] !== null && $data['nilai_pemahaman'] !== '') ||
                           ($data['catatan_ustadz'] !== null && $data['catatan_ustadz'] !== '');

                if ($hasData) {
                    Nilai::updateOrCreate(
                        [
                            'santri_id' => $santriId,
                            'mata_pelajaran_id' => $mapelId,
                            'semester' => $currentSemester,
                            'tahun_ajaran' => $currentTahunAjaran,
                        ],
                        [
                            'nilai_hafalan' => ($data['nilai_hafalan'] !== null && $data['nilai_hafalan'] !== '') ? $data['nilai_hafalan'] : null,
                            'nilai_pembacaan' => ($data['nilai_pembacaan'] !== null && $data['nilai_pembacaan'] !== '') ? $data['nilai_pembacaan'] : null,
                            'nilai_pemahaman' => ($data['nilai_pemahaman'] !== null && $data['nilai_pemahaman'] !== '') ? $data['nilai_pemahaman'] : null,
                            'catatan_ustadz' => ($data['catatan_ustadz'] !== null && $data['catatan_ustadz'] !== '') ? $data['catatan_ustadz'] : null,
                            'nilai' => null, // Set nilai umum menjadi null karena sudah ada nilai spesifik
                        ]
                    );
                } else {
                    // Jika semua kolom nilai dan catatan untuk santri ini dikosongkan/tidak diisi,
                    // hapus entri yang ada di database untuk santri, mapel, semester, tahun ajaran ini.
                    Nilai::where('santri_id', $santriId)
                         ->where('mata_pelajaran_id', $mapelId)
                         ->where('semester', $currentSemester)
                         ->where('tahun_ajaran', $currentTahunAjaran)
                         ->delete();
                }
            }
        }

        return redirect()->route('ustadz.nilai.index')->with('success', 'Nilai santri berhasil disimpan/diperbarui!');
    }

    /**
     * Menampilkan halaman nilai pribadi untuk Santri.
     */
    public function santriIndex()
    {
        $user = Auth::user();
        $santri = \App\Models\Santri::where('user_id', $user->id)->first();

        if (!$santri) {
            return redirect()->route('dashboard')->with('error', 'Santri tidak ditemukan.');
        }

        // Ambil nilai dengan relasi mata pelajaran (nama_mapel)
        $nilais = \App\Models\Nilai::with('mataPelajaran') // Mengubah variabel menjadi $nilais (plural)
            ->where('santri_id', $santri->id)
            ->orderByDesc('tahun_ajaran')
            ->orderByDesc('semester')
            ->get();

        return view('santri.nilai', compact('nilais', 'santri')); // Mengirimkan $nilais (plural)
    }

    /**
     * Metode untuk Wali Santri melihat nilai anak.
     */
    public function waliIndex()
    {
        $user = Auth::user();

        // 1. Cari record Wali yang terkait dengan user yang sedang login
        $wali = Wali::where('user_id', $user->id)->first();

        // dd('DEBUG Wali object:', $wali); // DEBUG: Cek apakah objek Wali ditemukan

        if (!$wali) {
            return redirect()->back()->with('error', 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.');
        }

        // 2. Cari santri yang terkait dengan Wali ini
        // Asumsi satu wali hanya punya satu santri untuk saat ini.
        // Jika satu wali bisa punya banyak santri, gunakan ->get() dan loop di view.
        $santri = Santri::where('wali_id', $wali->id)->first();

        // dd('DEBUG Santri object:', $santri); // DEBUG: Cek apakah objek Santri ditemukan

        if (!$santri) {
            return redirect()->back()->with('error', 'Data santri anak tidak ditemukan untuk akun wali ini. Pastikan NISN anak sudah terdaftar dan terhubung dengan akun wali Anda.');
        }

        // Mengambil nilai dengan kolom nilai spesifik
        $nilai = Nilai::where('santri_id', $santri->id)
                      ->with('mataPelajaran')
                      ->orderBy('tahun_ajaran', 'desc')
                      ->orderBy('semester', 'desc')
                      ->get();

        // dd('DEBUG Nilai data:', $nilai->toArray()); // DEBUG: Cek data nilai yang diambil

        // Mengubah view path ke yang lebih konsisten: wali.nilai.index
        return view('wali.nilai.index', compact('nilai', 'santri')); // Kirim juga objek santri ke view
    }
}
