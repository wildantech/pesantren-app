<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\Santri;
use App\Models\Wali;
use App\Http\Resources\PelanggaranResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class PelanggaranController extends Controller
{
    /**
     * Display a listing of the resource.
     * Endpoint: GET /api/pelanggarans (Admin)
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        // Menghapus 'kategori' dari with() karena tidak ada relasi kategori di model Pelanggaran
        $pelanggarans = Pelanggaran::with(['santri', 'santriPencatat'])->latest()->paginate(10);
        return PelanggaranResource::collection($pelanggarans);
    }

    /**
     * Store a newly created resource in storage.
     * Endpoint: POST /api/pelanggarans (Admin)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            // 'kategori_pelanggaran_id' tidak lagi diperlukan karena jenis_pelanggaran adalah string
            'jenis_pelanggaran' => 'required|string|max:255', // Menggunakan kolom jenis_pelanggaran langsung
            'deskripsi_pelanggaran' => 'nullable|string', // Menggunakan kolom deskripsi_pelanggaran
            'tanggal_pelanggaran' => 'required|date',
            'tindakan_disipliner' => 'nullable|string|max:255', // Menggunakan kolom tindakan_disipliner
            'poin_pelanggaran' => 'required|integer|min:0', // Menggunakan kolom poin_pelanggaran
            'santri_pencatat_id' => 'nullable|exists:santri,id', // Jika pencatat bisa santri
        ]);

        $pelanggaran = Pelanggaran::create($request->all());

        return response()->json([
            'message' => 'Pelanggaran created successfully',
            // Memuat relasi yang ada di model Pelanggaran
            'data' => new PelanggaranResource($pelanggaran->load(['santri', 'santriPencatat']))
        ], 201);
    }

    /**
     * Display the specified resource.
     * Endpoint: GET /api/pelanggarans/{id} (Admin)
     *
     * @param  \App\Models\Pelanggaran  $pelanggaran
     * @return \App\Http\Resources\PelanggaranResource|\Illuminate\Http\JsonResponse
     */
    public function show(Pelanggaran $pelanggaran)
    {
        // Menghapus 'kategori' dari load()
        return new PelanggaranResource($pelanggaran->load(['santri', 'santriPencatat']));
    }

    /**
     * Update the specified resource in storage.
     * Endpoint: PUT/PATCH /api/pelanggarans/{id} (Admin)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pelanggaran  $pelanggaran
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, Pelanggaran $pelanggaran)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'jenis_pelanggaran' => 'required|string|max:255',
            'deskripsi_pelanggaran' => 'nullable|string',
            'tanggal_pelanggaran' => 'required|date',
            'tindakan_disipliner' => 'nullable|string|max:255',
            'poin_pelanggaran' => 'required|integer|min:0',
            'santri_pencatat_id' => 'nullable|exists:santri,id',
        ]);

        $pelanggaran->update($request->all());

        return response()->json([
            'message' => 'Pelanggaran updated successfully',
            // Memuat relasi yang ada di model Pelanggaran
            'data' => new PelanggaranResource($pelanggaran->load(['santri', 'santriPencatat']))
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * Endpoint: DELETE /api/pelanggarans/{id} (Admin)
     *
     * @param  \App\Models\Pelanggaran  $pelanggaran
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Pelanggaran $pelanggaran)
    {
        $pelanggaran->delete();
        return response()->json(['message' => 'Pelanggaran deleted successfully'], 200);
    }

    /**
     * Display a listing of pelanggaran for Ustadz.
     * Endpoint: GET /api/ustadz/pelanggaran
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function ustadzIndex(Request $request)
    {
        if (!Auth::user()->hasRole('Ustadz')) {
            return response()->json(['message' => 'Unauthorized. Ustadz access required.'], 403);
        }

        // Menghapus 'kategori' dari with()
        $pelanggarans = Pelanggaran::with(['santri', 'santriPencatat'])->latest()->paginate(10);
        return PelanggaranResource::collection($pelanggarans);
    }

    /**
     * Store a newly created pelanggaran by Ustadz.
     * Endpoint: POST /api/ustadz/pelanggaran
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storeUstadzPelanggaran(Request $request)
    {
        if (!Auth::user()->hasRole('Ustadz')) {
            return response()->json(['message' => 'Unauthorized. Ustadz access required.'], 403);
        }

        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'jenis_pelanggaran' => 'required|string|max:255',
            'deskripsi_pelanggaran' => 'nullable|string',
            'tanggal_pelanggaran' => 'required|date',
            'tindakan_disipliner' => 'nullable|string|max:255',
            'poin_pelanggaran' => 'required|integer|min:0',
            'santri_pencatat_id' => 'nullable|exists:santri,id', // Jika ustadz yang mencatat
        ]);

        $pelanggaran = Pelanggaran::create($request->all());

        return response()->json([
            'message' => 'Pelanggaran recorded by Ustadz successfully',
            // Memuat relasi yang ada di model Pelanggaran
            'data' => new PelanggaranResource($pelanggaran->load(['santri', 'santriPencatat']))
        ], 201);
    }

    /**
     * Display a listing of pelanggaran for the authenticated Santri.
     * Endpoint: GET /api/santri/pelanggaran
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function showSantriPelanggaran(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Santri')) {
            return response()->json(['message' => 'Unauthorized. Santri access required.'], 403);
        }

        $santri = $user->santri;

        if (!$santri) {
            return response()->json(['message' => 'Data santri tidak ditemukan untuk user ini.'], 404);
        }

        // Menghapus 'kategori' dari with()
        $pelanggarans = $santri->pelanggaran()->with(['santriPencatat'])->latest()->paginate(10);

        if ($pelanggarans->isEmpty()) {
            return response()->json(['message' => 'Tidak ada catatan pelanggaran untuk santri ini.'], 404);
        }

        return PelanggaranResource::collection($pelanggarans);
    }

    /**
     * Display a listing of pelanggaran for the authenticated Wali Santri.
     * Endpoint: GET /api/wali/pelanggaran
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

        // Menghapus 'kategori' dari with()
        $pelanggarans = $santri->pelanggaran()->with(['santriPencatat'])->latest()->paginate(10);

        if ($pelanggarans->isEmpty()) {
            return response()->json(['message' => 'Tidak ada catatan pelanggaran untuk santri ini.'], 404);
        }

        return PelanggaranResource::collection($pelanggarans);
    }
}
