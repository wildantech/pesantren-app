<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ustadz;
use App\Models\Santri;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\JadwalPelajaran;
use App\Models\Kehadiran;
use App\Models\Nilai;
use App\Models\Pelanggaran;
use App\Models\Perizinan;
use App\Models\HafalanSantri;
use App\Models\Kepengurusan;
use App\Models\JadwalPengurus;
use App\Models\User;
use App\Models\IzinMapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth; // Pastikan ini ada untuk Auth::user()

// Import Resources
use App\Http\Resources\UstadzResource;
use App\Http\Resources\SantriResource;
use App\Http\Resources\JadwalPelajaranResource;
use App\Http\Resources\KehadiranResource;
use App\Http\Resources\NilaiResource;
use App\Http\Resources\PelanggaranResource;
use App\Http\Resources\PerizinanResource;
use App\Http\Resources\HafalanSantriResource;
use App\Http\Resources\KepengurusanResource;
use App\Http\Resources\JadwalPengurusResource;
use App\Http\Resources\MataPelajaranResource;



class UstadzController extends Controller
{
    /**
     * Menampilkan dashboard untuk Ustadz.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function dashboard(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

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

        Carbon::setLocale('id');
        $hariIni = Carbon::today()->translatedFormat('l');

        $kelasDiajarIds = JadwalPelajaran::where('ustadz_id', $ustadz->id)
                                        ->pluck('kelas_id')
                                        ->unique();

        $totalSantriDiajar = Santri::whereIn('kelas_id', $kelasDiajarIds)->count();

        $totalPelanggaran = Pelanggaran::count();

        $totalPerizinanMenunggu = Perizinan::where('ustadz_penyetuju_id', $ustadz->id)
                                           ->where('status_persetujuan', 'Menunggu')
                                           ->count();

        $jadwalPelajaranHariIni = JadwalPelajaran::where('ustadz_id', $ustadz->id)
                                                 ->where('hari', $hariIni)
                                                 ->with(['mataPelajaran', 'kelas'])
                                                 ->orderBy('jam_mulai')
                                                 ->get();

        $bulanIni = now()->month;
        $tahunIni = now()->year;

        $rekapKehadiranSantriDiajar = Kehadiran::whereIn('jadwal_pelajaran_id', function($query) use ($ustadz) {
                                                    $query->select('id')
                                                          ->from('jadwal_pelajaran')
                                                          ->where('ustadz_id', $ustadz->id);
                                                })
                                                ->whereMonth('tanggal', $bulanIni)
                                                ->whereYear('tanggal', $tahunIni)
                                                ->select('status_kehadiran', DB::raw('count(*) as total'))
                                                ->groupBy('status_kehadiran')
                                                ->get()
                                                ->pluck('total', 'status_kehadiran');

        $totalHafalanSantriDiajar = HafalanSantri::whereIn('santri_id', function($query) use ($kelasDiajarIds) {
                                                        $query->select('id')
                                                              ->from('santri')
                                                              ->whereIn('kelas_id', $kelasDiajarIds);
                                                    })
                                                    ->sum('progress_point');


        return response()->json([
            'message' => 'Data dashboard ustadz berhasil dimuat',
            'ustadz_info' => new UstadzResource($ustadz),
            'total_santri_diajar' => $totalSantriDiajar,
            'total_pelanggaran' => $totalPelanggaran,
            'total_perizinan_menunggu' => $totalPerizinanMenunggu,
            'jadwal_pelajaran_hari_ini' => JadwalPelajaranResource::collection($jadwalPelajaranHariIni),
            'rekap_kehadiran_santri_diajar_bulan_ini' => $rekapKehadiranSantriDiajar,
            'total_hafalan_santri_diajar' => $totalHafalanSantriDiajar,
        ]);
    }

    /**
     * Metode untuk menampilkan daftar santri yang relevan untuk rapor (index).
     * Endpoint: GET /api/ustadz/rapor
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function showRaporIndex(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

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

        $kelasDiajarIds = JadwalPelajaran::where('ustadz_id', $ustadz->id)
                                        ->pluck('kelas_id')
                                        ->unique();

        if ($kelasDiajarIds->isEmpty()) {
            return response()->json(['message' => 'Ustadz ini tidak mengajar di kelas manapun yang memiliki ID kelas valid.'], 200);
        }

        $santris = Santri::whereIn('kelas_id', $kelasDiajarIds)
                         ->with(['kelas', 'asrama', 'user'])
                         ->orderBy('nama_lengkap')
                         ->get();

        return SantriResource::collection($santris);
    }

    /**
     * Menampilkan detail rapor santri tertentu.
     *
     * @param  int  $santriId
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function showRaporDetail($santriId, Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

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

        $santri = Santri::with([
            'kelas',
            'asrama',
            'user',
            'nilai.mataPelajaran',
            'nilai.ustadzPencatat',
            'kehadiran',
            'pelanggaran',
            'hafalanSantri.jenisHafalanMaster'
        ])->find($santriId);

        if (!$santri) {
            return response()->json(['message' => 'Santri tidak ditemukan.'], 404);
        }

        $kelasDiajarIds = JadwalPelajaran::where('ustadz_id', $ustadz->id)
                                        ->pluck('kelas_id')
                                        ->unique();

        if (!in_array($santri->kelas_id, $kelasDiajarIds->toArray())) {
            return response()->json(['message' => 'Akses tidak sah ke rapor santri ini.'], 403);
        }

        $rataRataNilai = 0;
        $nilaiCollection = $santri->nilai;
        $totalNilaiKumulatif = 0;
        $jumlahMapelDinilai = 0;

        foreach ($nilaiCollection as $item) {
            $count = 0;
            $sum = 0;
            foreach (['nilai_hafalan', 'nilai_pembacaan', 'nilai_pemahaman'] as $field) {
                if (isset($item->$field) && is_numeric($item->$field)) {
                    $sum += $item->$field;
                    $count++;
                }
            }
            if ($count > 0) {
                $totalNilaiKumulatif += ($sum / $count);
                $jumlahMapelDinilai++;
            }
        }
        if ($jumlahMapelDinilai > 0) {
            $rataRataNilai = round($totalNilaiKumulatif / $jumlahMapelDinilai, 2);
        }

        $rekapKehadiran = $santri->kehadiran
            ->groupBy('status_kehadiran')
            ->map(fn($group) => $group->count());

        $totalPelanggaran = $santri->pelanggaran->count();

        $progressHafalan = $santri->hafalanSantri->sum('progress_point');

        return response()->json([
            'message' => 'Data rapor santri berhasil dimuat.',
            'santri_info' => new SantriResource($santri),
            'rata_rata_nilai' => $rataRataNilai,
            'rekap_kehadiran' => $rekapKehadiran,
            'total_pelanggaran' => $totalPelanggaran,
            'progress_hafalan_total' => $progressHafalan,
            'detail_nilai' => NilaiResource::collection($santri->nilai),
            'detail_kehadiran' => KehadiranResource::collection($santri->kehadiran),
            'detail_pelanggaran' => PelanggaranResource::collection($santri->pelanggaran),
            'detail_hafalan' => HafalanSantriResource::collection($santri->hafalanSantri),
        ]);
    }

    /**
     * Menampilkan izin mata pelajaran saya (ustadz).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function izinMapelSaya(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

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

        // Ambil ID mata pelajaran yang diajar oleh ustadz ini
        $mataPelajaranIdsDiajar = JadwalPelajaran::where('ustadz_id', $ustadz->id)
                                                ->pluck('mata_pelajaran_id')
                                                ->unique();

        // Jika tidak ada mata pelajaran yang diajar, tidak ada izin mapel yang relevan
        if ($mataPelajaranIdsDiajar->isEmpty()) {
            return response()->json(['message' => 'Ustadz ini tidak mengajar mata pelajaran apapun yang memiliki izin terkait.', 'data' => []]);
        }

        // Ambil izin mapel yang mapel_id-nya diajar oleh ustadz ini
        // DAN ustadz_id di IzinMapel adalah ustadz yang sedang login
        $izinMapelsQuery = IzinMapel::whereIn('mapel_id', $mataPelajaranIdsDiajar)
                                    ->where('ustadz_id', $ustadz->id) // Filter berdasarkan ustadz penanggung jawab izin mapel
                                    ->with(['perizinan.santri', 'mataPelajaran'])
                                    ->orderByDesc('created_at');

        // DEBUG: Cek SQL yang dihasilkan sebelum dieksekusi
        // dd($izinMapelsQuery->toSql(), $izinMapelsQuery->getBindings()); // Baris ini telah dikomentari

        $izinMapels = $izinMapelsQuery->get();

        return response()->json(['message' => 'Daftar izin mata pelajaran berhasil dimuat.', 'data' => $izinMapels]);
    }

    /**
     * Menyetujui izin mata pelajaran.
     *
     * @param  \App\Models\IzinMapel  $izin
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */

    /**
     * Metode untuk menampilkan daftar perizinan yang perlu disetujui oleh Ustadz.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function ustadzIndexPerizinan(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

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

        $perizinanMenunggu = Perizinan::where('status_persetujuan', 'Menunggu')
                                         ->where('ustadz_penyetuju_id', $ustadz->id)
                                         ->with(['santri.kelas', 'wali'])
                                         ->orderByDesc('created_at')
                                         ->get();

        $perizinanSelesai = Perizinan::whereIn('status_persetujuan', ['Disetujui', 'Ditolak'])
                                         ->where('ustadz_penyetuju_id', $ustadz->id)
                                         ->with(['santri.kelas', 'wali'])
                                         ->orderByDesc('created_at')
                                         ->get();

        return response()->json([
            'message' => 'Daftar perizinan berhasil dimuat.',
            'menunggu_persetujuan' => PerizinanResource::collection($perizinanMenunggu),
            'riwayat_persetujuan' => PerizinanResource::collection($perizinanSelesai),
        ]);
    }

    /**
     * Menampilkan detail perizinan untuk Ustadz.
     *
     * @param  int  $id
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function ustadzShowPerizinan($id, Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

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

        $perizinan = Perizinan::where('id', $id)
                                 ->where('ustadz_penyetuju_id', $ustadz->id)
                                 ->with(['santri.kelas', 'wali', 'izinMapels.mataPelajaran'])
                                 ->first();

        if (!$perizinan) {
            return response()->json(['message' => 'Perizinan tidak ditemukan atau Anda tidak memiliki akses.'], 404);
        }

        return new PerizinanResource($perizinan);
    }

    /**
     * Mengatur status persetujuan perizinan oleh Ustadz.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Perizinan  $perizinan
     * @return \Illuminate\Http\JsonResponse
     */
    public function setStatusPerizinanUstadz(Request $request, Perizinan $perizinan)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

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

        if ($perizinan->ustadz_penyetuju_id !== $ustadz->id) {
            return response()->json(['message' => 'Anda tidak berhak menyetujui perizinan ini.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'status_persetujuan' => ['required', 'string', Rule::in(['Disetujui', 'Ditolak'])],
            'catatan_ustadz' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            DB::transaction(function () use ($request, $perizinan, $ustadz) {
                $perizinan->update([
                    'status_persetujuan' => $request->status_persetujuan,
                    'catatan_ustadz' => $request->catatan_ustadz,
                ]);

                if ($request->status_persetujuan === 'Disetujui') {
                    $this->createIzinKehadiran($perizinan);
                }
            });

            $perizinan->load(['santri', 'wali', 'ustadzPenyetuju']);
            return response()->json(['message' => 'Status perizinan berhasil diperbarui.', 'data' => new PerizinanResource($perizinan)]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan saat memperbarui status perizinan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Metode untuk menolak perizinan oleh Ustadz (alias untuk setStatusPerizinanUstadz dengan status Ditolak).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function ustadzTolakPerizinan(Request $request, $id)
    {
        $perizinan = Perizinan::findOrFail($id);
        $request->merge(['status_persetujuan' => 'Ditolak']);
        return $this->setStatusPerizinanUstadz($request, $perizinan);
    }

    /**
     * Helper function to create 'Izin' attendance records for approved permissions.
     *
     * @param Perizinan $perizinan
     * @return void
     */
    protected function createIzinKehadiran(Perizinan $perizinan)
    {
        $period = CarbonPeriod::create($perizinan->tanggal_mulai_izin, $perizinan->tanggal_selesai_izin);

        foreach ($period as $date) {
            // Cari jadwal pelajaran untuk santri pada tanggal ini
            // Ini mungkin perlu disesuaikan jika ada jadwal pelajaran yang berbeda setiap hari
            $jadwalPelajaranIds = JadwalPelajaran::where('kelas_id', $perizinan->santri->kelas_id)
                                                 ->where('hari', $date->translatedFormat('l')) // Sesuaikan dengan format hari di DB
                                                 ->pluck('id');

            foreach ($jadwalPelajaranIds as $jadwalId) {
                Kehadiran::updateOrCreate(
                    [
                        'santri_id' => $perizinan->santri_id,
                        'jadwal_pelajaran_id' => $jadwalId,
                        'tanggal' => $date->toDateString(),
                    ],
                    [
                        'status_kehadiran' => 'Izin',
                        'keterangan' => 'Izin karena: ' . $perizinan->alasan_izin,
                        // Jika ustadz yang menyetujui adalah pencatat kehadiran,
                        // pastikan kolom 'dicatat_oleh_id' dan 'dicatat_oleh_type' ada di tabel 'kehadiran'
                        'dicatat_oleh_id' => $perizinan->ustadz_penyetuju_id,
                        'dicatat_oleh_type' => Ustadz::class,
                    ]
                );
            }
        }
    }

    /**
     * Menampilkan daftar kehadiran untuk Ustadz.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function ustadzIndexKehadiran(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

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

        $jadwalPelajaranIds = JadwalPelajaran::where('ustadz_id', $ustadz->id)->pluck('id');

        $kehadiran = Kehadiran::whereIn('jadwal_pelajaran_id', $jadwalPelajaranIds)
                                 ->with(['santri', 'jadwalPelajaran.mataPelajaran'])
                                 ->orderByDesc('tanggal')
                                 ->get();

        return KehadiranResource::collection($kehadiran);
    }

    /**
     * Mengambil data untuk form isi presensi.
     *
     * @param  \App\Models\JadwalPelajaran  $jadwal
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function formIsiPresensi(JadwalPelajaran $jadwal, Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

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

        if ($jadwal->ustadz_id !== $ustadz->id) {
            return response()->json(['message' => 'Anda tidak berhak mengisi presensi untuk jadwal ini.'], 403);
        }

        $santris = Santri::where('kelas_id', $jadwal->kelas_id)->get();

        $tanggalHariIni = Carbon::today()->toDateString();
        $dataPresensi = $santris->map(function ($santri) use ($jadwal, $tanggalHariIni) {
            $kehadiran = Kehadiran::where('santri_id', $santri->id)
                                 ->where('jadwal_pelajaran_id', $jadwal->id)
                                 ->where('tanggal', $tanggalHariIni)
                                 ->first();

            return [
                'santri_id' => $santri->id,
                'nama_santri' => $santri->nama_santri,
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
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $jadwal_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function simpanPresensi(Request $request, $jadwal_id)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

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

        $jadwal = JadwalPelajaran::find($jadwal_id);

        if (!$jadwal || $jadwal->ustadz_id !== $ustadz->id) {
            return response()->json(['message' => 'Jadwal tidak ditemukan atau Anda tidak berhak mengisi presensi untuk jadwal ini.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'tanggal' => 'required|date',
            'data_presensi' => 'required|array',
            'data_presensi.*.santri_id' => 'required|exists:santri,id',
            'data_presensi.*.status_kehadiran' => ['required', 'string', Rule::in(['Hadir', 'Izin', 'Sakit', 'Absen'])],
            'data_presensi.*.keterangan' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            DB::transaction(function () use ($request, $jadwal, $ustadz) {
                $isUstadzMengajarMapel = JadwalPelajaran::where('ustadz_id', $ustadz->id)
                                                        ->where('mata_pelajaran_id', $jadwal->mata_pelajaran_id)
                                                        ->exists();

                if (!$isUstadzMengajarMapel) {
                    throw new \Exception('Anda tidak berhak mengisi presensi untuk mata pelajaran ini karena tidak mengajar mata pelajaran ini.');
                }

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
     * Menampilkan daftar nilai untuk Ustadz.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function ustadzIndexNilai(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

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

        $mataPelajaranIds = JadwalPelajaran::where('ustadz_id', $ustadz->id)
                                          ->pluck('mata_pelajaran_id')
                                          ->unique();

        if ($mataPelajaranIds->isEmpty()) {
            return response()->json(['message' => 'Ustadz ini tidak mengajar mata pelajaran apapun yang memiliki ID mata pelajaran valid.'], 200);
        }

        $nilais = Nilai::whereIn('mata_pelajaran_id', $mataPelajaranIds)
                         ->with(['santri', 'mataPelajaran'])
                         ->orderByDesc('created_at')
                         ->paginate(10);

        return NilaiResource::collection($nilais);
    }

    /**
     * Mengambil data untuk form input nilai berdasarkan mata pelajaran.
     *
     * @param  \App\Models\MataPelajaran  $mapel
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function inputNilaiByMapel(MataPelajaran $mapel, Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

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

        $santris = Santri::whereIn('kelas_id', $kelasIdsMapelDiajar)->get();

        $dataNilai = $santris->map(function ($santri) use ($mapel) {
            $nilai = Nilai::where('santri_id', $santri->id)
                         ->where('mata_pelajaran_id', $mapel->id)
                         ->first();

            return [
                'santri_id' => $santri->id,
                'nama_santri' => $santri->nama_santri,
                'nilai_hafalan' => $nilai ? $nilai->nilai_hafalan : null,
                'nilai_pembacaan' => $nilai ? $nilai->nilai_pembacaan : null,
                'nilai_pemahaman' => $nilai ? $nilai->nilai_pemahaman : null,
                'nilai_id' => $nilai ? $nilai->id : null,
            ];
        });

        return response()->json([
            'message' => 'Data form input nilai berhasil dimuat.',
            'mata_pelajaran' => new MataPelajaranResource($mapel),
            'data_nilai_santri' => $dataNilai,
        ]);
    }

    /**
     * Menyimpan nilai santri.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storeUstadzNilai(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        if (!$user || !$user->hasRole('Ustadz')) {
            return response()->json(['message' => 'Unauthorized. Ustadz access required.'], 403);
        }

        $ustadz = null;
        if ($user->related_entity_type === 'App\\Models\\Ustadz' && $user->related_entity_id) {
            $ustadz = Ustadz::find($user->related_entity_id);
        }

        if (!$ustadz) {
            return response()->json(['message' => 'Data ustadz tidak ditemukan.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'santri_id' => 'required|exists:santri,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'nilai_hafalan' => 'nullable|numeric|min:0|max:100',
            'nilai_pembacaan' => 'nullable|numeric|min:0|max:100',
            'nilai_pemahaman' => 'nullable|numeric|min:0|max:100',
            'semester' => 'required|string|max:255',
            'tahun_ajaran' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            DB::transaction(function () use ($request, $ustadz) {
                $isUstadzMengajarMapel = JadwalPelajaran::where('ustadz_id', $ustadz->id)
                                                        ->where('mata_pelajaran_id', $request->mata_pelajaran_id)
                                                        ->exists();

                if (!$isUstadzMengajarMapel) {
                    throw new \Exception('Anda tidak berhak mengisi nilai untuk mata pelajaran ini karena tidak mengajar mata pelajaran ini.');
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
                        'ustadz_pencatat_id' => $ustadz->id,
                    ]
                );
            });

            return response()->json(['message' => 'Nilai berhasil disimpan.'], 201);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan saat menyimpan nilai: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Menampilkan semua jadwal (pelajaran dan pengurus).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAllSchedules(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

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

        $jadwalPelajaran = JadwalPelajaran::where('ustadz_id', $ustadz->id)
                                         ->with(['mataPelajaran', 'kelas'])
                                         ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
                                         ->orderBy('jam_mulai')
                                         ->get();

        $jadwalPengurus = $ustadz->jadwalPengurus()
                                 ->with(['kepengurusan', 'santriAnggota', 'ustadzAnggota'])
                                 ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
                                 ->orderBy('waktu')
                                 ->get();

        return response()->json([
            'message' => 'Daftar jadwal berhasil dimuat.',
            'jadwal_pelajaran' => JadwalPelajaranResource::collection($jadwalPelajaran),
            'jadwal_pengurus' => JadwalPengurusResource::collection($jadwalPengurus),
        ]);
    }

    /**
     * Menampilkan jadwal imam.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
     public function showImamSchedules(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Ustadz')) {
            return response()->json(['message' => 'Unauthorized. Ustadz access required.'], 403);
        }

        $ustadz = $user->ustadz;

        if (!$ustadz) {
            return response()->json(['message' => 'Data ustadz tidak ditemukan untuk akun ini.'], 404);
        }

        // PERBAIKAN: Menggunakan relasi morphedByMany 'ustadzAnggota'
        $jadwalImam = JadwalPengurus::whereHas('ustadzAnggota', function ($query) use ($ustadz) {
            $query->where('ustadz.id', $ustadz->id); // Asumsi tabel ustadz memiliki kolom 'id'
        })
        ->with(['kepengurusan', 'santriAnggota', 'ustadzAnggota']) // Memuat relasi yang relevan
        ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
        ->orderBy('waktu')
        ->get();

        return response()->json([
            'message' => 'Jadwal imam berhasil dimuat.',
            'jadwal_imam' => JadwalPengurusResource::collection($jadwalImam),
        ]);
    }
    public function nilai(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Ustadz')) {
            return response()->json(['message' => 'Unauthorized. Ustadz access required.'], 403);
        }

        // Ambil semua data nilai atau filter sesuai kebutuhan Ustadz
        // Pastikan relasi 'santri', 'mataPelajaran', dan 'ustadzPencatat' dimuat
        $nilai = Nilai::with(['santri', 'mataPelajaran', 'ustadzPencatat']) 
                       ->orderByDesc('created_at') 
                       ->paginate(10); // Atau gunakan get() jika tidak ada pagination

        return NilaiResource::collection($nilai);
    }
}