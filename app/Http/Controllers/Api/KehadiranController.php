<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Validation\Rule;

use App\Models\Kehadiran;
use App\Models\Santri;
use App\Models\JadwalPelajaran;
use App\Models\Ustadz;
use App\Models\Wali;
use App\Models\User; // Tambahkan ini jika Admin adalah User

// Import Resources
use App\Http\Resources\KehadiranResource;
use App\Http\Resources\JadwalPelajaranResource;
use App\Http\Resources\SantriResource; // Jika diperlukan

class KehadiranController extends Controller
{
    // Metode resource dasar (jika Anda menggunakan Route::apiResource('kehadiran', ApiKehadiranController::class);)
    public function index()
    {
        // Menghapus 'dicatatOleh' dari with()
        $kehadiran = Kehadiran::with(['santri', 'jadwalPelajaran.mataPelajaran', 'mataPelajaran', 'kelas'])->latest()->paginate(10);
        return KehadiranResource::collection($kehadiran);
    }

    public function store(Request $request)
    {
        // Implementasi store umum (mungkin untuk Admin)
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'jadwal_pelajaran_id' => 'required|exists:jadwal_pelajaran,id',
            'tanggal' => 'required|date',
            'status_kehadiran' => ['required', 'string', Rule::in(['H', 'I', 'S', 'A', 'T'])], // Menggunakan konstanta model
            'keterangan' => 'nullable|string|max:1000',
            'dicatat_oleh_id' => 'nullable|integer',
            'dicatat_oleh_type' => 'nullable|string',
        ]);

        $kehadiran = Kehadiran::create($request->all());
        return response()->json(['message' => 'Kehadiran berhasil ditambahkan.', 'data' => $kehadiran], 201);
    }

    public function show(string $id)
    {
        // Menghapus 'dicatatOleh' dari with()
        $kehadiran = Kehadiran::with(['santri', 'jadwalPelajaran.mataPelajaran', 'mataPelajaran', 'kelas'])->find($id);
        if (!$kehadiran) {
            return response()->json(['message' => 'Catatan kehadiran tidak ditemukan.'], 404);
        }
        return new KehadiranResource($kehadiran);
    }

    public function update(Request $request, string $id)
    {
        // Implementasi update umum
        $kehadiran = Kehadiran::find($id);
        if (!$kehadiran) {
            return response()->json(['message' => 'Catatan kehadiran tidak ditemukan.'], 404);
        }

        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'jadwal_pelajaran_id' => 'required|exists:jadwal_pelajaran,id',
            'tanggal' => 'required|date',
            'status_kehadiran' => ['required', 'string', Rule::in(['H', 'I', 'S', 'A', 'T'])], // Menggunakan konstanta model
            'keterangan' => 'nullable|string|max:1000',
            'dicatat_oleh_id' => 'nullable|integer',
            'dicatat_oleh_type' => 'nullable|string',
        ]);

        $kehadiran->update($request->all());
        return response()->json(['message' => 'Catatan kehadiran berhasil diperbarui.', 'data' => $kehadiran]);
    }

    public function destroy(string $id)
    {
        // Implementasi destroy umum
        $kehadiran = Kehadiran::find($id);
        if (!$kehadiran) {
            return response()->json(['message' => 'Catatan kehadiran tidak ditemukan.'], 404);
        }
        $kehadiran->delete();
        return response()->json(['message' => 'Catatan kehadiran berhasil dihapus.'], 200);
    }

    /**
     * Menampilkan rekap kehadiran untuk Admin.
     * Endpoint: GET /api/admin/kehadiran/rekap
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function adminRecap(Request $request)
    {
        // Logika rekap kehadiran untuk Admin
        $rekap = Kehadiran::select('status_kehadiran', DB::raw('count(*) as total'))
                          ->groupBy('status_kehadiran')
                          ->get();

        return response()->json(['message' => 'Rekap kehadiran berhasil dimuat.', 'data' => $rekap]);
    }

    /**
     * Menyimpan presensi oleh Admin.
     * Endpoint: POST /api/admin/kehadiran/store
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storePresensi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'santri_id' => 'required|exists:santri,id',
            'jadwal_pelajaran_id' => 'required|exists:jadwal_pelajaran,id',
            'tanggal' => 'required|date',
            'status_kehadiran' => ['required', 'string', Rule::in(['H', 'I', 'S', 'A', 'T'])], // Menggunakan konstanta model
            'keterangan' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            DB::transaction(function () use ($request) {
                Kehadiran::updateOrCreate(
                    [
                        'santri_id' => $request->santri_id,
                        'jadwal_pelajaran_id' => $request->jadwal_pelajaran_id,
                        'tanggal' => $request->tanggal,
                    ],
                    [
                        'status_kehadiran' => $request->status_kehadiran,
                        'keterangan' => $request->keterangan,
                        'dicatat_oleh_id' => Auth::user()->id, // Asumsi Admin adalah User
                        'dicatat_oleh_type' => User::class, // Atau 'App\Models\Admin' jika ada model terpisah
                    ]
                );
            });
            return response()->json(['message' => 'Presensi berhasil disimpan oleh Admin.'], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan saat menyimpan presensi: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Menampilkan daftar kehadiran untuk Ustadz.
     * Endpoint: GET /api/ustadz/kehadiran
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function ustadzIndex(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Ustadz')) {
            return response()->json(['message' => 'Unauthorized. Ustadz access required.'], 403);
        }

        $ustadz = $user->ustadz;

        if (!$ustadz) {
            return response()->json(['message' => 'Data ustadz tidak ditemukan untuk akun ini.'], 404);
        }

        // Ambil ID jadwal pelajaran yang diajar oleh ustadz ini
        $jadwalPelajaranIds = JadwalPelajaran::where('ustadz_id', $ustadz->id)->pluck('id');

        // Ambil semua kehadiran yang terkait dengan jadwal pelajaran tersebut
        // Menghapus 'dicatatOleh' dari with()
        $kehadiran = Kehadiran::whereIn('jadwal_pelajaran_id', $jadwalPelajaranIds)
                                ->with(['santri', 'jadwalPelajaran.mataPelajaran', 'mataPelajaran', 'kelas'])
                                ->orderByDesc('tanggal')
                                ->paginate(10);

        return KehadiranResource::collection($kehadiran);
    }

    /**
     * Mengambil data untuk form isi presensi.
     * Endpoint: GET /api/ustadz/presensi/{jadwal}/form
     *
     * @param  \App\Models\JadwalPelajaran  $jadwal
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function formIsiPresensi(JadwalPelajaran $jadwal, Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Ustadz')) {
            return response()->json(['message' => 'Unauthorized. Ustadz access required.'], 403);
        }

        $ustadz = $user->ustadz;

        if (!$ustadz) {
            return response()->json(['message' => 'Data ustadz tidak ditemukan untuk akun ini.'], 404);
        }

        // Pastikan ustadz ini mengajar jadwal ini
        if ($jadwal->ustadz_id !== $ustadz->id) {
            return response()->json(['message' => 'Anda tidak berhak mengisi presensi untuk jadwal ini.'], 403);
        }

        // Ambil santri-santri yang ada di kelas jadwal ini
        $santris = Santri::where('kelas_id', $jadwal->kelas_id)->get();

        // Siapkan data presensi hari ini untuk setiap santri
        $tanggalHariIni = Carbon::today()->toDateString();
        $dataPresensi = $santris->map(function ($santri) use ($jadwal, $tanggalHariIni) {
            $kehadiran = Kehadiran::where('santri_id', $santri->id)
                                ->where('jadwal_pelajaran_id', $jadwal->id)
                                ->where('tanggal', $tanggalHariIni)
                                ->first();

            return [
                'santri_id' => $santri->id,
                'nama_santri' => $santri->nama_lengkap, // Menggunakan nama_lengkap
                'status_kehadiran' => $kehadiran ? $kehadiran->status_kehadiran : 'Belum Diisi',
                'keterangan' => $kehadiran ? $kehadiran->keterangan : null,
                'kehadiran_id' => $kehadiran ? $kehadiran->id : null,
            ];
        });

        return response()->json([
            'message' => 'Data form presensi berhasil dimuat.',
            'jadwal' => new JadwalPelajaranResource($jadwal),
            'data_presensi_santri' => $dataPresensi,
            'tanggal_presensi' => $tanggalHariIni,
        ]);
    }

    /**
     * Menyimpan presensi untuk jadwal pelajaran tertentu.
     * Endpoint: POST /api/ustadz/kehadiran/{jadwal_id}/simpan
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $jadwal_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function simpanPresensi(Request $request, $jadwal_id)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Ustadz')) {
            return response()->json(['message' => 'Unauthorized. Ustadz access required.'], 403);
        }

        $ustadz = $user->ustadz;

        if (!$ustadz) {
            return response()->json(['message' => 'Data ustadz tidak ditemukan untuk akun ini.'], 404);
        }

        $jadwal = JadwalPelajaran::find($jadwal_id);

        if (!$jadwal || $jadwal->ustadz_id !== $ustadz->id) {
            return response()->json(['message' => 'Jadwal tidak ditemukan atau Anda tidak berhak mengisi presensi untuk jadwal ini.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'tanggal' => 'required|date',
            'data_presensi' => 'required|array',
            'data_presensi.*.santri_id' => 'required|exists:santri,id',
            'data_presensi.*.status_kehadiran' => ['required', 'string', Rule::in(['H', 'I', 'S', 'A', 'T'])], // Menggunakan konstanta model
            'data_presensi.*.keterangan' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            DB::transaction(function () use ($request, $jadwal, $ustadz) {
                foreach ($request->data_presensi as $data) {
                    Kehadiran::updateOrCreate(
                        [
                            'santri_id' => $data['santri_id'],
                            'jadwal_pelajaran_id' => $jadwal->id,
                            'tanggal' => $request->tanggal,
                        ],
                        [
                            'status_kehadiran' => $data['status_kehadiran'],
                            'keterangan' => $data['keterangan'],
                            'dicatat_oleh_id' => $ustadz->id,
                            'dicatat_oleh_type' => Ustadz::class,
                            // Tambahkan mata_pelajaran_id dan kelas_id
                            'mata_pelajaran_id' => $jadwal->mata_pelajaran_id,
                            'kelas_id' => $jadwal->kelas_id,
                        ]
                    );
                }
            });

            return response()->json(['message' => 'Presensi berhasil disimpan.'], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan saat menyimpan presensi: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Helper function to create 'Izin' attendance records for approved permissions.
     *
     * @param \App\Models\Perizinan $perizinan
     * @return void
     */
    public function createIzinKehadiran(\App\Models\Perizinan $perizinan)
    {
        $period = CarbonPeriod::create($perizinan->tanggal_mulai_izin, $perizinan->tanggal_selesai_izin);

        foreach ($period as $date) {
            // Cari jadwal pelajaran untuk santri pada tanggal ini
            $jadwalPelajaran = JadwalPelajaran::where('kelas_id', $perizinan->santri->kelas_id)
                                                 ->where('hari', $date->translatedFormat('l'))
                                                 ->get(); // Ambil semua jadwal untuk hari itu

            foreach ($jadwalPelajaran as $jadwalItem) { // Iterasi melalui setiap jadwal
                Kehadiran::updateOrCreate(
                    [
                        'santri_id' => $perizinan->santri_id,
                        'jadwal_pelajaran_id' => $jadwalItem->id, // Gunakan ID jadwal dari iterasi
                        'tanggal' => $date->toDateString(),
                    ],
                    [
                        'status_kehadiran' => Kehadiran::STATUS_I, // Menggunakan konstanta model
                        'keterangan' => 'Izin karena: ' . $perizinan->alasan_izin,
                        'dicatat_oleh_id' => $perizinan->ustadz_penyetuju_id, // Asumsi ustadz yang menyetujui adalah pencatat
                        'dicatat_oleh_type' => Ustadz::class,
                        // Tambahkan mata_pelajaran_id dan kelas_id
                        'mata_pelajaran_id' => $jadwalItem->mata_pelajaran_id,
                        'kelas_id' => $jadwalItem->kelas_id,
                    ]
                );
            }
        }
    }

    /**
     * Menampilkan daftar kehadiran untuk Wali Santri.
     * Endpoint: GET /api/wali/kehadiran
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function waliIndex(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Wali Santri')) {
            return response()->json(['message' => 'Unauthorized. Wali Santri access required.'], 403);
        }

        $wali = $user->wali;

        if (!$wali) {
            return response()->json(['message' => 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.'], 404);
        }

        $santri = Santri::where('wali_id', $wali->id)->first();

        if (!$santri) {
            return response()->json(['message' => 'Data santri anak tidak ditemukan untuk akun wali ini. Pastikan NISN anak sudah terdaftar dan terhubung dengan akun wali Anda.'], 404);
        }

        // Menggunakan relasi langsung ke mataPelajaran dan kelas di model Kehadiran
        // Menghapus 'dicatatOleh' dari with()
        $kehadiran = Kehadiran::where('santri_id', $santri->id)
                                ->with(['jadwalPelajaran.mataPelajaran', 'mataPelajaran', 'kelas']) // Memuat relasi yang ada
                                ->orderByDesc('tanggal')
                                ->paginate(10);

        if ($kehadiran->isEmpty()) {
            return response()->json(['message' => 'Tidak ada catatan kehadiran untuk santri ini.'], 404);
        }

        return KehadiranResource::collection($kehadiran);
    }
}
