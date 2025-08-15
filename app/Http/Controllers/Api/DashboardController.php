<?php
// =====================================================================
// File: App/Http/Controllers/Api/DashboardController.php
// Deskripsi: Controller untuk mengambil data spesifik berdasarkan peran pengguna
// =====================================================================
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Santri;
use App\Models\Ustadz;
use App\Models\Wali;
use App\Models\Nilai;
use App\Models\Perizinan;
use App\Models\MataPelajaran;
use App\Models\Kelas;
use App\Models\JenisIzin;
use App\Models\JadwalPelajaran;

class DashboardController extends Controller
{
    /**
     * Get specific data based on the authenticated user's role.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSpecificRoleData(Request $request)
    {
        $user = Auth::user();
        
        // --- PENTING: Mengambil role langsung dari kolom 'role' yang sudah string ---
        $roleName = $user->role; // Ambil nilai string dari kolom 'role'
        if (is_object($roleName) && property_exists($roleName, 'name')) {
            $roleName = $roleName->name;
        } elseif (!is_string($roleName) || empty($roleName)) {
            $roleName = 'Unknown'; // Fallback jika somehow bukan string atau kosong
        }
        // --- AKHIR PENTING ---

        $data = [
            'message' => 'Tidak ada data spesifik untuk peran ini.',
            'role_identified' => $roleName, // Menggunakan roleName yang sudah dipetakan
            'specific_data' => null,
        ];

        switch ($roleName) { // Gunakan roleName yang sudah dipetakan
            case 'Admin':
                $data['message'] = 'Data khusus untuk Admin.';
                // Contoh: Ambil statistik umum, jumlah pengguna, dll.
                // $data['specific_data'] = [
                //     'total_santri' => Santri::count(),
                //     'total_ustadz' => Ustadz::count(),
                //     'total_perizinan_pending' => Perizinan::where('status', 'Pending')->count(),
                // ];
                break;

            case 'Ustadz':
                $ustadz = Ustadz::where('user_id', $user->id)->first();
                if ($ustadz) {
                    $data['message'] = 'Data khusus untuk Ustadz.';
                    $jadwalPelajaran = JadwalPelajaran::where('ustadz_id', $ustadz->id)
                                                    ->with('mataPelajaran', 'kelas')
                                                    ->get();
                    $perizinanUntukDiverifikasi = Perizinan::where('ustadz_penyetuju_id', $ustadz->id)
                                                            ->where('status', 'Pending')
                                                            ->with('santri', 'jenisIzin')
                                                            ->get();

                    $data['specific_data'] = [
                        'ustadz_id' => $ustadz->id,
                        'nama_ustadz' => $ustadz->nama_lengkap,
                        'jadwal_mengajar' => $jadwalPelajaran->map(function($jadwal) {
                            return [
                                'id' => $jadwal->id,
                                'hari' => $jadwal->hari,
                                'waktu_mulai' => $jadwal->waktu_mulai,
                                'waktu_selesai' => $jadwal->waktu_selesai,
                                'mata_pelajaran' => $jadwal->mataPelajaran->nama_mapel,
                                'kelas' => $jadwal->kelas->nama_kelas,
                            ];
                        }),
                        'perizinan_pending' => $perizinanUntukDiverifikasi->map(function($izin) {
                            return [
                                'id' => $izin->id,
                                'nama_santri' => $izin->santri->nama_lengkap,
                                'jenis_izin' => $izin->jenisIzin->nama_izin,
                                'tanggal_mulai' => $izin->tanggal_mulai,
                                'tanggal_selesai' => $izin->tanggal_selesai,
                                'status' => $izin->status,
                                'keterangan' => $izin->keterangan,
                                'ustadz_penyetuju' => $izin->ustadzPenyetuju->nama_lengkap ?? 'N/A',
                            ];
                        }),
                    ];
                } else {
                    $data['message'] = 'Profil Ustadz tidak ditemukan.';
                }
                break;

            case 'Santri':
                $santri = Santri::where('user_id', $user->id)->first();
                if ($santri) {
                    $data['message'] = 'Data khusus untuk Santri.';
                    $nilaiSantri = Nilai::where('santri_id', $santri->id)
                                        ->with('mataPelajaran', 'ustadzPencatat')
                                        ->orderByDesc('tahun_ajaran')
                                        ->orderByDesc('semester')
                                        ->get();
                    $perizinanSantri = Perizinan::where('santri_id', $santri->id)
                                                ->with('jenisIzin', 'ustadzPenyetuju')
                                                ->orderByDesc('created_at')
                                                ->get();

                    $data['specific_data'] = [
                        'santri_id' => $santri->id,
                        'nama_lengkap' => $santri->nama_lengkap,
                        'kelas' => $santri->kelas->nama_kelas, // Asumsi relasi kelas ada
                        'daftar_nilai' => $nilaiSantri->map(function($nilai) {
                            return [
                                'id' => $nilai->id,
                                'mata_pelajaran' => $nilai->mataPelajaran->nama_mapel,
                                'nilai_hafalan' => $nilai->nilai_hafalan,
                                'nilai_pembacaan' => $nilai->nilai_pembacaan,
                                'nilai_pemahaman' => $nilai->nilai_pemahaman,
                                'semester' => $nilai->semester,
                                'tahun_ajaran' => $nilai->tahun_ajaran,
                                'catatan_ustadz' => $nilai->catatan_ustadz,
                                'ustadz_pencatat' => $nilai->ustadzPencatat->nama_lengkap ?? 'N/A',
                            ];
                        }),
                        'daftar_perizinan' => $perizinanSantri->map(function($izin) {
                            return [
                                'id' => $izin->id,
                                'jenis_izin' => $izin->jenisIzin->nama_izin,
                                'tanggal_mulai' => $izin->tanggal_mulai,
                                'tanggal_selesai' => $izin->tanggal_selesai,
                                'status' => $izin->status,
                                'keterangan' => $izin->keterangan,
                                'ustadz_penyetuju' => $izin->ustadzPenyetuju->nama_lengkap ?? 'Belum disetujui',
                            ];
                        }),
                    ];
                } else {
                    $data['message'] = 'Profil Santri tidak ditemukan.';
                }
                break;

            case 'Wali Santri':
                $wali = Wali::where('user_id', $user->id)->first();
                if ($wali) {
                    $data['message'] = 'Data khusus untuk Wali Santri.';
                    $santriAnak = Santri::where('wali_id', $wali->id)->first();

                    if ($santriAnak) {
                        $nilaiAnak = Nilai::where('santri_id', $santriAnak->id)
                                        ->with('mataPelajaran', 'ustadzPencatat')
                                        ->orderByDesc('tahun_ajaran')
                                        ->orderByDesc('semester')
                                        ->get();
                        $perizinanAnak = Perizinan::where('santri_id', $santriAnak->id)
                                                    ->with('jenisIzin', 'ustadzPenyetuju')
                                                    ->orderByDesc('created_at')
                                                    ->get();

                            $data['specific_data'] = [
                                'wali_id' => $wali->id,
                                'nama_wali' => $wali->nama_lengkap,
                                'santri_anak' => [
                                    'id' => $santriAnak->id,
                                    'nama_lengkap' => $santriAnak->nama_lengkap,
                                    'kelas' => $santriAnak->kelas->nama_kelas,
                                ],
                                'nilai_anak' => $nilaiAnak->map(function($nilai) {
                                    return [
                                        'id' => $nilai->id,
                                        'mata_pelajaran' => $nilai->mataPelajaran->nama_mapel,
                                        'nilai_hafalan' => $nilai->nilai_hafalan,
                                        'nilai_pembacaan' => $nilai->nilai_pembacaan,
                                        'nilai_pemahaman' => $nilai->nilai_pemahaman,
                                        'semester' => $nilai->semester,
                                        'tahun_ajaran' => $nilai->tahun_ajaran,
                                        'catatan_ustadz' => $nilai->catatan_ustadz,
                                        'ustadz_pencatat' => $nilai->ustadzPencatat->nama_lengkap ?? 'N/A',
                                    ];
                                }),
                                'perizinan_anak' => $perizinanAnak->map(function($izin) {
                                    return [
                                        'id' => $izin->id,
                                        'jenis_izin' => $izin->jenisIzin->nama_izin,
                                        'tanggal_mulai' => $izin->tanggal_mulai,
                                        'tanggal_selesai' => $izin->tanggal_selesai,
                                        'status' => $izin->status,
                                        'keterangan' => $izin->keterangan,
                                        'ustadz_penyetuju' => $izin->ustadzPenyetuju->nama_lengkap ?? 'Belum disetujui',
                                    ];
                                }),
                            ];
                        } else {
                            $data['message'] = 'Santri anak tidak ditemukan untuk wali ini.';
                        }
                    } else {
                        $data['message'] = 'Profil Wali Santri tidak ditemukan.';
                    }
                    break;

                case 'Staf Keuangan':
                    $data['message'] = 'Data khusus untuk Staf Keuangan.';
                    break;

                default:
                    $data['message'] = 'Peran tidak dikenali atau tidak ada data spesifik.';
                    break;
            }
            
            return response()->json($data, 200);
        }
    }
