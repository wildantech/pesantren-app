<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Santri;
use App\Models\MataPelajaran;
use App\Models\Nilai; // Asumsi model Nilai
use App\Models\Ustadz;
use App\Models\JadwalPelajaran; // Pastikan ini diimpor
use App\Models\Wali; // Pastikan ini diimpor
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Http\Resources\NilaiResource; // Pastikan resource di-import

class NilaiController extends Controller
{
    /**
     * Menampilkan daftar nilai (untuk Admin).
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        $nilais = Nilai::with(['santri', 'mataPelajaran', 'ustadzPencatat'])->latest()->paginate(10);
        return NilaiResource::collection($nilais);
    }

    /**
     * Menyimpan nilai baru (untuk Admin).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'santri_id' => 'required|exists:santri,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'nilai_hafalan' => 'nullable|numeric|min:0|max:100',
            'nilai_pembacaan' => 'nullable|numeric|min:0|max:100',
            'nilai_pemahaman' => 'nullable|numeric|min:0|max:100',
            'semester' => 'required|string|max:255',
            'tahun_ajaran' => 'required|string|max:255',
            'catatan_ustadz' => 'nullable|string',
            'ustadz_pencatat_id' => 'required|exists:ustadz,id', // Sebaiknya required untuk admin
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $nilai = Nilai::create($request->all());
            return response()->json(['message' => 'Nilai berhasil ditambahkan.', 'data' => new NilaiResource($nilai)], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan saat menambahkan nilai: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Menampilkan detail nilai tunggal (untuk Admin).
     *
     * @param  string  $id
     * @return \Illuminate\Http\JsonResponse|\App\Http\Resources\NilaiResource
     */
    public function show(string $id)
    {
        $nilai = Nilai::with(['santri', 'mataPelajaran', 'ustadzPencatat'])->find($id);
        if (!$nilai) {
            return response()->json(['message' => 'Nilai tidak ditemukan.'], 404);
        }
        return new NilaiResource($nilai);
    }

    /**
     * Memperbarui nilai yang sudah ada (untuk Admin).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, string $id)
    {
        $nilai = Nilai::find($id);
        if (!$nilai) {
            return response()->json(['message' => 'Nilai tidak ditemukan.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'santri_id' => 'required|exists:santri,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'nilai_hafalan' => 'nullable|numeric|min:0|max:100',
            'nilai_pembacaan' => 'nullable|numeric|min:0|max:100',
            'nilai_pemahaman' => 'nullable|numeric|min:0|max:100',
            'semester' => 'required|string|max:255',
            'tahun_ajaran' => 'required|string|max:255',
            'catatan_ustadz' => 'nullable|string',
            'ustadz_pencatat_id' => 'required|exists:ustadz,id', // Sebaiknya required untuk admin
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $nilai->update($request->all());
            return response()->json(['message' => 'Nilai berhasil diperbarui.', 'data' => new NilaiResource($nilai)]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan saat memperbarui nilai: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Menghapus nilai (untuk Admin).
     *
     * @param  string  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(string $id)
    {
        $nilai = Nilai::find($id);
        if (!$nilai) {
            return response()->json(['message' => 'Nilai tidak ditemukan.'], 404);
        }
        try {
            $nilai->delete();
            return response()->json(['message' => 'Nilai berhasil dihapus.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan saat menghapus nilai: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Menampilkan daftar nilai untuk Ustadz berdasarkan mata pelajaran yang diajar.
     * Endpoint: GET /api/ustadz/nilai
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function ustadzIndex(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Ustadz')) {
            return response()->json(['message' => 'Unauthorized. Ustadz access required.'], 403);
        }

        $ustadz = $user->ustadz ?? Ustadz::find($user->related_entity_id);

        if (!$ustadz) {
            return response()->json(['message' => 'Data ustadz tidak ditemukan untuk akun ini.'], 404);
        }

        $mataPelajaranIds = JadwalPelajaran::where('ustadz_id', $ustadz->id)
            ->pluck('mata_pelajaran_id')
            ->unique();

        if ($mataPelajaranIds->isEmpty()) {
            return response()->json(['message' => 'Ustadz ini tidak mengajar mata pelajaran apapun.'], 200);
        }

        $nilais = Nilai::whereIn('mata_pelajaran_id', $mataPelajaranIds)
            ->with(['santri', 'mataPelajaran', 'ustadzPencatat'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return NilaiResource::collection($nilais);
    }

    /**
     * Dapatkan daftar mata pelajaran yang diampu ustadz.
     * Endpoint: GET /api/ustadz/mata-pelajaran
     * Ini adalah endpoint untuk PilihMataPelajaranScreen
     */
    public function getMataPelajaranUstadz(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('Ustadz')) {
            return response()->json(['message' => 'Tidak diizinkan. Akses Ustadz diperlukan.'], 403);
        }

        $ustadz = $user->ustadz ?? Ustadz::find($user->related_entity_id);
        if (!$ustadz) {
            return response()->json(['message' => 'Data ustadz tidak ditemukan.'], 404);
        }

        // Ambil mata pelajaran yang diajar oleh ustadz ini melalui jadwal pelajaran
        $mataPelajaran = MataPelajaran::whereHas('jadwalPelajaran', function ($query) use ($ustadz) {
                                        $query->where('ustadz_id', $ustadz->id);
                                    })
                                    ->distinct() // Pastikan hanya satu entri per mapel
                                    ->orderBy('nama_mapel')
                                    ->get(['id', 'nama_mapel']); // Hanya ambil ID dan nama_mapel

        return response()->json([
            'message' => 'Daftar mata pelajaran berhasil dimuat.',
            'data' => $mataPelajaran,
        ]);
    }

    /**
     * Mengambil data untuk form input nilai berdasarkan mata pelajaran.
     * Endpoint: GET /api/ustadz/nilai/input/{mapel}
     *
     * @param  \App\Models\MataPelajaran  $mapel // Route Model Binding
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function inputNilaiByMapel(MataPelajaran $mapel, Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Ustadz')) {
            return response()->json(['message' => 'Unauthorized. Ustadz access required.'], 403);
        }

        $ustadz = $user->ustadz ?? Ustadz::find($user->related_entity_id);

        if (!$ustadz) {
            return response()->json(['message' => 'Data ustadz tidak ditemukan untuk akun ini.'], 404);
        }

        $isUstadzMengajarMapel = JadwalPelajaran::where('ustadz_id', $ustadz->id)
            ->where('mata_pelajaran_id', $mapel->id)
            ->exists();

        if (!$isUstadzMengajarMapel) {
            return response()->json(['message' => 'Anda tidak berhak mengisi nilai untuk mata pelajaran ini.'], 403);
        }

        $kelasIdsMapelDiajar = JadwalPelajaran::where('ustadz_id', $ustadz->id)
            ->where('mata_pelajaran_id', $mapel->id)
            ->pluck('kelas_id')
            ->unique();

        if ($kelasIdsMapelDiajar->isEmpty()) {
            return response()->json(['message' => 'Tidak ada kelas yang diajar ustadz ini untuk mata pelajaran ini.'], 404);
        }

        $santris = Santri::whereIn('kelas_id', $kelasIdsMapelDiajar)
                         ->with('kelas') // Pastikan relasi kelas dimuat
                         ->get();

        $dataNilai = $santris->map(function ($santri) use ($mapel) {
            // Ambil nilai terbaru untuk santri ini dan mata pelajaran ini
            $nilaiSaatIni = Nilai::where('santri_id', $santri->id)
                                ->where('mata_pelajaran_id', $mapel->id)
                                ->orderByDesc('created_at') // Ambil nilai terbaru
                                ->first();

            return [
                'santri_id' => $santri->id,
                'nama_lengkap' => $santri->nama_lengkap, // Menggunakan nama_lengkap dari santri
                'nis' => $santri->nis, // Menambahkan NIS
                'kelas' => [ // Menambahkan info kelas
                    'id' => $santri->kelas->id,
                    'nama_kelas' => $santri->kelas->nama_kelas,
                ],
                // Mengembalikan nilai_saat_ini sebagai objek dengan detail nilai
                'nilai_saat_ini' => $nilaiSaatIni ? [
                    'nilai_hafalan' => $nilaiSaatIni->nilai_hafalan,
                    'nilai_pembacaan' => $nilaiSaatIni->nilai_pembacaan,
                    'nilai_pemahaman' => $nilaiSaatIni->nilai_pemahaman,
                    'semester' => $nilaiSaatIni->semester,
                    'tahun_ajaran' => $nilaiSaatIni->tahun_ajaran,
                    'catatan_ustadz' => $nilaiSaatIni->catatan_ustadz,
                ] : null,
            ];
        });

        return response()->json([
            'message' => 'Data form input nilai berhasil dimuat.',
            'mata_pelajaran' => $mapel,
            'data_santri_nilai' => $dataNilai->values()->all(),
        ]);
    }

    // --- Metode getSantriDanNilaiMapel DIHAPUS karena tidak digunakan di alur baru ---
    // public function getSantriDanNilaiMapel(Request $request) { ... }


    /**
     * Menyimpan nilai santri oleh Ustadz (update or create).
     * Endpoint: POST /api/ustadz/nilai/store
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storeUstadzNilai(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Ustadz')) {
            return response()->json(['message' => 'Unauthorized. Ustadz access required.'], 403);
        }

        $ustadz = $user->ustadz ?? Ustadz::find($user->related_entity_id);

        if (!$ustadz) {
            return response()->json(['message' => 'Data ustadz tidak ditemukan.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'santri_id' => 'required|exists:santri,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'nilai_hafalan' => 'nullable|integer|min:0|max:100',
            'nilai_pembacaan' => 'nullable|integer|min:0|max:100',
            'nilai_pemahaman' => 'nullable|integer|min:0|max:100',
            'semester' => 'required|string|max:255',
            'tahun_ajaran' => 'required|string|max:255',
            'catatan_ustadz' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            // Pastikan ustadz yang mencatat memang mengajar mata pelajaran ini.
            $isUstadzTeachingThisMapel = JadwalPelajaran::where('ustadz_id', $ustadz->id)
                ->where('mata_pelajaran_id', $request->mata_pelajaran_id)
                ->exists();

            if (!$isUstadzTeachingThisMapel) {
                DB::rollBack(); 
                return response()->json(['message' => 'Anda tidak berhak mengisi nilai untuk mata pelajaran ini.'], 403);
            }

            Nilai::updateOrCreate(
                [
                    'santri_id' => $request->santri_id,
                    'mata_pelajaran_id' => $request->mata_pelajaran_id,
                    'semester' => $request->semester,
                    'tahun_ajaran' => $request->tahun_ajaran,
                ],
                [
                    'nilai_hafalan' => $request->nilai_hafalan,
                    'nilai_pembacaan' => $request->nilai_pembacaan,
                    'nilai_pemahaman' => $request->nilai_pemahaman,
                    'catatan_ustadz' => $request->catatan_ustadz,
                    'ustadz_pencatat_id' => $ustadz->id, // Menggunakan ustadz_pencatat_id
                    'created_at' => Carbon::now(), 
                    'updated_at' => Carbon::now(),
                ]
            );

            DB::commit();
            return response()->json(['message' => 'Nilai berhasil disimpan.'], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error storing nilai: ' . $e->getMessage(), ['exception' => $e, 'request_data' => $request->all()]);
            return response()->json(['message' => 'Terjadi kesalahan saat menyimpan nilai: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Menampilkan daftar nilai untuk Santri yang terautentikasi.
     * Endpoint: GET /api/santri/nilai
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function showSantriNilai(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Santri')) {
            return response()->json(['message' => 'Unauthorized. Santri access required.'], 403);
        }

        $santri = $user->santri;

        if (!$santri) {
            return response()->json(['message' => 'Data santri tidak ditemukan untuk user ini.'], 404);
        }

        $nilais = $santri->nilai()->with(['mataPelajaran', 'ustadzPencatat'])->latest('tahun_ajaran')->latest('semester')->paginate(10);

        if ($nilais->isEmpty()) {
            return response()->json(['message' => 'Tidak ada catatan nilai untuk santri ini.'], 404);
        }

        return NilaiResource::collection($nilais);
    }

    /**
     * Menampilkan daftar nilai untuk Wali Santri yang terautentikasi.
     * Endpoint: GET /api/wali/nilai
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function waliIndex(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Wali Santri')) {
            return response()->json(['message' => 'Unauthorized. Wali Santri access required.'], 403);
        }

        $wali = Wali::where('user_id', $user->id)->first();

        if (!$wali) {
            return response()->json(['message' => 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.'], 404);
        }

        $santri = Santri::where('wali_id', $wali->id)->first();

        if (!$santri) {
            return response()->json(['message' => 'Data santri anak tidak ditemukan untuk akun wali ini. Pastikan NISN anak sudah terdaftar dan terhubung dengan akun wali Anda.'], 404);
        }

        $nilais = $santri->nilai()->with(['mataPelajaran', 'ustadzPencatat'])->latest('tahun_ajaran')->latest('semester')->paginate(10);

        if ($nilais->isEmpty()) {
            return response()->json(['message' => 'Tidak ada catatan nilai untuk santri ini.'], 404);
        }

        return NilaiResource::collection($nilais);
    }
}
