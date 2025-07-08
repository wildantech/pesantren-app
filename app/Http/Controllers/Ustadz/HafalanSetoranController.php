<?php

namespace App\Http\Controllers\Ustadz;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Santri;
use App\Models\MataPelajaran;
use App\Models\SetoranHafalanSantri;
use App\Models\HafalanSantri;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class HafalanSetoranController extends Controller
{
    /**
     * Menampilkan form untuk input setoran hafalan.
     * Ustadz dapat memilih kelas, santri, dan mata pelajaran.
     * Jika ustadz adalah wali kelas, maka kelas akan otomatis terpilih.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = Auth::user(); // Ambil user yang sedang login
        $ustadz = $user->ustadz; // Coba ambil profil ustadz terkait

        $kelas = collect(); // Inisialisasi koleksi kosong
        $selectedKelasId = null;

        // Cek apakah ustadz yang login adalah wali kelas
        if ($ustadz && $ustadz->kelasWali) {
            $kelas->push($ustadz->kelasWali); // Tambahkan kelas yang diampu ke koleksi
            $selectedKelasId = $ustadz->kelasWali->id;
        } else {
            // Jika bukan wali kelas atau tidak terhubung ke kelas manapun, tampilkan semua kelas
            $kelas = Kelas::all();
        }

        $mataPelajaranHafalan = MataPelajaran::where('is_hafalan_book', true)->get();

        return view('ustadz.hafalan.input', compact('kelas', 'mataPelajaranHafalan', 'selectedKelasId'));
    }

    /**
     * Simpan setoran hafalan baru.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
 public function store(Request $request)
    {
        // Validasi data request
        $validatedData = $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'progress_point' => 'required|integer|min:0|max:100', // Pastikan iki cocog karo jinis data ing DB
            'tanggal_setoran' => 'required|date',
            // Kolom liyane sing ora ana ing DB (kelas_id, jenis_setoran, dll.) ora perlu divalidasi utawa dikirim
        ]);

        // Tambahake ID ustadz sing saiki login
        // Asumsi ustadz sing ngisi form wis login
        $validatedData['last_updated_by_ustadz_id'] = Auth::id(); // utawa Auth::user()->id;

        try {
            // Gawe entri anyar ing tabel hafalan_santri
            SetoranHafalanSantri::create($validatedData);

           return redirect()->route('hafalan.index')->with('success', 'Setoran hafalan kasil disimpen!');

        } catch (\Exception $e) {
            // Tangani error yen ana
            // Yen ana error, tetep bali menyang kaca sadurunge kanthi pesen error
            return redirect()->back()->with('error', 'Gagal nyimpen setoran hafalan: ' . $e->getMessage());
        }
    }

    public function showHafalanProgress($santri_id)
    {
        // dd('Reached showHafalanProgress for santri ID:', $santri_id); // Baris iki kudu muncul
        $santri = Santri::findOrFail($santri_id);
        $setoranHafalan = SetoranHafalanSantri::where('santri_id', $santri_id)
                                            ->orderBy('tanggal_setoran', 'desc')
                                            ->get();

        $totalHafalan = HafalanSantri::where('santri_id', $santri_id)
                                    ->sum('total_halaman_hafalan');

        return view('ustadz.santri.hafalan_progress', compact('santri', 'setoranHafalan', 'totalHafalan'));
    }
    /**
     * Ambil daftar santri berdasarkan ID kelas.
     * Digunakan untuk AJAX request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSantriByKelas(Request $request)
    {
        $kelasId = $request->input('kelas_id');
        $santri = Santri::where('kelas_id', $kelasId)->get(['id', 'nama_lengkap']);
        return response()->json($santri);
    }
}
