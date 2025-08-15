<?php

namespace App\Http\Controllers\Api\Ustadz; // Perbaikan: Menggunakan \ bukan ->

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Santri;
use App\Models\HafalanSantri; 
use App\Models\JadwalPelajaran;
use App\Models\Ustadz; 
use App\Models\MataPelajaran; // Model MataPelajaran sudah diimpor

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class HafalanSetoranController extends Controller 
{
    /**
     * Get a list of "Hafalan" subjects for the logged-in Ustadz.
     * Endpoint: GET /api/ustadz/mata-pelajaran-hafalan
     */
    public function getMataPelajaranHafalan()
    {
        try {
            $user = Auth::user(); // Perbaikan: Menggunakan ::user()
            if (!$user || !$user->hasRole('Ustadz')) {
                return response()->json(['message' => 'Unauthorized. Ustadz access required.'], 403);
            }

            $ustadz = $user->ustadz; 
            
            if (!$ustadz) {
                return response()->json(['message' => 'Data ustadz tidak ditemukan.'], 404);
            }

            // Ambil ID mata pelajaran yang diampu oleh ustadz ini dari tabel jadwal_pelajaran
            $mapelIdsDiampu = JadwalPelajaran::where('ustadz_id', $ustadz->id)
                                                ->pluck('mata_pelajaran_id')
                                                ->unique()
                                                ->toArray();

            // Ambil semua mata pelajaran yang bertanda is_hafalan_book = true
            // DAN yang ID-nya ada di daftar mata pelajaran yang diampu ustadz
            $mataPelajaran = MataPelajaran::where('is_hafalan_book', true)
                                            ->whereIn('id', $mapelIdsDiampu)
                                            ->get();
            
            return response()->json([
                'message' => 'Daftar mata pelajaran hafalan berhasil dimuat.',
                'data' => $mataPelajaran,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in HafalanSetoranController@getMataPelajaranHafalan: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'message' => 'Gagal memuat daftar mata pelajaran hafalan.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    /**
     * Display a listing of the hafalan for Ustadz (filtered by mapel_id).
     * Endpoint: GET /api/ustadz/hafalan-santri?mapel_id={id}
     */
    public function indexByUstadz(Request $request)
    {
        try {
            $mapelId = $request->query('mapel_id');

            if (!$mapelId) {
                return response()->json(['message' => 'Parameter mapel_id diperlukan.'], 400);
            }

            // Ambil semua data hafalan santri yang terkait dengan mapelId
            // dan yang diampu oleh ustadz yang login (jika diperlukan filter lebih lanjut)
            // Mengubah 'jenisHafalanMaster' menjadi 'mataPelajaranHafalan' (sesuai relasi baru di model HafalanSantri)
            $hafalanList = HafalanSantri::with(['santri.kelas', 'mataPelajaranHafalan'])
                                            ->where('jenis_hafalan_master_id', $mapelId)
                                            ->orderBy('tanggal_setoran', 'desc')
                                            ->get();

            // Format data untuk respons frontend
            $formattedHafalan = $hafalanList->map(function ($hafalan) {
                return [
                    'id' => $hafalan->id,
                    'santri_id' => $hafalan->santri_id,
                    'santri' => [
                        'nama_lengkap' => $hafalan->santri->nama_lengkap ?? 'N/A',
                        'nis' => $hafalan->santri->nis ?? 'N/A',
                        'kelas' => $hafalan->santri->kelas ? ['nama_kelas' => $hafalan->santri->kelas->nama_kelas] : null,
                    ],
                    'jenis_hafalan_master_id' => $hafalan->jenis_hafalan_master_id,
                    // Mengakses 'nama_mapel' dari relasi 'mataPelajaranHafalan'
                    'jenis_hafalan_master' => [
                        'nama_jenis' => $hafalan->mataPelajaranHafalan->nama_mapel ?? 'N/A',
                    ],
                    'progress_point' => $hafalan->progress_point,
                    'total_target' => $hafalan->total_target, 
                    'progress_percentage' => $hafalan->progress_percentage, 
                    'tanggal_setoran' => $hafalan->tanggal_setoran ? $hafalan->tanggal_setoran->format('Y-m-d') : null,
                    'last_updated_by_ustadz_id' => $hafalan->last_updated_by_ustadz_id,
                    'created_at' => $hafalan->created_at ? $hafalan->created_at->format('Y-m-d H:i:s') : null,
                    'updated_at' => $hafalan->updated_at ? $hafalan->updated_at->format('Y-m-d H:i:s') : null,
                ];
            });

            return response()->json([
                'message' => 'Daftar hafalan santri berhasil dimuat.',
                'data' => $formattedHafalan,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in HafalanSetoranController@indexByUstadz: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'message' => 'Gagal memuat daftar hafalan santri.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified hafalan santri for editing, filtered by jenis_hafalan_master_id.
     * Endpoint: GET /api/ustadz/hafalan-santri/{santri}/edit?jenis_hafalan_master_id={id}
     */
    public function editProgress(Request $request, string $santriId) 
    {
        try {
            $jenisHafalanMasterId = $request->query('jenis_hafalan_master_id');

            if (!$jenisHafalanMasterId) {
                return response()->json(['message' => 'Parameter jenis_hafalan_master_id diperlukan.'], 400);
            }

            // Mengambil hafalan terakhir untuk santri tertentu dan jenis hafalan tertentu
            // Mengubah 'jenisHafalanMaster' menjadi 'mataPelajaranHafalan' (sesuai relasi baru di model HafalanSantri)
            $hafalan = HafalanSantri::where('santri_id', $santriId)
                                        ->where('jenis_hafalan_master_id', $jenisHafalanMasterId)
                                        ->with(['santri.kelas', 'mataPelajaranHafalan'])
                                        ->latest('tanggal_setoran') 
                                        ->first();

            if (!$hafalan) {
                // Jika tidak ada hafalan, kembalikan data santri saja
                $santri = Santri::with('kelas')->find($santriId);
                if (!$santri) {
                    return response()->json(['message' => 'Santri tidak ditemukan.'], 404);
                }
                // Jika santri ditemukan tapi belum ada hafalan untuk jenis ini, kembalikan struktur data kosong
                return response()->json([
                    'message' => 'Santri ditemukan, tetapi belum ada data hafalan untuk jenis ini.',
                    'data' => [ 
                        'santri_id' => $santri->id,
                        'santri' => [
                            'nama_lengkap' => $santri->nama_lengkap ?? 'N/A',
                            'nis' => $santri->nis ?? 'N/A',
                            'kelas' => $santri->kelas ? ['nama_kelas' => $santri->kelas->nama_kelas] : null,
                        ],
                        'jenis_hafalan_master_id' => (int)$jenisHafalanMasterId, // Pastikan ini terisi
                        'progress_point' => null,
                        'total_target' => null, 
                        'progress_percentage' => null, 
                        'tanggal_setoran' => null,
                        'last_updated_by_ustadz_id' => null,
                        'created_at' => null, 
                        'updated_at' => null, 
                    ]
                ], 200);
            }

            // Format data hafalan santri
            $formattedHafalan = [
                'id' => $hafalan->id,
                'santri_id' => $hafalan->santri_id,
                'santri' => [
                    'nama_lengkap' => $hafalan->santri->nama_lengkap ?? 'N/A',
                    'nis' => $hafalan->santri->nis ?? 'N/A',
                    'kelas' => $hafalan->santri->kelas ? ['nama_kelas' => $hafalan->santri->kelas->nama_kelas] : null,
                ],
                'jenis_hafalan_master_id' => $hafalan->jenis_hafalan_master_id,
                // Mengakses 'nama_mapel' dari relasi 'mataPelajaranHafalan'
                'jenis_hafalan_master' => [
                    'nama_jenis' => $hafalan->mataPelajaranHafalan->nama_mapel ?? 'N/A',
                ],
                'progress_point' => $hafalan->progress_point,
                'total_target' => $hafalan->total_target,
                'progress_percentage' => $hafalan->progress_percentage,
                'tanggal_setoran' => $hafalan->tanggal_setoran ? $hafalan->tanggal_setoran->format('Y-m-d') : null,
                'last_updated_by_ustadz_id' => $hafalan->last_updated_by_ustadz_id,
                'created_at' => $hafalan->created_at ? $hafalan->created_at->format('Y-m-d H:i:s') : null,
                'updated_at' => $hafalan->updated_at ? $hafalan->updated_at->format('Y-m-d H:i:s') : null,
            ];

            return response()->json([
                'message' => 'Data hafalan santri berhasil dimuat.',
                'data' => $formattedHafalan,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in HafalanSetoranController@editProgress: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'message' => 'Gagal memuat data hafalan santri.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified hafalan santri in storage.
     * Endpoint: POST /api/ustadz/hafalan-santri/{santri}/update
     */
    public function storeUpdateProgress(Request $request, string $santriId) 
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('Ustadz')) { 
            return response()->json(['message' => 'Unauthorized. Ustadz access required.'], 403);
        }

        $ustadz = $user->ustadz ?? \App\Models\Ustadz::where('user_id', $user->id)->first(); // Perbaikan: Menggunakan \App\Models\Ustadz
        if (!$ustadz) {
            return response()->json(['message' => 'Data ustadz tidak ditemukan untuk pengguna ini.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'data_hafalan' => 'required|array',
            // Mengubah validasi exists ke tabel 'mata_pelajaran'
            'data_hafalan.*.jenis_hafalan_master_id' => 'required|exists:mata_pelajaran,id', 
            'data_hafalan.*.progress_point' => 'required|integer|min:0',
            'data_hafalan.*.tanggal_setoran' => 'required|date_format:Y-m-d',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();
        try {
            $updatedCount = 0;
            foreach ($request->data_hafalan as $hafalanData) {
                $hafalan = HafalanSantri::where('santri_id', $santriId)
                                            ->where('jenis_hafalan_master_id', $hafalanData['jenis_hafalan_master_id'])
                                            ->whereDate('tanggal_setoran', $hafalanData['tanggal_setoran'])
                                            ->first();

                $dataToSave = [
                    'progress_point' => $hafalanData['progress_point'],
                    'last_updated_by_ustadz_id' => $ustadz->id, 
                    'updated_at' => Carbon::now(),
                ];

                if ($hafalan) {
                    $hafalan->update($dataToSave);
                } else {
                    HafalanSantri::create(array_merge($dataToSave, [
                        'santri_id' => $santriId,
                        'jenis_hafalan_master_id' => $hafalanData['jenis_hafalan_master_id'],
                        'tanggal_setoran' => $hafalanData['tanggal_setoran'],
                        'created_at' => Carbon::now(),
                    ]));
                }
                $updatedCount++;
            }

            DB::commit();
            return response()->json([
                'message' => "Berhasil mengupdate/menambahkan {$updatedCount} setoran hafalan.",
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating hafalan: ' . $e->getMessage(), ['exception' => $e, 'request_data' => $request->all()]);
            return response()->json([
                'message' => 'Terjadi kesalahan saat mengupdate setoran hafalan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show hafalan progress for a specific santri.
     * Endpoint: GET /api/ustadz/santri/{santri_id}/progress
     */
    public function showHafalanProgress(string $santri_id)
    {
        try {
            $santri = Santri::with('kelas')->find($santri_id);

            if (!$santri) {
                return response()->json(['message' => 'Santri tidak ditemukan.'], 404);
            }

            // Mengubah 'jenisHafalanMaster' menjadi 'mataPelajaranHafalan' (sesuai relasi baru di model HafalanSantri)
            $hafalanData = HafalanSantri::where('santri_id', $santri_id)
                                            ->with('mataPelajaranHafalan')
                                            ->orderBy('tanggal_setoran', 'asc')
                                            ->get()
                                            ->map(function ($hafalan) {
                                                return [
                                                    'id' => $hafalan->id,
                                                    'jenis_hafalan_master_id' => $hafalan->jenis_hafalan_master_id,
                                                    // Mengakses 'nama_mapel' dari relasi 'mataPelajaranHafalan'
                                                    'nama_jenis_hafalan' => $hafalan->mataPelajaranHafalan->nama_mapel ?? 'N/A',
                                                    'progress_point' => $hafalan->progress_point,
                                                    'total_target' => $hafalan->total_target,
                                                    'progress_percentage' => $hafalan->progress_percentage,
                                                    'tanggal_setoran' => $hafalan->tanggal_setoran ? $hafalan->tanggal_setoran->format('Y-m-d') : null,
                                                ];
                                            });

            return response()->json([
                'message' => 'Progres hafalan santri berhasil dimuat.',
                'santri' => [
                    'id' => $santri->id,
                    'nama_lengkap' => $santri->nama_lengkap ?? 'N/A',
                    'nis' => $santri->nis ?? 'N/A',
                    'kelas' => $santri->kelas ? $santri->kelas->nama_kelas : 'N/A',
                ],
                'data_hafalan' => $hafalanData,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in HafalanSetoranController@showHafalanProgress: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'message' => 'Gagal memuat progres hafalan santri.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
