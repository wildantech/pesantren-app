<?php

namespace App\Http\Controllers;

use App\Models\HafalanSantri;
use App\Models\Santri;
use App\Models\MataPelajaran;
use App\Models\Kelas;
use App\Models\Ustadz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HafalanSantriController extends Controller
{
    /**
     * Menampilkan daftar santri di kelas yang diampu ustadz untuk input hafalan.
     */
    public function index()
    {
        $user = Auth::user();
        $ustadz = Ustadz::where('user_id', $user->id)->first();

        if (!$ustadz || !$ustadz->kelasWali) {
            return redirect()->back()->with('error', 'Anda tidak terdaftar sebagai wali kelas untuk kelas manapun. Silakan hubungi administrator.');
        }

        $kelas = $ustadz->kelasWali;
        $santriInClass = Santri::where('kelas_id', $kelas->id)
                               ->with(['hafalanSantri.jenisHafalanMaster', 'hafalanSantri.lastUpdatedBy'])
                               ->orderBy('nama_lengkap')
                               ->get();

        $kitabHafalan = MataPelajaran::where('is_hafalan_book', true)->get();

        // UBAH BARIS INI:
        return view('ustadz.hafalan.santri.index', compact('santriInClass', 'kelas', 'kitabHafalan'));
    }

    /**
     * Menampilkan form untuk menginput/mengedit progress hafalan santri.
     */
    public function editProgress(Santri $santri)
    {
        $user = Auth::user();
        $ustadz = Ustadz::where('user_id', $user->id)->first();

        if (!$ustadz || !$ustadz->kelasWali || $santri->kelas_id !== $ustadz->kelasWali->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk mengelola hafalan santri ini.');
        }

        $kitabHafalan = MataPelajaran::where('is_hafalan_book', true)->get();
        $santriHafalan = HafalanSantri::where('santri_id', $santri->id)->get()->keyBy('jenis_hafalan_master_id');

        // UBAH BARIS INI (perhatikan typo 'progres' di nama file panjenengan):
        return view('ustadz.hafalan.santri.edit_progres', compact('santri', 'kitabHafalan', 'santriHafalan'));
        // SANGAT DISARANKAN: Ganti nama file 'edit_progres.blade.php' menjadi 'edit_progress.blade.php'
        // Lalu ubah baris di atas menjadi: return view('ustadz.hafalan.santri.edit_progress', ...);
    }

    /**
     * Menyimpan atau memperbarui progress hafalan santri.
     */
    public function storeUpdateProgress(Request $request, Santri $santri)
    {
        $user = Auth::user();
        $ustadz = Ustadz::where('user_id', $user->id)->first();

        if (!$ustadz || !$ustadz->kelasWali || $santri->kelas_id !== $ustadz->kelasWali->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk mengelola hafalan santri ini.');
        }

        $request->validate([
            'progress' => 'required|array',
            'progress.*.jenis_hafalan_master_id' => 'required|exists:mata_pelajaran,id',
            'progress.*.progress_point' => 'required|numeric|min:0',
            'progress.*.tanggal_setoran' => 'required|date',
        ]);

        foreach ($request->input('progress') as $data) {
            HafalanSantri::updateOrCreate(
                [
                    'santri_id' => $santri->id,
                    'jenis_hafalan_master_id' => $data['jenis_hafalan_master_id'],
                ],
                [
                    'progress_point' => $data['progress_point'],
                    'tanggal_setoran' => $data['tanggal_setoran'],
                    'last_updated_by_user_id' => $user->id,
                ]
            );
        }

        // UBAH BARIS INI:
        return redirect()->route('ustadz.hafalan_santri.index')->with('success', 'Progress hafalan ' . $santri->nama_lengkap . ' berhasil diperbarui!');
    }
}
