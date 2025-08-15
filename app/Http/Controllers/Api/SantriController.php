<?php

namespace App\Http\Controllers\Api; // Ini adalah namespace yang benar

use App\Http\Controllers\Controller;
use App\Models\Santri;
use App\Models\Kelas;
use App\Models\Asrama;
use App\Models\User;
use App\Models\Role;
use App\Models\Wali;
use App\Models\Kehadiran;
use App\Models\HafalanSantri;
use App\Models\MataPelajaran;
use App\Models\Kepengurusan;
use App\Models\JadwalPengurus;
use App\Models\Nilai;
use App\Models\Pelanggaran;
use App\Models\Perizinan;
use App\Models\JadwalPelajaran;
use App\Models\IzinMapel; // Import model IzinMapel
use App\Models\Ustadz; // Import model Ustadz untuk mencari ustadz pengampu
use App\Models\Pembayaran; // Import model Pembayaran untuk menampilkan riwayat pembayaran

// Import Resources
use App\Http\Resources\SantriResource;
use App\Http\Resources\JadwalPelajaranResource;
use App\Http\Resources\KehadiranResource;
use App\Http\Resources\NilaiResource;
use App\Http\Resources\PelanggaranResource;
use App\Http\Resources\PerizinanResource;
use App\Http\Resources\HafalanSantriResource;
use App\Http\Resources\KepengurusanResource;
use App\Http\Resources\JadwalPengurusResource;
use App\Http\Resources\PembayaranResource;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth; // Pastikan ini ada

class SantriController extends Controller
{
    /**
     * Menampilkan daftar semua santri.
     * Dapat difilter berdasarkan peran pengguna yang terautentikasi.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        // Hanya Admin yang bisa mengakses semua santri dengan paginasi
        if ($request->user()->hasRole('Admin')) {
            $santris = Santri::with(['kelas', 'asrama', 'user'])->latest()->paginate(10);
            return SantriResource::collection($santris);
        }

        // Wali Santri hanya bisa melihat santri yang terhubung dengannya
        if ($request->user()->hasRole('Wali Santri')) {
            $wali = Wali::where('user_id', $request->user()->id)->first();

            if (!$wali) {
                return response()->json(['message' => 'Profil wali tidak ditemukan untuk pengguna ini.'], 404);
            }

            $santris = Santri::where('wali_id', $wali->id)
                             ->with(['kelas', 'asrama', 'user'])
                             ->latest()
                             ->get();

            if ($santris->isEmpty()) {
                return response()->json(['message' => 'Tidak ada santri yang terhubung dengan wali ini.'], 404);
            }
            return SantriResource::collection($santris);
        }

        // Jika peran tidak diizinkan
        return response()->json(['message' => 'Akses tidak sah.'], 403);
    }

    /**
     * Menampilkan detail santri tertentu.
     * Akses terbatas untuk santri itu sendiri atau admin.
     *
     * @param  \App\Models\Santri  $santri
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Santri $santri, Request $request)
    {
        // Jika user yang login adalah santri, pastikan mereka hanya melihat profil mereka sendiri
        if ($request->user()->hasRole('Santri') && $request->user()->id !== $santri->user_id) {
            return response()->json(['message' => 'Akses tidak sah ke profil santri ini.'], 403);
        }

        // Pastikan relasi yang di-load juga menggunakan nama yang benar
        $santri->load(['user', 'kelas', 'asrama', 'nilai', 'kehadiran', 'pelanggaran', 'perizinan', 'hafalanSantri']);
        return new SantriResource($santri);
    }

    /*
    |--------------------------------------------------------------------------
    | Metode Khusus untuk Dashboard dan Informasi Santri (Untuk peran Santri)
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan halaman dashboard untuk santri yang sedang login.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function dashboardSantri(Request $request)
    {
        $user = Auth::user();

        // Pastikan user terhubung dengan entitas santri
        if (is_null($user->related_entity_id) || $user->related_entity_type !== Santri::class) {
            $santri = Santri::where('user_id', $user->id)->first();
            if ($santri) {
                $user->related_entity_id = $santri->id;
                $user->related_entity_type = Santri::class;
                $user->save();
                if (is_null($santri->user_id)) {
                    $santri->user_id = $user->id;
                    $santri->save();
                }
            } else {
                return response()->json(['message' => 'Data santri tidak ditemukan untuk user ini. Silakan hubungi admin.'], 404);
            }
        }

        $santri = $user->santri; // Menggunakan relasi santri dari model User

        if (!$santri) {
            return response()->json(['message' => 'Data santri tidak ditemukan untuk user ini. Silakan hubungi admin.'], 404);
        }

        // Cek apakah santri adalah pengurus aktif
        $pengurusAktif = Kepengurusan::where('santri_id', $santri->id)
                                     ->where('is_active', true)
                                     ->first();
        $isPengurusAktif = !is_null($pengurusAktif);

        Carbon::setLocale('id');
        $hariIni = Carbon::today()->translatedFormat('l');

        // Jadwal Pelajaran Hari Ini
        $jadwalPelajaranHariIni = JadwalPelajaran::where('kelas_id', $santri->kelas_id)
                                                 ->where('hari', $hariIni)
                                                 ->with(['mataPelajaran', 'ustadz'])
                                                 ->orderBy('jam_mulai')
                                                 ->get();

        // Jadwal Pengurus Hari Ini (jika santri adalah pengurus)
        $jadwalPengurusHariIni = collect();
        if ($isPengurusAktif) {
            $rawJadwalPengurus = JadwalPengurus::where('hari', $hariIni)
                ->whereHas('santriAnggota', function ($q) use ($santri) {
                    $q->where('santri.id', $santri->id);
                })
                ->with(['kepengurusan.santri', 'santriAnggota', 'ustadzAnggota'])
                ->orderBy('waktu', 'asc')
                ->get();
            $jadwalPengurusHariIni = $rawJadwalPengurus->groupBy('kepengurusan.jabatan');
        }


        $bulanIni = now()->month;
        $tahunIni = now()->year;

        // Rekap Kehadiran Bulan Ini
        $rekapKehadiran = Kehadiran::where('santri_id', $santri->id)
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->selectRaw('SUM(CASE WHEN status_kehadiran = "Hadir" THEN 1 ELSE 0 END) as hadir')
            ->selectRaw('SUM(CASE WHEN status_kehadiran = "Izin" THEN 1 ELSE 0 END) as izin')
            ->selectRaw('SUM(CASE WHEN status_kehadiran = "Sakit" THEN 1 ELSE 0 END) as sakit')
            ->selectRaw('SUM(CASE WHEN status_kehadiran = "Absen" THEN 1 ELSE 0 END) as alpha')
            ->first() ?? (object)['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0];

        // Rata-rata Nilai
        $rataRataNilai = 0;
        $nilaiCollection = $santri->nilai()->get();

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

        // Total Pelanggaran
        $totalPelanggaran = $santri->pelanggaran()->count();

        // Status Perizinan Terbaru
        $statusPerizinanTerbaru = $santri->perizinan()->latest('created_at')->value('status_persetujuan') ?? 'Tidak ada';

        // Jumlah Izin Pending
        $jumlahIzinPending = Perizinan::where('santri_id', $santri->id)->where('status_persetujuan', 'Menunggu')->count();

        // Progress Hafalan (total progress_point)
        $progressHafalan = HafalanSantri::where('santri_id', $santri->id)->sum('progress_point');

        // Load relasi yang dibutuhkan untuk SantriResource
        $santri->loadMissing(['kelas', 'asrama']);

        return response()->json([
            'message' => 'Data dashboard santri berhasil dimuat',
            'data' => new SantriResource($santri),
            'rekap_kehadiran' => $rekapKehadiran,
            'rata_rata_nilai' => $rataRataNilai,
            'total_pelanggaran' => $totalPelanggaran,
            'status_perizinan_terbaru' => $statusPerizinanTerbaru,
            'jumlah_izin_pending' => $jumlahIzinPending,
            'progress_hafalan_total' => $progressHafalan,
            'jadwal_pelajaran_hari_ini' => JadwalPelajaranResource::collection($jadwalPelajaranHariIni),
            'jadwal_pengurus_hari_ini' => $jadwalPengurusHariIni->mapWithKeys(function ($group, $jabatan) {
                return [$jabatan => JadwalPengurusResource::collection($group)];
            }),
            'is_pengurus_aktif' => $isPengurusAktif,
            'pengurus_aktif_info' => $isPengurusAktif ? new KepengurusanResource($pengurusAktif) : null,
        ]);
    }

    /**
     * Metode untuk menampilkan jadwal pelajaran santri.
     * Dapat difilter berdasarkan rentang tanggal untuk "Izin Mapel".
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function showJadwal(Request $request)
    {
        $santri = Auth::user()->santri;

        if (!$santri) {
            return response()->json(['message' => 'Data santri tidak ditemukan untuk akun ini.'], 404);
        }

        if (!$santri->kelas_id) {
            return response()->json(['message' => 'Kelas tidak ditemukan untuk santri ini.'], 404);
        }

        $query = JadwalPelajaran::where('kelas_id', $santri->kelas_id)
                                 ->with(['mataPelajaran', 'ustadz']);

        // Filter berdasarkan tanggal jika disediakan
        if ($request->has('tanggal_mulai_izin') && $request->has('tanggal_selesai_izin')) {
            $tanggalMulai = Carbon::parse($request->tanggal_mulai_izin);
            $tanggalSelesai = Carbon::parse($request->tanggal_selesai_izin);

            $period = CarbonPeriod::create($tanggalMulai, $tanggalSelesai);
            $hariDalamRentang = [];
            foreach ($period as $date) {
                $hariDalamRentang[] = $date->translatedFormat('l'); // 'Senin', 'Selasa', dst.
            }
            $hariDalamRentang = array_unique($hariDalamRentang); // Pastikan hari unik

            $query->whereIn('hari', $hariDalamRentang);
        }

        // Mengurutkan jadwal berdasarkan hari dan jam
        $jadwal = $query->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
                         ->orderBy('jam_mulai', 'asc')
                         ->get();

        // Mengelompokkan jadwal berdasarkan hari
        $jadwalGroupedByDay = $jadwal->groupBy('hari');

        return response()->json([
            'message' => 'Jadwal pelajaran berhasil dimuat.',
            'data' => $jadwalGroupedByDay->mapWithKeys(function ($items, $day) {
                return [$day => JadwalPelajaranResource::collection($items)];
            }),
        ]);
    }

    /**
     * Metode untuk menampilkan nilai-nilai santri.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function showNilai(Request $request)
    {
        $santri = Auth::user()->santri;

        if (!$santri) {
            return response()->json(['message' => 'Data santri tidak ditemukan untuk akun ini.'], 404);
        }

        $nilais = Nilai::where('santri_id', $santri->id)
                       ->with('mataPelajaran', 'ustadzPencatat')
                       ->orderBy('tahun_ajaran', 'desc')
                       ->orderBy('semester', 'desc')
                       ->get();

        return NilaiResource::collection($nilais);
    }

    /**
     * Metode untuk menampilkan riwayat kehadiran santri secara detail.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function showKehadiranPribadi(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->santri) {
            return response()->json(['message' => 'Data santri tidak ditemukan untuk akun ini.'], 404);
        }

        $santri = $user->santri;

        $kehadiranPribadi = Kehadiran::where('santri_id', $santri->id)
                                     ->with(['jadwalPelajaran.mataPelajaran'])
                                     ->orderBy('tanggal', 'desc')
                                     ->paginate(10);

        return KehadiranResource::collection($kehadiranPribadi);
    }

    /**
     * Metode untuk menampilkan catatan pelanggaran santri.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function showPelanggaran(Request $request)
    {
        $santri = Auth::user()->santri;

        if (!$santri) {
            return response()->json(['message' => 'Data santri tidak ditemukan untuk akun ini.'], 404);
        }

        $pelanggaran = Pelanggaran::where('santri_id', $santri->id)
                                   ->orderBy('tanggal_pelanggaran', 'desc')
                                   ->get();

        return PelanggaranResource::collection($pelanggaran);
    }

    /**
     * Metode untuk menampilkan daftar perizinan santri.
     * Untuk API, ini akan mengembalikan daftar perizinan yang sudah ada.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function showPerizinan(Request $request)
    {
        $santri = Auth::user()->santri;

        if (!$santri) {
            return response()->json(['message' => 'Data santri tidak ditemukan untuk akun ini.'], 404);
        }

        // Hapus 'jenisIzin' dari array 'with' karena tidak ada relasi dengan nama tersebut di model Perizinan
        $semuaPerizinan = Perizinan::where('santri_id', $santri->id)
                                   ->with('wali', 'ustadzPenyetuju', 'izinMapels.mataPelajaran') // <-- Hapus 'jenisIzin' di sini
                                   ->orderByDesc('created_at')
                                   ->get();

        return PerizinanResource::collection($semuaPerizinan);
    }

    /**
     * Menyimpan pengajuan perizinan dari Santri.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storePerizinanSantri(Request $request)
    {
        $user = Auth::user();
        $santri = $user->santri;

        if (!$santri) {
            return response()->json(['message' => 'Data santri tidak ditemukan.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'jenis_izin' => ['required', 'string', Rule::in(['Izin Pulang', 'Izin Sakit', 'Izin Mapel', 'Lain-lain'])],
            'alasan_izin' => 'required|string|max:1000',
            'tanggal_mulai_izin' => 'required|date',
            'tanggal_selesai_izin' => 'required|date|after_or_equal:tanggal_mulai_izin',
            'ustadz_penyetuju_id' => 'nullable|exists:users,id',
            'mata_pelajaran_ids' => 'nullable|array',
            'mata_pelajaran_ids.*' => 'exists:mata_pelajaran,id',
            'jam_ke' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            $ustadzIdPenyetuju = $request->ustadz_penyetuju_id;
            if (is_null($ustadzIdPenyetuju)) {
                $ustadzRandom = Ustadz::inRandomOrder()->first();
                if (!$ustadzRandom) {
                    throw new \Exception('Tidak ada ustadz yang tersedia untuk memproses izin.');
                }
                $ustadzIdPenyetuju = $ustadzRandom->id;
            } else {
                $targetUstadz = Ustadz::where('user_id', $request->ustadz_penyetuju_id)->first();
                if ($targetUstadz) {
                    $ustadzIdPenyetuju = $targetUstadz->id;
                } else {
                    $ustadzIdPenyetuju = $request->ustadz_penyetuju_id;
                }
            }


            $perizinan = Perizinan::create([
                'santri_id' => $santri->id,
                'wali_id' => $santri->wali->id ?? null,
                'ustadz_penyetuju_id' => $ustadzIdPenyetuju,
                'tanggal_pengajuan' => Carbon::now(),
                'tanggal_mulai_izin' => $request->tanggal_mulai_izin,
                'tanggal_selesai_izin' => $request->tanggal_selesai_izin,
                'jenis_izin' => $request->jenis_izin,
                'alasan_izin' => $request->alasan_izin,
                'status_persetujuan' => 'Menunggu',
            ]);

            // Logika khusus untuk Izin Mapel
            if ($request->jenis_izin === 'Izin Mapel' && !empty($request->mata_pelajaran_ids)) {
                foreach ($request->mata_pelajaran_ids as $mapelId) {
                    $ustadzPengajarMapel = JadwalPelajaran::where('mata_pelajaran_id', $mapelId)
                                                           ->where('kelas_id', $santri->kelas_id)
                                                           ->first();

                    $ustadzIdForIzinMapel = null;
                    if ($ustadzPengajarMapel) {
                        $ustadzIdForIzinMapel = $ustadzPengajarMapel->ustadz_id;
                    } else {
                        $ustadzIdForIzinMapel = $ustadzIdPenyetuju;
                    }

                    IzinMapel::create([
                        'perizinan_id' => $perizinan->id,
                        'mapel_id' => $mapelId,
                        'ustadz_id' => $ustadzIdForIzinMapel,
                        'kelas_id' => $santri->kelas_id,
                        'jam_ke' => $request->jam_ke ?? 0,
                        'tanggal' => $request->tanggal_mulai_izin,
                        'status' => 'Menunggu',
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'message' => 'Pengajuan izin Anda berhasil dikirim! Menunggu persetujuan.',
                'data' => new PerizinanResource($perizinan->load(['wali', 'ustadzPenyetuju', 'izinMapels.mataPelajaran']))
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Terjadi kesalahan saat mengajukan izin: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Menampilkan halaman informasi profil anak untuk Wali Santri.
     * Mengambil data santri yang terkait dengan user wali.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function waliInfo(Request $request)
    {
        $user = Auth::user();

        $wali = Wali::where('user_id', $user->id)->first();

        if (!$wali) {
            return response()->json(['message' => 'Profil Wali tidak ditemukan untuk pengguna ini.'], 404);
        }

        $santris = Santri::where('wali_id', $wali->id)
                         ->with(['kelas', 'asrama', 'user'])
                         ->get();

        if ($santris->isEmpty()) {
            return response()->json(['message' => 'Tidak ada santri yang terhubung dengan wali ini.'], 404);
        }

        return SantriResource::collection($santris);
    }

    /**
     * Menampilkan progres hafalan santri.
     * Mengembalikan data dalam format JSON untuk chart.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function showHafalanProgress(Request $request)
    {
        $user = Auth::user();
        $santri = $user->santri;

        if (!$santri) {
            return response()->json(['message' => 'Akun ini tidak terkait dengan data santri.'], 404);
        }

        // Memuat data hafalan santri dengan relasi jenisHafalanMaster
        // Pastikan relasi jenisHafalanMaster di model HafalanSantri menunjuk ke MataPelajaran
        $hafalanData = HafalanSantri::where('santri_id', $santri->id)
                                   ->with('jenisHafalanMaster') // Ini akan memuat model MataPelajaran
                                   ->get();

        $formattedHafalanData = [];
        foreach ($hafalanData as $hafalan) {
            if ($hafalan->jenisHafalanMaster) {
                $formattedHafalanData[] = [
                    'id' => $hafalan->id,
                    // PERBAIKAN UTAMA DI SINI: Akses nama_pelajaran atau nama_mapel dari MataPelajaran
                    'nama_kitab' => $hafalan->jenisHafalanMaster->nama_pelajaran ?? $hafalan->jenisHafalanMaster->nama_mapel ?? 'Nama Kitab Tidak Ditemukan',
                    'progress_point' => $hafalan->progress_point,
                    'total_target_units' => $hafalan->jenisHafalanMaster->total_halaman_ayat_bait,
                    'unit_type' => $hafalan->jenisHafalanMaster->unit_type ?? 'Bait',
                    'percentage' => $hafalan->getProgressPercentageAttribute(),
                ];
            }
        }

        return response()->json([
            'message' => 'Data progres hafalan berhasil dimuat.',
            'santri_info' => new SantriResource($santri),
            'data' => $formattedHafalanData, // Mengubah 'chart_data' menjadi 'data'
        ]);
    }

    public function showPembayaran(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('Santri')) {
            return response()->json(['message' => 'Unauthorized. Santri access required.'], 403);
        }

        $santri = $user->santri; // Asumsi relasi 'santri' ada di model User

        if (!$santri) {
            return response()->json(['message' => 'Data santri tidak ditemukan untuk user ini.'], 404);
        }

        // Ambil riwayat pembayaran untuk santri ini
        $pembayaran = Pembayaran::where('santri_id', $santri->id)
                                 ->with(['santri'])
                                 ->latest('tanggal_bayar')
                                 ->paginate(10);

        if ($pembayaran->isEmpty()) {
            return response()->json(['message' => 'Tidak ada catatan pembayaran untuk santri ini.'], 404);
        }

        return PembayaranResource::collection($pembayaran);
    }
    public function getMapelByDate(Request $request)
    {
        $santri = Auth::user()->santri;

        if (!$santri) {
            return response()->json(['message' => 'Data santri tidak ditemukan untuk akun ini.'], 404);
        }

        if (!$santri->kelas_id) {
            return response()->json(['message' => 'Santri tidak terdaftar di kelas manapun.'], 400);
        }

        try {
            // Ambil semua jadwal pelajaran untuk kelas santri
            // Eager load relasi mataPelajaran untuk mendapatkan nama mapel
            $jadwalPelajaran = JadwalPelajaran::where('kelas_id', $santri->kelas_id)
                                            ->with('mataPelajaran') // Asumsi ada relasi mataPelajaran di JadwalPelajaran
                                            ->get();

            // Ambil mata pelajaran unik dari jadwal yang ditemukan
            $mapelUnik = $jadwalPelajaran->map(function($item) {
                // Pastikan item->mataPelajaran ada dan memiliki properti nama_pelajaran atau nama_mapel
                return [
                    'id' => $item->mataPelajaran->id ?? null,
                    'nama_mapel' => $item->mataPelajaran->nama_pelajaran ?? $item->mataPelajaran->nama_mapel ?? 'Nama Mapel Tidak Ditemukan',
                ];
            })->unique('id')->values(); // Pastikan unik berdasarkan ID dan reset keys

            if ($mapelUnik->isEmpty()) {
                return response()->json([
                    'message' => 'Tidak ada mata pelajaran ditemukan untuk kelas Anda.',
                    'data' => []
                ], 200);
            }

            return response()->json([
                'message' => 'Mata pelajaran berhasil dimuat.',
                'data' => $mapelUnik
            ], 200);

        } catch (\Exception $e) {
            // Log error untuk debugging di server
            \Log::error('Error in getMapelByDate: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            return response()->json(['message' => 'Terjadi kesalahan server saat memuat mata pelajaran.', 'error' => $e->getMessage()], 500);
        }
    }

}
