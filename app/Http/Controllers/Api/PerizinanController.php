<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Perizinan;
use App\Models\Santri;
use App\Models\Wali;
use App\Models\Ustadz; 
use App\Models\User;
use App\Models\IzinMapel;
use App\Models\JadwalPelajaran;
use App\Http\Resources\PerizinanResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log; // Pastikan Log diimpor

class PerizinanController extends Controller
{
    public function __construct()
    {
        // Konstruktor ini sekarang kosong.
        // Middleware akan diatur langsung di file rute (routes/api.php)
        // untuk menghindari potensi konflik atau masalah inisialisasi.
    }

    /**
     * Display a listing of the resource.
     * Endpoint: GET /api/perizinans (Admin)
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        // Menggunakan relasi santri.user dan santri.kelas sesuai dengan controller yang Anda berikan
        $perizinans = Perizinan::with(['santri.user', 'santri.kelas'])->latest()->paginate(10);
        return PerizinanResource::collection($perizinans);
    }

    /**
     * Store a newly created resource in storage.
     * Endpoint: POST /api/perizinans (Admin)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'jenis_izin' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string',
            'status_persetujuan' => ['required', 'string', Rule::in(['Menunggu', 'Disetujui', 'Ditolak'])],
            'catatan_penyetuju' => 'nullable|string',
            'ustadz_penyetuju_id' => 'nullable|exists:users,id', 
        ]);

        $perizinan = Perizinan::create($request->all());

        return response()->json([
            'message' => 'Perizinan created successfully',
            'data' => new PerizinanResource($perizinan->load(['santri.user', 'santri.kelas']))
        ], 201);
    }

    /**
     * Display the specified resource.
     * Endpoint: GET /api/perizinans/{id} (Admin)
     *
     * @param  \App\Models\Perizinan  $perizinan
     * @return \App\Http\Resources\PerizinanResource
     */
    public function show(Perizinan $perizinan)
    {
        return new PerizinanResource($perizinan->load(['santri.user', 'santri.kelas']));
    }

    /**
     * Update the specified resource in storage.
     * Endpoint: PUT/PATCH /api/perizinans/{id} (Admin)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Perizinan  $perizinan
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, Perizinan $perizinan)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'jenis_izin' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string',
            'status_persetujuan' => ['required', 'string', Rule::in(['Menunggu', 'Disetujui', 'Ditolak'])],
            'catatan_penyetuju' => 'nullable|string',
            'ustadz_penyetuju_id' => 'nullable|exists:users,id',
        ]);

        $perizinan->update($request->all());

        return response()->json([
            'message' => 'Perizinan updated successfully',
            'data' => new PerizinanResource($perizinan->load(['santri.user', 'santri.kelas']))
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * Endpoint: DELETE /api/perizinans/{id} (Admin)
     *
     * @param  \App\Models\Perizinan  $perizinan
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Perizinan $perizinan)
    {
        $perizinan->delete();
        return response()->json(['message' => 'Perizinan deleted successfully'], 200);
    }

    /*
    |--------------------------------------------------------------------------
    | Metode Khusus untuk Role Ustadz
    |--------------------------------------------------------------------------
    */

    /**
     * Display a listing of perizinan for Ustadz.
     * Endpoint: GET /api/ustadz/perizinan
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function ustadzIndex(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Ustadz')) {
            return response()->json(['message' => 'Unauthorized. Ustadz access required.'], 403);
        }

        $ustadz = null;
        if ($user->related_entity_type === 'App\\Models\\Ustadz' && $user->related_entity_id) {
            $ustadz = Ustadz::find($user->related_entity_id);
        }

        if (!$ustadz) {
            return response()->json(['message' => 'Data ustadz tidak ditemukan untuk akun ini.'], 404);
        }

        // Query untuk mengambil perizinan:
        // 1. Perizinan yang statusnya 'Menunggu' (terlepas dari ustadz_penyetuju_id-nya)
        // ATAU
        // 2. Perizinan yang ustadz_penyetuju_id-nya adalah ustadz yang sedang login (baik itu Menunggu, Disetujui, atau Ditolak)
        $perizinan = Perizinan::where('status_persetujuan', 'Menunggu') 
                               ->orWhere('ustadz_penyetuju_id', $ustadz->id) 
                               ->with(['santri', 'izinMapels.jadwalPelajaran.mataPelajaran']) 
                               ->orderByDesc('created_at') 
                               ->paginate(10); 

        return PerizinanResource::collection($perizinan);
    }

    /**
     * Menampilkan detail perizinan untuk Ustadz.
     * Endpoint: GET /api/ustadz/perizinan/{id}
     *
     * @param  int  $id
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function ustadzShow($id, Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Ustadz')) {
            return response()->json(['message' => 'Unauthorized. Ustadz access required.'], 403);
        }

        $ustadz = null;
        if ($user->related_entity_type === 'App\\Models\\Ustadz' && $user->related_entity_id) {
            $ustadz = Ustadz::find($user->related_entity_id);
        }

        if (!$ustadz) {
            return response()->json(['message' => 'Data ustadz tidak ditemukan untuk akun ini.'], 404);
        }

        // Menggunakan logika yang sama dengan ustadzIndex untuk memastikan akses
        $perizinan = Perizinan::where('id', $id)
                               ->where(function ($query) use ($ustadz) {
                                    $query->where('status_persetujuan', 'Menunggu') 
                                          ->orWhere('ustadz_penyetuju_id', $ustadz->id); 
                               })
                               ->with(['santri.kelas', 'wali', 'ustadzPenyetuju', 'izinMapels.mataPelajaran'])
                               ->first();

        if (!$perizinan) {
            return response()->json(['message' => 'Perizinan tidak ditemukan atau Anda tidak memiliki akses.'], 404);
        }

        return new PerizinanResource($perizinan);
    }

    /**
     * Mengatur status persetujuan perizinan oleh Ustadz (Setujui atau Tolak).
     * Ini adalah metode yang dipanggil oleh rute POST /perizinan/{perizinan}/setujui.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Perizinan  $perizinan // Route Model Binding
     * @return \Illuminate\Http\JsonResponse
     */

    public function setujui(Request $request, Perizinan $perizinan)
{
    // Set nilai default tanpa perlu dikirim dari frontend
    $request->merge(['status_persetujuan' => 'Disetujui']);

    // Validasi bisa dihapus kalau sudah otomatis
    // Atau tetap ada kalau masih ingin validasi catatan ustadz
    $request->validate([
        'catatan_ustadz' => 'nullable|string|max:255',
    ]);

    // Simpan perubahan
    $perizinan->update([
        'status_persetujuan' => $request->status_persetujuan,
        'catatan_ustadz' => $request->catatan_ustadz,
    ]);

    return response()->json([
        'message' => 'Status perizinan berhasil diperbarui.',
        'data' => $perizinan->load('santri'),
    ]);
}
public function tolak(Request $request, Perizinan $perizinan)
{
    $request->merge(['status_persetujuan' => 'Ditolak']);

    $request->validate([
        'catatan_ustadz' => 'nullable|string|max:255',
    ]);

    $perizinan->update([
        'status_persetujuan' => $request->status_persetujuan,
        'catatan_ustadz' => $request->catatan_ustadz,
    ]);

    return response()->json([
        'message' => 'Status perizinan berhasil diperbarui.',
        'data' => $perizinan->load('santri'),
    ]);
}

   public function ustadzSetujui(Request $request, Perizinan $perizinan)
    {
        $request->merge(['status_persetujuan' => 'Disetujui']);
        return $this->setStatusUstadz($request, $perizinan);
    }

    /**
     * Menolak perizinan.
     */
    public function ustadzTolak(Request $request, Perizinan $perizinan)
    {
        $request->merge(['status_persetujuan' => 'Ditolak']);
        return $this->setStatusUstadz($request, $perizinan);
    }

    /**
     * Setuju atau tolak perizinan oleh ustadz.
     */
    private function setStatusUstadz(Request $request, Perizinan $perizinan)
    {
        $validated = $request->validate([
            'status_persetujuan' => 'required|in:Disetujui,Ditolak',
            'catatan_ustadz' => 'nullable|string',
        ]);

        $perizinan->update([
            'status_persetujuan' => $validated['status_persetujuan'],
            'catatan_ustadz' => $validated['catatan_ustadz'] ?? null,
        ]);

        return response()->json([
            'message' => 'Status perizinan berhasil diperbarui.',
            'data' => $perizinan->load('santri') // jika kamu punya relasi santri
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Metode Khusus untuk Role Wali Santri
    |--------------------------------------------------------------------------
    */

    /**
     * Display a listing of perizinan for Wali Santri.
     * Endpoint: GET /api/wali/perizinan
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

        // Mengambil objek Wali yang terkait dengan user yang login
        $wali = $user->wali;

        if (!$wali) {
            return response()->json(['message' => 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.'], 404);
        }

        // Mengambil semua santri yang terhubung dengan wali ini
        $santriIds = Santri::where('wali_id', $wali->id)->pluck('id');

        if ($santriIds->isEmpty()) {
            return response()->json(['message' => 'Tidak ada santri yang terhubung dengan akun wali ini.'], 404);
        }

        // Mengambil semua perizinan yang terkait dengan santri-santri ini
        $perizinan = Perizinan::whereIn('santri_id', $santriIds)
                               ->with(['santri', 'wali', 'ustadzPenyetuju', 'izinMapels.mataPelajaran'])
                               ->orderByDesc('created_at')
                               ->paginate(10);

        if ($perizinan->isEmpty()) {
            return response()->json(['message' => 'Tidak ada catatan perizinan untuk santri ini.'], 404);
        }

        return PerizinanResource::collection($perizinan);
    }
    /**
     * Store a new permission request by Wali Santri.
     * Endpoint: POST /api/wali/perizinan/store
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storeWaliPerizinan(Request $request)
    {
        $rules = [
            'santri_id' => 'required|exists:santri,id',
            'jenis_izin' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string',
            'mata_pelajaran_ids' => 'nullable|array', 
            'mata_pelajaran_ids.*' => 'exists:mata_pelajaran,id', 
        ];

        // Jika jenis izin adalah 'Izin Mapel', ustadz_penyetuju_id harus required
        if ($request->jenis_izin === 'Izin Mapel') {
            $rules['ustadz_penyetuju_id'] = 'required|exists:users,id';
        } else {
            $rules['ustadz_penyetuju_id'] = 'nullable|exists:users,id';
        }

        $request->validate($rules); // Gunakan aturan validasi dinamis

        $user = $request->user();
        $wali = Wali::where('user_id', $user->id)->first();

        if (!$wali) {
            return response()->json(['message' => 'Data wali santri tidak ditemukan.'], 404);
        }

        // Perbaikan: Pastikan santri yang dipilih memang anak dari wali ini
        $santri = Santri::find($request->santri_id);
        if (!$santri || $santri->wali_id !== $wali->id) {
            return response()->json(['message' => 'Santri tidak terhubung dengan akun wali ini.'], 403);
        }

        try {
            return DB::transaction(function () use ($request, $santri, $wali) {
                $perizinan = Perizinan::create([
                    'santri_id' => $request->santri_id,
                    'jenis_izin' => $request->jenis_izin,
                    'tanggal_mulai' => $request->tanggal_mulai,
                    'tanggal_selesai' => $request->tanggal_selesai,
                    'alasan' => $request->alasan,
                    'status_persetujuan' => 'Menunggu',
                    'catatan_penyetuju' => null,
                    'ustadz_penyetuju_id' => $request->ustadz_penyetuju_id,
                ]);

                // Jika jenis izin adalah 'Izin Mapel' dan ada mata pelajaran yang dipilih
                if ($request->jenis_izin === 'Izin Mapel' && !empty($request->mata_pelajaran_ids)) {
                    foreach ($request->mata_pelajaran_ids as $mapelId) {
                        // Cari ustadz yang mengajar mata pelajaran ini pada jadwal pelajaran santri
                        $ustadzPengajarMapel = JadwalPelajaran::where('mata_pelajaran_id', $mapelId)
                                                              ->where('kelas_id', $santri->kelas_id) 
                                                              ->first();

                        $ustadzIdForIzinMapel = null;
                        if ($ustadzPengajarMapel) {
                            $ustadzIdForIzinMapel = $ustadzPengajarMapel->ustadz_id;
                        } else {
                            // Fallback: Jika tidak ditemukan ustadz spesifik, gunakan ustadz penyetuju dari Perizinan utama
                            $ustadzIdForIzinMapel = $request->ustadz_penyetuju_id;
                        }

                        // PENTING: Pastikan ustadzIdForIzinMapel tidak null sebelum membuat IzinMapel
                        if (is_null($ustadzIdForIzinMapel)) {
                            throw new \Exception('ID Ustadz pengampu mata pelajaran tidak dapat ditentukan untuk mata pelajaran ID: ' . $mapelId);
                        }

                        IzinMapel::create([
                            'perizinan_id' => $perizinan->id,
                            'mapel_id' => $mapelId,
                            'ustadz_id' => $ustadzIdForIzinMapel, // Ustadz yang bertanggung jawab atas izin mapel ini
                            'kelas_id' => $santri->kelas_id,
                            'jam_ke' => null, 
                            'tanggal' => $request->tanggal_mulai, 
                            'status' => 'Menunggu',
                        ]);
                    }
                }

                return response()->json([
                    'message' => 'Perizinan berhasil diajukan oleh Wali.',
                    'data' => new PerizinanResource($perizinan->load(['santri.user', 'santri.kelas', 'izinMapels.mataPelajaran']))
                ], 201);
            });
        } catch (\Exception $e) {
            Log::error('Error mengajukan perizinan oleh Wali: ' . $e->getMessage(), ['exception' => $e, 'request_data' => $request->all()]);
            return response()->json(['message' => 'Terjadi kesalahan saat mengajukan perizinan: ' . $e->getMessage()], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Metode Khusus untuk Role Santri
    |--------------------------------------------------------------------------
    */

    /**
     * Store a new permission request by Santri.
     * Endpoint: POST /api/santri/perizinan/store
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storeSantriPerizinan(Request $request)
    {
        $rules = [
            'jenis_izin' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string',
            'mata_pelajaran_ids' => 'nullable|array', 
            'mata_pelajaran_ids.*' => 'exists:mata_pelajaran,id', 
        ];

        // Jika jenis izin adalah 'Izin Mapel', ustadz_penyetuju_id harus required
        if ($request->jenis_izin === 'Izin Mapel') {
            $rules['ustadz_penyetuju_id'] = 'required|exists:users,id';
        } else {
            $rules['ustadz_penyetuju_id'] = 'nullable|exists:users,id';
        }

        $request->validate($rules); // Gunakan aturan validasi dinamis

        $user = $request->user();
        $santri = $user->santri;

        if (!$santri) {
            return response()->json(['message' => 'Data santri tidak ditemukan untuk user ini.'], 404);
        }

        try {
            return DB::transaction(function () use ($request, $santri) {
                $perizinan = Perizinan::create([
                    'santri_id' => $santri->id,
                    'jenis_izin' => $request->jenis_izin,
                    'tanggal_mulai' => $request->tanggal_mulai,
                    'tanggal_selesai' => $request->tanggal_selesai,
                    'alasan' => $request->alasan,
                    'status_persetujuan' => 'Menunggu',
                    'catatan_penyetuju' => null,
                    'ustadz_penyetuju_id' => $request->ustadz_penyetuju_id,
                ]);

                // Jika jenis izin adalah 'Izin Mapel' dan ada mata pelajaran yang dipilih
                if ($request->jenis_izin === 'Izin Mapel' && !empty($request->mata_pelajaran_ids)) {
                    foreach ($request->mata_pelajaran_ids as $mapelId) {
                        // Cari ustadz yang mengajar mata pelajaran ini pada jadwal pelajaran santri
                        $ustadzPengajarMapel = JadwalPelajaran::where('mata_pelajaran_id', $mapelId)
                                                              ->where('kelas_id', $santri->kelas_id) 
                                                              ->first();

                        $ustadzIdForIzinMapel = null;
                        if ($ustadzPengajarMapel) {
                            $ustadzIdForIzinMapel = $ustadzPengajarMapel->ustadz_id;
                        } else {
                            // Fallback: Jika tidak ditemukan ustadz spesifik, gunakan ustadz penyetuju dari Perizinan utama
                            $ustadzIdForIzinMapel = $request->ustadz_penyetuju_id;
                        }

                        // PENTING: Pastikan ustadzIdForIzinMapel tidak null sebelum membuat IzinMapel
                        if (is_null($ustadzIdForIzinMapel)) {
                            throw new \Exception('ID Ustadz pengampu mata pelajaran tidak dapat ditentukan untuk mata pelajaran ID: ' . $mapelId);
                        }

                        IzinMapel::create([
                            'perizinan_id' => $perizinan->id,
                            'mapel_id' => $mapelId,
                            'ustadz_id' => $ustadzIdForIzinMapel, // Ustadz yang bertanggung jawab atas izin mapel ini
                            'kelas_id' => $santri->kelas_id,
                            'jam_ke' => null, 
                            'tanggal' => $request->tanggal_mulai, 
                            'status' => 'Menunggu',
                        ]);
                    }
                }

                return response()->json([
                    'message' => 'Perizinan berhasil diajukan oleh Santri.',
                    'data' => new PerizinanResource($perizinan->load(['santri.user', 'santri.kelas', 'izinMapels.mataPelajaran']))
                ], 201);
            });
        } catch (\Exception $e) {
            Log::error('Error mengajukan perizinan oleh Santri: ' . $e->getMessage(), ['exception' => $e, 'request_data' => $request->all()]);
            return response()->json(['message' => 'Terjadi kesalahan saat mengajukan perizinan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Store a new mapel permission request by Santri.
     * Endpoint: POST /api/santri/perizinan/izin-mapel
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storeIzinMapelSantri(Request $request)
    {
        // Metode ini sekarang ditiadakan karena logika Izin Mapel sudah diintegrasikan ke storeSantriPerizinan
        // Anda bisa menghapus rute yang memanggil metode ini jika tidak lagi diperlukan.
        return response()->json(['message' => 'Metode ini sudah tidak digunakan. Gunakan /api/santri/perizinan/store dengan jenis_izin "Izin Mapel" dan mata_pelajaran_ids.'], 400);
    }
}
