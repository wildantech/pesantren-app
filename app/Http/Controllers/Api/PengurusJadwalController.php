<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Santri;
use App\Models\Kepengurusan;
use App\Models\JadwalPengurus;
use App\Models\Ustadz;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\JadwalPengurusResource; // Pastikan ini diimpor jika digunakan untuk respons showForSantri

class PengurusJadwalController extends Controller
{
    // Metode indexForSantri dan showForSantri yang sudah ada
    public function indexForSantri(Request $request)
    {
        $santri = $request->user()->santri;

        if (!$santri) {
            return response()->json(['message' => 'Data santri tidak ditemukan.'], 404);
        }

        $jadwalPengurus = $santri->jadwalPengurus()
                                 ->orderBy('hari', 'asc') // Urutkan berdasarkan hari
                                 ->orderBy('waktu', 'asc') // Lalu berdasarkan waktu
                                 ->paginate(10);

        // Menggunakan resource collection jika Anda ingin memformat outputnya
        // return JadwalPengurusResource::collection($jadwalPengurus);
        return response()->json($jadwalPengurus); // Mengembalikan langsung paginated data
    }

    public function showForSantri(JadwalPengurus $jadwal_penguru, Request $request)
    {
        $santriUser = $request->user();
        $santri = $santriUser->santri;

        if (!$santri) {
            return response()->json(['message' => 'Data santri tidak ditemukan untuk user ini.'], 404);
        }

        // Pastikan santri ini memang terkait dengan jadwal pengurus ini melalui relasi
        $isRelated = $santri->jadwalPengurus()->where('jadwal_pengurus.id', $jadwal_penguru->id)->exists();

        if (!$isRelated) {
            return response()->json(['message' => 'Unauthorized access to this jadwal pengurus.'], 403);
        }

        $jadwal_penguru->load('kepengurusan'); // Load relasi kepengurusan

        return new JadwalPengurusResource($jadwal_penguru);
    }

    /**
     * Menyediakan opsi-opsi dinamis untuk form pembuatan jadwal pengurus.
     * Endpoint: GET /api/santri/jadwal-pengurus/form-options
     * Ditujukan untuk santri dengan akses pengurus.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getFormOptions(Request $request)
    {
        $user = Auth::user();
        $santriPengurus = $user->santri;

        if (!$santriPengurus) {
            return response()->json(['message' => 'Data santri tidak ditemukan.'], 404);
        }

        $pengurusAktif = Kepengurusan::where('santri_id', $santriPengurus->id)
                                     ->where('is_active', true)
                                     ->first();

        if (!$pengurusAktif) {
            return response()->json(['message' => 'Anda tidak memiliki jabatan kepengurusan aktif untuk membuat jadwal.'], 403);
        }

        $daysOfWeek = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $waktuSholatOptions = ['Subuh', 'Dzuhur', 'Ashar', 'Maghrib', 'Isya'];
        $waktuDapurOptions = ['Siang', 'Malam'];
        $waktuKebersihanOptions = ['Pagi', 'Sore'];

        $availableJadwalTypes = [];
        $membersToSelect = []; // Akan berisi santri atau ustadz yang bisa ditugaskan

        $genderFilter = $pengurusAktif->divisi === 'putri' ? 'Perempuan' : 'Laki-laki';

        switch ($pengurusAktif->jabatan) {
            case 'takmir':
                $availableJadwalTypes = ['Imam Sholat', 'Imam Mujahadah Maghrib', 'Imam Mujahadah Malam', 'Adzan'];
                $ustadzMembers = Ustadz::select('id', 'nama_lengkap')->get();
                $santriMembers = Santri::select('id', 'nama_lengkap')->get();
                
                // Format anggota untuk dropdown agar bisa dibedakan santri/ustadz
                $membersToSelect = $ustadzMembers->map(fn($m) => [
                    'id' => 'ustadz_' . $m->id,
                    'nama' => $m->nama_lengkap . ' (Ustadz)'
                ])->merge(
                    $santriMembers->map(fn($m) => [
                        'id' => 'santri_' . $m->id,
                        'nama' => $m->nama_lengkap . ' (Santri)'
                    ])
                )->toArray();
                break;

            case 'kebersihan':
                $availableJadwalTypes = ['Jadwal Piket Kebersihan Pondok', 'Jadwal Piket Kebersihan MA'];
                $membersToSelect = Santri::where('jenis_kelamin', $genderFilter)
                                         ->select('id', 'nama_lengkap as nama') // Alias nama_lengkap ke nama
                                         ->get()
                                         ->toArray();
                break;

            case 'dapur':
                $availableJadwalTypes = ['Jadwal Piket Dapur', 'Menu Makanan'];
                $membersToSelect = Santri::where('jenis_kelamin', $genderFilter)
                                         ->select('id', 'nama_lengkap as nama')
                                         ->get()
                                         ->toArray();
                break;

            case 'keamanan':
                $availableJadwalTypes = ['Jadwal Jaga Malam'];
                $membersToSelect = Santri::where('jenis_kelamin', $genderFilter)
                                         ->select('id', 'nama_lengkap as nama')
                                         ->get()
                                         ->toArray();
                break;

            case 'bendahara':
                $availableJadwalTypes = ['Jadwal Penarikan Kas', 'Laporan Keuangan'];
                $membersToSelect = Santri::where('jenis_kelamin', $genderFilter)
                                         ->select('id', 'nama_lengkap as nama')
                                         ->get()
                                         ->toArray();
                break;

            case 'sekretaris':
                $availableJadwalTypes = ['Jadwal Rapat', 'Pengumpulan Laporan'];
                $membersToSelect = Santri::where('jenis_kelamin', $genderFilter)
                                         ->select('id', 'nama_lengkap as nama')
                                         ->get()
                                         ->toArray();
                break;

            default:
                return response()->json(['message' => 'Jabatan Anda tidak memiliki hak untuk membuat jadwal.'], 403);
        }

        return response()->json([
            'message' => 'Opsi form berhasil dimuat.',
            'pengurus_info' => [
                'id' => $pengurusAktif->id,
                'jabatan' => $pengurusAktif->jabatan,
                'divisi' => $pengurusAktif->divisi,
            ],
            'days_of_week' => $daysOfWeek,
            'jenis_jadwal_options' => $availableJadwalTypes,
            'waktu_options' => [
                'sholat' => $waktuSholatOptions,
                'dapur' => $waktuDapurOptions,
                'kebersihan' => $waktuKebersihanOptions,
            ],
            'members_to_select' => $membersToSelect,
        ], 200);
    }


    /**
     * Menyimpan jadwal baru yang dibuat oleh pengurus.
     * Endpoint: POST /api/santri/jadwal-pengurus/store
     * Ditujukan untuk santri dengan akses pengurus.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storeForSantri(Request $request)
    {
        $user = Auth::user();
        $santriPengurus = $user->santri;

        if (!$santriPengurus) {
            return response()->json(['message' => 'Data santri tidak ditemukan.'], 404);
        }

        $pengurusAktif = Kepengurusan::where('santri_id', $santriPengurus->id)
                                     ->where('is_active', true)
                                     ->first();

        if (!$pengurusAktif) {
            return response()->json(['message' => 'Anda tidak memiliki jabatan kepengurusan aktif untuk membuat jadwal.'], 403);
        }

        $validJadwalTypes = [];
        // Logika untuk menentukan $validJadwalTypes berdasarkan jabatan pengurus
        switch ($pengurusAktif->jabatan) {
            case 'takmir':
                $validJadwalTypes = ['Imam Sholat', 'Imam Mujahadah Maghrib', 'Imam Mujahadah Malam', 'Adzan'];
                break;
            case 'kebersihan':
                $validJadwalTypes = ['Jadwal Piket Kebersihan Pondok', 'Jadwal Piket Kebersihan MA'];
                break;
            case 'dapur':
                $validJadwalTypes = ['Jadwal Piket Dapur', 'Menu Makanan'];
                break;
            case 'keamanan':
                $validJadwalTypes = ['Jadwal Jaga Malam'];
                break;
            case 'bendahara':
                $validJadwalTypes = ['Jadwal Penarikan Kas', 'Laporan Keuangan'];
                break;
            case 'sekretaris':
                $validJadwalTypes = ['Jadwal Rapat', 'Pengumpulan Laporan'];
                break;
            default:
                return response()->json(['message' => 'Jabatan Anda tidak memiliki hak untuk membuat jadwal.'], 403);
        }

        $validationRules = [
            'hari' => ['required', Rule::in(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'])],
            'jenis_jadwal' => ['required', Rule::in($validJadwalTypes)],
            'waktu_input' => 'required|string', // Waktu akan di-parse di backend
            'deskripsi' => 'nullable|string|max:1000',
            'lokasi' => 'nullable|string|max:255',
            'assigned_members' => 'nullable|array',
        ];

        // Validasi tambahan untuk assigned_members jika jabatan bukan takmir
        if ($pengurusAktif->jabatan !== 'takmir') {
            $genderFilter = $pengurusAktif->divisi === 'putri' ? 'Perempuan' : 'Laki-laki';
            $validationRules['assigned_members.*'] = [
                'exists:santri,id',
                Rule::exists('santri', 'id')->where(function ($query) use ($genderFilter) {
                    $query->where('jenis_kelamin', $genderFilter);
                }),
            ];
        } else {
            // Validasi khusus untuk takmir (bisa santri_ID atau ustadz_ID)
            $validationRules['assigned_members.*'] = ['string', function ($attribute, $value, $fail) {
                if (!preg_match('/^(santri|ustadz)_(\d+)$/', $value, $matches)) {
                    $fail("Format anggota yang ditugaskan tidak valid.");
                    return;
                }
                $type = $matches[1];
                $id = $matches[2];

                if ($type === 'santri') {
                    if (!Santri::where('id', $id)->exists()) {
                        $fail("Santri dengan ID {$id} tidak ditemukan.");
                    }
                } elseif ($type === 'ustadz') {
                    if (!Ustadz::where('id', $id)->exists()) {
                        $fail("Ustadz dengan ID {$id} tidak ditemukan.");
                    }
                }
            }];
        }

        $validatedData = $request->validate($validationRules);

        DB::transaction(function () use ($validatedData, $pengurusAktif) {
            $waktu = $validatedData['waktu_input']; // Waktu langsung dari input frontend

            $jadwal = JadwalPengurus::create([
                'kepengurusan_id' => $pengurusAktif->id,
                'hari' => $validatedData['hari'],
                'waktu' => $waktu, // Waktu sudah dalam format HH:MM:SS atau bisa juga HH:MM
                'jenis_jadwal' => $validatedData['jenis_jadwal'],
                'deskripsi' => $validatedData['deskripsi'] ?? null,
                'lokasi' => $validatedData['lokasi'] ?? null,
            ]);

            if (!empty($validatedData['assigned_members'])) {
                if ($pengurusAktif->jabatan === 'takmir') {
                    $santriIdsToSync = [];
                    $ustadzIdsToSync = [];
                    foreach ($validatedData['assigned_members'] as $memberString) {
                        preg_match('/^(santri|ustadz)_(\d+)$/', $memberString, $matches);
                        $type = $matches[1];
                        $id = $matches[2];

                        if ($type === 'santri') {
                            $santriIdsToSync[] = $id;
                        } elseif ($type === 'ustadz') {
                            $ustadzIdsToSync[] = $id;
                        }
                    }
                    $jadwal->santriAnggota()->sync($santriIdsToSync);
                    $jadwal->ustadzAnggota()->sync($ustadzIdsToSync);
                } else {
                    $jadwal->santriAnggota()->sync($validatedData['assigned_members']);
                    $jadwal->ustadzAnggota()->detach(); // Pastikan ustadzAnggota dilepas jika bukan takmir
                }
            } else {
                // Detach semua jika assigned_members kosong
                $jadwal->santriAnggota()->detach();
                $jadwal->ustadzAnggota()->detach();
            }
        });

        return response()->json(['message' => 'Jadwal pengurus berhasil dibuat!'], 201);
    }
}
