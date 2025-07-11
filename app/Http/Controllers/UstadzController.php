<?php

namespace App\Http\Controllers;


use App\Models\Ustadz; // Import Model Ustadz
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // Untuk validasi unique kecuali id tertentu
use App\Models\JadwalPelajaran; // Import Model JadwalPelajaran
use Illuminate\Support\Carbon;
use App\Models\IzinMapel; // Import Model IzinMapel
use App\Models\Kehadiran; // Import Model Kehadiran
use App\Models\User; // Import Model User
use App\Models\Role; // Import Model Role
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth; // Tambahkan ini jika menggunakan Auth::user()
use App\Models\Santri; 
use App\Models\HafalanSantri;
use App\Models\Nilai; // Import Model Nilai
use App\Models\JadwalPengurus; 
use App\Helpers\Terbilang;



// Tambahkan fungsi ini di luar kelas UstadzController (misalnya di bagian paling atas file)

class UstadzController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua ustadz.
     */
    public function index()
    {
        $ustadz = Ustadz::with('user')->latest()->paginate(10);
        return view('admin.ustadz.index', compact('ustadz'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah ustadz baru.
     */
    public function create()
    {
        $nip = $this->generateNip(); // panggil method yang kamu buat tadi
        return view('admin.ustadz.create', compact('nip'));
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data ustadz baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_hp' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:255|unique:ustadz,email|unique:users,email',
            'spesialisasi' => 'nullable|string|max:255',
            'status_aktif' => 'required|in:Aktif,Non-aktif',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('foto_profil');
        $data['nip'] = $this->generateNip();

        if ($request->hasFile('foto_profil')) {
            $imageName = time().'.'.$request->foto_profil->extension();
            $request->foto_profil->move(public_path('images/ustadz'), $imageName);
            $data['foto_profil'] = 'images/ustadz/' . $imageName;
        }

        DB::transaction(function () use ($data, $request) {
            // Simpan data ustadz
            $ustadz = Ustadz::create($data);
            $email = $request->email ?? 'ustadz'.$ustadz->id.'@pesantren.test';

            // Ambil role ID
            $roleId = Role::where('name', 'Ustadz')->value('id');

            // Buat akun user dan simpan hasilnya
            // PENTING: Hapus related_entity_id dan related_entity_type
            $user = User::create([
                'name' => $ustadz->nama_lengkap,
                'email' => $email,
                'password' => bcrypt('password'), // Pastikan ini aman di produksi
                'role_id' => $roleId,
                // 'related_entity_id' => $ustadz->id, // BARIS INI DIHAPUS
                // 'related_entity_type' => \App\Models\Ustadz::class, // BARIS INI DIHAPUS
            ]);

            // 🔗 Hubungkan balik: user_id di tabel ustadz
            $ustadz->user_id = $user->id;
            $ustadz->save();
        });

        return redirect()->route('admin.ustadz.index')
            ->with('success', 'Data ustadz dan akun berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     * Menampilkan detail ustadz tertentu (untuk Admin).
     */
    public function show(Ustadz $ustadz)
    {
        $ustadz->load('user');
        return view('admin.ustadz.show', compact('ustadz'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit ustadz tertentu (untuk Admin).
     */
    public function edit(Ustadz $ustadz)
    {
        return view('admin.ustadz.edit', compact('ustadz'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data ustadz di database.
     */
    public function update(Request $request, Ustadz $ustadz)
    {
        $request->validate([
            'nip' => ['required', 'string', 'max:255', Rule::unique('ustadz')->ignore($ustadz->id)],
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_hp' => 'nullable|string|max:15',
            'email' => ['nullable', 'email', 'max:255', Rule::unique('ustadz')->ignore($ustadz->id)],
            'spesialisasi' => 'nullable|string|max:255',
            'status_aktif' => 'required|in:Aktif,Non-aktif',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('foto_profil');

        if ($request->hasFile('foto_profil')) {
            // Hapus foto lama jika ada
            if ($ustadz->foto_profil && file_exists(public_path($ustadz->foto_profil))) {
                unlink(public_path($ustadz->foto_profil));
            }
            $imageName = time().'.'.$request->foto_profil->extension();
            $request->foto_profil->move(public_path('images/ustadz'), $imageName);
            $data['foto_profil'] = 'images/ustadz/' . $imageName;
        }

        $ustadz->update($data);

        return redirect()->route('admin.ustadz.index')->with('success', 'Data ustadz berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus ustadz dari database.
     */
    public function destroy(Ustadz $ustadz)
    {
        // Hapus user terkait jika ada
        if ($ustadz->user) {
            $ustadz->user->delete();
        }

        // Hapus foto profil jika ada
        if ($ustadz->foto_profil && file_exists(public_path($ustadz->foto_profil))) {
            unlink(public_path($ustadz->foto_profil));
        }

        $ustadz->delete();

        return redirect()->route('admin.ustadz.index')->with('success', 'Data ustadz berhasil dihapus!');
    }

    /**
     * Generate NIP otomatis berdasarkan tahun masuk dan urutan.
     */
    public function generateNip(): string
    {
        $tahunMasuk = now()->year;

        // Ambil NIP terakhir yang dimulai dengan tahun masuk
        $lastNip = Ustadz::where('nip', 'like', $tahunMasuk . '%')->max('nip');

        // Hitung nomor urut
        $urutan = $lastNip ? ((int)substr($lastNip, 4) + 1) : 1;

        // Gabungkan jadi NIP baru, misalnya: 202500001
        return $tahunMasuk . str_pad($urutan, 5, '0', STR_PAD_LEFT);
    }

    public function storePresensiUstadz(Request $request)
    {
        $jadwal = \App\Models\JadwalPelajaran::findOrFail($request->jadwal_id);

        \App\Models\Kehadiran::create([
            'santri_id' => $request->santri_id,
            'mata_pelajaran_id' => $jadwal->mata_pelajaran_id,
            'kelas_id' => $jadwal->kelas_id,
            'jadwal_pelajaran_id' => $jadwal->id,
            'tanggal' => $request->tanggal,
            'status_kehadiran' => $request->status_kehadiran,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('ustadz.kehadiran.index')->with('success', 'Presensi berhasil disimpan');
    }

    public function dashboard(Request $request)
    {
        // Mengambil data ustadz yang sedang login
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Anda harus login untuk mengakses halaman ini.');
        }
        $ustadz = $user->ustadz;

        if (!$ustadz) {
            return redirect()->route('login')->with('error', 'Data ustadz tidak ditemukan untuk akun ini.');
        }

        // --- Bagian 1: Data untuk Jadwal Mengajar Hari Ini ---
        Carbon::setLocale('id');
        $today = Carbon::now()->dayName;

        $jadwalHariIni = JadwalPelajaran::where('ustadz_id', $ustadz->id)
                                        ->where('hari', $today)
                                        ->with(['kelas', 'mataPelajaran'])
                                        ->orderBy('jam_mulai')
                                        ->get();

        // --- Bagian 2: Data untuk Grafik Progres Hafalan Santri ---
        $chartData = [
            'labels' => [],
            'data' => [],
            'backgroundColors' => [],
            'borderColors' => []
        ];

        $kelasDiampu = $ustadz->kelasWali;

        if ($kelasDiampu) {
            $santriDiKelas = Santri::where('kelas_id', $kelasDiampu->id)->get();

            $colors = [
                'rgba(255, 99, 132, {alpha})',
                'rgba(54, 162, 235, {alpha})',
                'rgba(255, 206, 86, {alpha})',
                'rgba(75, 192, 192, {alpha})',
                'rgba(153, 102, 255, {alpha})',
                'rgba(255, 159, 64, {alpha})',
                'rgba(201, 203, 207, {alpha})'
            ];
            $colorIndex = 0;

            foreach ($santriDiKelas as $santri) {
                $totalProgressPercentage = 0;
                $countHafalanTypes = 0;

                $hafalans = HafalanSantri::where('santri_id', $santri->id)
                                        ->with('jenisHafalanMaster')
                                        ->get();

                foreach ($hafalans as $hafalan) {
                    if ($hafalan->jenisHafalanMaster && $hafalan->jenisHafalanMaster->total_halaman_ayat_bait > 0) {
                        $percentage = ($hafalan->progress_point / $hafalan->jenisHafalanMaster->total_halaman_ayat_bait) * 100;
                        $totalProgressPercentage += $percentage;
                        $countHafalanTypes++;
                    }
                }

                $averageProgress = $countHafalanTypes > 0 ? ($totalProgressPercentage / $countHafalanTypes) : 0;

                $chartData['labels'][] = $santri->nama_lengkap;
                $chartData['data'][] = round($averageProgress, 2);

                $baseColor = $colors[$colorIndex % count($colors)];
                $chartData['backgroundColors'][] = str_replace('{alpha}', '0.6', $baseColor);
                $chartData['borderColors'][] = str_replace('{alpha}', '1', $baseColor);
                $colorIndex++;
            }
        }

        // Mengirim data ke view dashboard ustadz
        // Data rapor tidak lagi dikirim dari sini, akan ditangani oleh showRaporIndex()
        return view('dashboard.ustadz', compact('jadwalHariIni', 'chartData', 'ustadz'));
    }

    /**
     * Menampilkan halaman daftar rapor santri yang diampu oleh ustadz.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
     public function showRaporIndex(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Anda harus login untuk mengakses halaman ini.');
        }
        $ustadz = $user->ustadz;

        if (!$ustadz) {
            return redirect()->route('login')->with('error', 'Data ustadz tidak ditemukan untuk akun ini.');
        }

        $raporData = [];
        $currentTahunAjaran = '2025/2026'; // Ini sudah benar berdasarkan database
        $currentSemester = '1'; // Mengubah 'Ganjil' menjadi '1'

        $kelasDiampu = $ustadz->kelasWali;

        if ($kelasDiampu) {
            $santriDiKelas = Santri::where('kelas_id', $kelasDiampu->id)->get();

            foreach ($santriDiKelas as $santri) {
                $santriRapor = [
                    'santri' => $santri,
                    'nilai_mapel' => [],
                    'rata_rata_santri_total' => 0,
                    'jumlah_nilai_total' => 0,
                    'count_nilai_total' => 0,
                ];

                // Ambil semua nilai untuk santri ini di tahun ajaran dan semester saat ini
                $nilaiSantriQuery = Nilai::where('santri_id', $santri->id)
                                    ->where('tahun_ajaran', $currentTahunAjaran)
                                    ->where('semester', $currentSemester)
                                    ->with('mataPelajaran');

                $nilaiSantri = $nilaiSantriQuery->get();

                foreach ($nilaiSantri as $nilai) {
                    if ($nilai->mataPelajaran) {
                        $santriRapor['nilai_mapel'][$nilai->mataPelajaran->nama_mapel] = [
                            'nilai_hafalan' => $nilai->nilai_hafalan,
                            'nilai_pembacaan' => $nilai->nilai_pembacaan,
                            'nilai_pemahaman' => $nilai->nilai_pemahaman,
                            'catatan_ustadz' => $nilai->catatan_ustadz,
                        ];

                        $mapelNilaiCount = 0;
                        $mapelNilaiSum = 0;

                        if (!is_null($nilai->nilai_hafalan)) {
                            $mapelNilaiSum += $nilai->nilai_hafalan;
                            $mapelNilaiCount++;
                        }
                        if (!is_null($nilai->nilai_pembacaan)) {
                            $mapelNilaiSum += $nilai->nilai_pembacaan;
                            $mapelNilaiCount++;
                        }
                        if (!is_null($nilai->nilai_pemahaman)) {
                            $mapelNilaiSum += $nilai->nilai_pemahaman;
                            $mapelNilaiCount++;
                        }

                        if ($mapelNilaiCount > 0) {
                            $santriRapor['jumlah_nilai_total'] += ($mapelNilaiSum / $mapelNilaiCount);
                            $santriRapor['count_nilai_total']++;
                        }
                    }
                }

                if ($santriRapor['count_nilai_total'] > 0) {
                    $santriRapor['rata_rata_santri_total'] = round($santriRapor['jumlah_nilai_total'] / $santriRapor['count_nilai_total'], 2);
                } else {
                    $santriRapor['rata_rata_santri_total'] = 0; // Pastikan 0 jika tidak ada nilai yang valid
                }

                $raporData[] = $santriRapor;
            }

            // Urutkan $raporData berdasarkan rata_rata_santri_total dari tertinggi ke terendah
            usort($raporData, function($a, $b) {
                return $b['rata_rata_santri_total'] <=> $a['rata_rata_santri_total'];
            });

            // Tambahkan peringkat ke setiap santri
            $rank = 1;
            foreach ($raporData as &$data) { // Gunakan referensi (&) untuk memodifikasi array asli
                $data['peringkat'] = $rank++;
            }
            unset($data); // Hapus referensi setelah loop selesai
        }

        return view('ustadz.rapor.index', compact('raporData', 'currentTahunAjaran', 'currentSemester'));
    }

    
    public function showRaporDetail($santriId, Request $request)
    {

     
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Anda harus login untuk mengakses halaman ini.');
        }
        $ustadz = $user->ustadz;

        if (!$ustadz) {
            return redirect()->route('login')->with('error', 'Data ustadz tidak ditemukan untuk akun ini.');
        }

        $santri = Santri::with('kelas')->findOrFail($santriId);
        $waliSantri = $santri->waliSantri->nama ?? 'Abu Bakar';


        // Pastikan santri ini diasuh oleh ustadz yang login (opsional, tapi baik untuk keamanan)
        // Ini akan mencegah ustadz melihat rapor santri di luar kelasnya
        if ($ustadz->kelasWali && $santri->kelas_id !== $ustadz->kelasWali->id) {
            return redirect()->route('ustadz.rapor.index')->with('error', 'Anda tidak memiliki akses ke rapor santri ini.');
        }

        $currentTahunAjaran = '2025/2026';
        $currentSemester = '1';

        // Ambil semua nilai untuk santri ini di tahun ajaran dan semester saat ini
        $nilaiSantri = Nilai::where('santri_id', $santri->id)
                            ->where('tahun_ajaran', $currentTahunAjaran)
                            ->where('semester', $currentSemester)
                            ->with('mataPelajaran')
                            ->get();

        // Mengorganisir nilai per mata pelajaran
        $nilaiPerMapel = [];
        $totalNilaiSemuaMapel = 0;
        $countNilaiSemuaMapel = 0;

        foreach ($nilaiSantri as $nilai) {
            if ($nilai->mataPelajaran) {
                $mapelName = $nilai->mataPelajaran->nama_mapel;
                $nilaiPerMapel[$mapelName] = [
                    'nilai_hafalan' => $nilai->nilai_hafalan,
                    'nilai_pembacaan' => $nilai->nilai_pembacaan,
                    'nilai_pemahaman' => $nilai->nilai_pemahaman,
                    'catatan_ustadz' => $nilai->catatan_ustadz,
                ];

                // Hitung rata-rata per mata pelajaran untuk total keseluruhan
                $mapelNilaiCount = 0;
                $mapelNilaiSum = 0;

                if (!is_null($nilai->nilai_hafalan)) {
                    $mapelNilaiSum += $nilai->nilai_hafalan;
                    $mapelNilaiCount++;
                }
                if (!is_null($nilai->nilai_pembacaan)) {
                    $mapelNilaiSum += $nilai->nilai_pembacaan;
                    $mapelNilaiCount++;
                }
                if (!is_null($nilai->nilai_pemahaman)) {
                    $mapelNilaiSum += $nilai->nilai_pemahaman;
                    $mapelNilaiCount++;
                }

                if ($mapelNilaiCount > 0) {
                    $totalNilaiSemuaMapel += ($mapelNilaiSum / $mapelNilaiCount);
                    $countNilaiSemuaMapel++;
                }
            }
        }

        $rataRataKeseluruhan = $countNilaiSemuaMapel > 0 ? round($totalNilaiSemuaMapel / $countNilaiSemuaMapel, 2) : 0;

        // Untuk peringkat, kita perlu data semua santri di kelas yang sama
        // Ini adalah duplikasi logika dari showRaporIndex, tapi diperlukan untuk peringkat spesifik santri ini
        $currentSantriRank = 'N/A'; // Default value
        $kelasDiampuForRank = $ustadz->kelasWali; // Ambil ulang kelas diampu untuk konteks peringkat

        if ($kelasDiampuForRank) {
            $allRaporDataInClass = [];
            $allSantriInClass = Santri::where('kelas_id', $kelasDiampuForRank->id)->get();

            foreach ($allSantriInClass as $s) {
                $sRapor = [
                    'santri_id' => $s->id,
                    'rata_rata_santri_total' => 0,
                    'jumlah_nilai_total' => 0,
                    'count_nilai_total' => 0,
                ];
                $sNilai = Nilai::where('santri_id', $s->id)
                                ->where('tahun_ajaran', $currentTahunAjaran)
                                ->where('semester', $currentSemester)
                                ->get();
                foreach ($sNilai as $n) {
                    $sMapelNilaiCount = 0;
                    $sMapelNilaiSum = 0;
                    if (!is_null($n->nilai_hafalan)) { $sMapelNilaiSum += $n->nilai_hafalan; $sMapelNilaiCount++; }
                    if (!is_null($n->nilai_pembacaan)) { $sMapelNilaiSum += $n->nilai_pembacaan; $sMapelNilaiCount++; }
                    if (!is_null($n->nilai_pemahaman)) { $sMapelNilaiSum += $n->nilai_pemahaman; $sMapelNilaiCount++; }
                    if ($sMapelNilaiCount > 0) {
                        $sRapor['jumlah_nilai_total'] += ($sMapelNilaiSum / $sMapelNilaiCount);
                        $sRapor['count_nilai_total']++;
                    }
                }
                if ($sRapor['count_nilai_total'] > 0) {
                    $sRapor['rata_rata_santri_total'] = round($sRapor['jumlah_nilai_total'] / $sRapor['count_nilai_total'], 2);
                }
                $allRaporDataInClass[] = $sRapor;
            }
            usort($allRaporDataInClass, function($a, $b) {
                return $b['rata_rata_santri_total'] <=> $a['rata_rata_santri_total'];
            });

            $currentRank = 1;
            $prevScore = -1; // Untuk menangani nilai yang sama
            foreach ($allRaporDataInClass as $key => $data) {
                if ($data['rata_rata_santri_total'] !== $prevScore) {
                    $currentRank = $key + 1;
                }
                if ($data['santri_id'] === $santri->id) {
                    $currentSantriRank = $currentRank;
                    break;
                }
                $prevScore = $data['rata_rata_santri_total'];
            }
        }
// Ambil absensi santri
$absensiRaw = Kehadiran::where('santri_id', $santri->id)
    ->select('status_kehadiran')
    ->get()
    ->groupBy('status_kehadiran')
    ->map(fn ($group) => $group->count());

// Mapping ke label Arab
$absensi = [
    'إذن' => $absensiRaw->get('I', 0),
    'مرض' => $absensiRaw->get('S', 0),
    'بدون عذر' => $absensiRaw->get('A', 0),
];


    $jumlahHafalanPembacaan = count($nilaiPerMapel) * 2;


    $kepalaMadrasah = 'Edi Irawan';
$catatanWaliKelas = ''; // kalau belum ada catatan, isi default
 $jumlahHafalanPembacaan = count($nilaiPerMapel) * 2;
return view('ustadz.rapor.detail', compact(
    'santri',
    'nilaiPerMapel',
    'rataRataKeseluruhan',
    'currentTahunAjaran',
    'currentSemester',
    'currentSantriRank',
    'absensi',
    'ustadz',
    'waliSantri',
    'kepalaMadrasah',
    'catatanWaliKelas',
    'jumlahHafalanPembacaan'
    
));



    }
    public function izinMapelSaya()
    {
        $ustadzId = auth()->user()->ustadz->id ?? auth()->id(); // sesuaikan dengan struktur kamu
        $hariIni = now()->format('Y-m-d');

        // Ambil semua izin mapel yang belum disetujui & ustadz yang bersangkutan
        $izinMapels = IzinMapel::with(['perizinan.santri'])
            ->where('tanggal', $hariIni)
            ->where('ustadz_id', $ustadzId)
            ->whereHas('perizinan', fn($q) => $q->where('status_persetujuan', 'Menunggu'))
            ->orderBy('jam_ke')
            ->get();

        return view('ustadz.izin-mapel.index', compact('izinMapels'));
    }

    public function setujuiIzinMapel(IzinMapel $izin)
    {
        $perizinan = $izin->perizinan;
        $santriId = $perizinan->santri_id;

        // Tandai izin mapel ini sebagai disetujui
        $izin->update(['status' => 'Disetujui']);

        // Tandai kehadiran otomatis (jika pakai tabel presensi)
        Kehadiran::updateOrCreate([
            'santri_id' => $santriId,
            'tanggal' => $izin->tanggal,
            'jam_ke' => $izin->jam_ke,
            'mapel' => $izin->mapel,
        ], [
            'status' => 'izin',
        ]);

        return back()->with('success', 'Izin mapel berhasil disetujui dan presensi ditandai!');
    }

    public function showImamSchedules()
    {
        $user = Auth::user();
        $ustadz = $user->ustadz;

        if (!$ustadz) {
            return redirect()->route('login')->with('error', 'Data ustadz tidak ditemukan.');
        }

        // Ambil jadwal yang ditugaskan kepada ustadz ini sebagai imam atau muadzin
        $imamSchedules = JadwalPengurus::whereHasMorph('anggota', [Ustadz::class], function ($query) use ($ustadz) {
                                            $query->where('anggota_id', $ustadz->id);
                                        })
                                        ->whereIn('jenis_jadwal', ['Imam Sholat', 'Imam Mujahadah Maghrib', 'Imam Mujahadah Malam', 'Adzan'])
                                        ->with('kepengurusan.santri') // Untuk melihat siapa pengurus yang membuat jadwal
                                        ->orderBy('tanggal', 'desc')
                                        ->orderBy('waktu', 'desc')
                                        ->paginate(15);

        return view('ustadz.jadwal.imam_schedules', compact('imamSchedules', 'ustadz'));
    }

}
