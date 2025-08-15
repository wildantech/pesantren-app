<?php

namespace App\Http\Controllers\Api; // PASTIKAN NAMESPACE INI BENAR

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalPelajaran; // Pastikan model ini diimpor

class JadwalPelajaranController extends Controller // PASTIKAN NAMA KELAS INI BENAR
{
    /**
     * Menampilkan daftar semua jadwal pelajaran.
     */
    public function index()
    {
        $jadwal = JadwalPelajaran::with(['kelas', 'mataPelajaran', 'ustadz'])->get();
        return response()->json($jadwal);
    }

    /**
     * Menyimpan jadwal pelajaran baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mapel_id' => 'required|exists:mata_pelajarans,id',
            'ustadz_id' => 'required|exists:ustadzs,id',
            'hari' => 'required|string|max:255',
            'jam_mulai' => 'required|date_format:H:i:s',
            'jam_selesai' => 'required|date_format:H:i:s|after:jam_mulai',
            'ruangan' => 'nullable|string|max:255',
        ]);

        $jadwal = JadwalPelajaran::create($request->all());
        return response()->json($jadwal, 201);
    }

    /**
     * Menampilkan detail jadwal pelajaran tertentu.
     */
    public function show(JadwalPelajaran $jadwalPelajaran)
    {
        return response()->json($jadwalPelajaran->load(['kelas', 'mataPelajaran', 'ustadz']));
    }

    /**
     * Memperbarui data jadwal pelajaran tertentu.
     */
    public function update(Request $request, JadwalPelajaran $jadwalPelajaran)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mapel_id' => 'required|exists:mata_pelajarans,id',
            'ustadz_id' => 'required|exists:ustadzs,id',
            'hari' => 'required|string|max:255',
            'jam_mulai' => 'required|date_format:H:i:s',
            'jam_selesai' => 'required|date_format:H:i:s|after:jam_mulai',
            'ruangan' => 'nullable|string|max:255',
        ]);

        $jadwalPelajaran->update($request->all());
        return response()->json($jadwalPelajaran);
    }

    /**
     * Menghapus jadwal pelajaran tertentu.
     */
    public function destroy(JadwalPelajaran $jadwalPelajaran)
    {
        $jadwalPelajaran->delete();
        return response()->json(null, 204);
    }

    /**
     * Menampilkan jadwal pelajaran untuk ustadz yang sedang login.
     * Metode ini juga ada di UstadzController, ini adalah versi API resource.
     */
    public function ustadzIndex(Request $request)
    {
        $ustadz = $request->user()->ustadz;
        if (!$ustadz) {
            return response()->json(['message' => 'Data ustadz tidak ditemukan.'], 404);
        }

        $jadwal = JadwalPelajaran::where('ustadz_id', $ustadz->id)
                                ->with(['kelas', 'mataPelajaran'])
                                ->orderBy('hari')
                                ->orderBy('jam_mulai')
                                ->get();

        return response()->json($jadwal);
    }
}
