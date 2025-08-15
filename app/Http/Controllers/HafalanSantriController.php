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
     * Tampilkan daftar santri di kelas yang diampu ustadz untuk input hafalan.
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
            ->with(['hafalanSantri.jenisHafalanMaster', 'hafalanSantri.lastUpdatedByUstadz'])
            ->orderBy('nama_lengkap')
            ->get();

        $kitabHafalan = MataPelajaran::where('is_hafalan_book', true)->get();

        return view('ustadz.hafalan.santri.index', compact('santriInClass', 'kelas', 'kitabHafalan'));
    }

    /**
     * Tampilkan form input/edit progress hafalan santri.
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

        $hafalanSantri = HafalanSantri::where('santri_id', $santri->id)
            ->with('jenisHafalanMaster')
            ->get();

        $chartData = $hafalanSantri->map(function($hafalan) {
            $target = $hafalan->jenisHafalanMaster->target_point ?? 0;
            $progress = $hafalan->progress_point ?? 0;
            $percentage = $target > 0 ? ($progress / $target) * 100 : 0;
            return [
                'nama_kitab' => $hafalan->jenisHafalanMaster->nama_mapel ?? '-',
                'progress_point' => $progress,
                'total_target_units' => $target,
                'unit_type' => $hafalan->jenisHafalanMaster->unit_type ?? 'Bait',
                'percentage' => $percentage,
            ];
        });

        return view('ustadz.hafalan.santri.edit_progress', compact('santri', 'kitabHafalan', 'santriHafalan', 'chartData'));
    }

    /**
     * Shortcut edit by id.
     */
    public function edit($id)
    {
        $santri = Santri::findOrFail($id);
        return $this->editProgress($santri);
    }

    /**
     * Simpan atau update progress hafalan santri.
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
            \Log::info('Update Hafalan:', $data);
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

        return redirect()->route('ustadz.hafalan_santri.index')->with('success', 'Progress hafalan ' . $santri->nama_lengkap . ' berhasil diperbarui!');
    }
}
