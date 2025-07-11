<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Kelas;
use App\Models\Asrama;
use App\Models\User;
use App\Models\Role;
use App\Models\Wali;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Kehadiran;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\HafalanSantri;
use App\Models\MataPelajaran;
use App\Models\Kepengurusan;
use App\Models\JadwalPengurus; // Pastikan baris ini ada

use App\Models\Nilai;
use App\Models\Pelanggaran;
use App\Models\Perizinan;
use App\Models\JadwalPelajaran;


class SantriController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua santri (untuk Admin).
     */
    public function index()
    {
        $santri = Santri::with(['kelas', 'asrama', 'user'])->latest()->paginate(10);
        return view('admin.santri.index', compact('santri'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah santri baru, beserta NISN otomatis.
     */
    public function create()
    {
        $kelas = Kelas::all();
        $asrama = Asrama::all();

        $tahunMasuk = now()->format('y'); // contoh: 25
        $lastSantri = Santri::where('nisn', 'like', $tahunMasuk . '%')->latest('nisn')->first();
        $lastUrutan = $lastSantri ? (int)substr($lastSantri->nisn, 2) : 0;

        $newNisn = $tahunMasuk . str_pad($lastUrutan + 1, 7, '0', STR_PAD_LEFT);

        return view('admin.santri.create', compact('kelas', 'asrama', 'newNisn'));
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data santri baru dan membuatkan akun login (User) untuknya.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|string|max:255|unique:santri,nisn',
            'nama_lengkap' => 'required|string|max:255',
            'nama_panggilan' => 'nullable|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'agama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp_santri' => ['required', 'regex:/^(08|628)[0-9]{8,13}$/'],
            'angkatan_masuk' => 'required|string|max:10',
            'status_aktif' => 'required|in:Aktif,Non-aktif,Lulus,Dikeluarkan',
            'kelas_id' => 'nullable|exists:kelas,id',
            'asrama_id' => 'nullable|exists:asrama,id',
            'email' => 'nullable|email|max:255|unique:users,email',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $roleId = Role::where('name', 'Santri')->value('id');
        if (!$roleId) {
            return back()->withErrors(['role_id' => 'Role "Santri" belum ada!'])->withInput();
        }

        DB::transaction(function () use ($request, $roleId) {
            $fotoPath = null;
            if ($request->hasFile('foto_profil')) {
                $imageName = time() . '.' . $request->foto_profil->extension();
                $request->foto_profil->move(public_path('images/santri'), $imageName);
                $fotoPath = 'images/santri/' . $imageName;
            }

            $noHp = $request->no_hp_santri;
            if (str_starts_with($noHp, '08')) {
                $noHp = '62' . substr($noHp, 1);
            }

            $santri = Santri::create([
                'nisn' => $request->nisn,
                'nama_lengkap' => $request->nama_lengkap,
                'nama_panggilan' => $request->nama_panggilan,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'agama' => 'required|string|max:255',
                'alamat' => 'required|string',
                'no_hp_santri' => $noHp,
                'angkatan_masuk' => $request->angkatan_masuk,
                'status_aktif' => $request->status_aktif,
                'kelas_id' => $request->kelas_id,
                'asrama_id' => $request->asrama_id,
                'foto_profil' => $fotoPath,
            ]);

            $user = User::create([
                'name' => $santri->nama_lengkap,
                'email' => $request->email ?? 'santri' . time() . '@pesantren.com',
                'password' => bcrypt('password'),
                'role_id' => $roleId,
                'related_entity_id' => $santri->id,
                'related_entity_type' => \App\Models\Santri::class,
            ]);

            $santri->user_id = $user->id;
            $santri->save();
        });

        return redirect()->route('admin.santri.index')->with('success', 'Santri dan akun login berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     * Menampilkan detail santri tertentu (untuk Admin).
     */
    public function show(Santri $santri)
    {
        $santri->load(['user', 'kelas', 'asrama', 'nilai', 'kehadiran', 'pelanggaran', 'perizinan']);
        return view('admin.santri.show', compact('santri'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit santri tertentu (untuk Admin).
     */
    public function edit(Santri $santri)
    {
        $kelas = Kelas::all();
        $asrama = Asrama::all();
        return view('admin.santri.edit', compact('santri', 'kelas', 'asrama'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data santri di database (untuk Admin).
     */
    public function update(Request $request, Santri $santri)
    {
        $request->validate([
            'nisn' => ['required', 'string', 'max:255', Rule::unique('santri')->ignore($santri->id)],
            'nama_lengkap' => 'required|string|max:255',
            'nama_panggilan' => 'nullable|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'agama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp_santri' => [
                'required',
                'regex:/^(08|628)[0-9]{8,13}$/',
            ],
            'angkatan_masuk' => 'required|string|max:10',
            'status_aktif' => 'required|in:Aktif,Non-aktif,Lulus,Dikeluarkan',
            'kelas_id' => 'nullable|exists:kelas,id',
            'asrama_id' => 'nullable|exists:asrama,id',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('foto_profil');

        if ($request->hasFile('foto_profil')) {
            if ($santri->foto_profil && file_exists(public_path($santri->foto_profil))) {
                unlink(public_path($santri->foto_profil));
            }
            $imageName = time().'.'.$request->foto_profil->extension();
            $request->foto_profil->move(public_path('images/santri'), $imageName);
            $data['foto_profil'] = 'images/santri/' . $imageName;
        }

        $noHp = $request->input('no_hp_santri');
        if (str_starts_with($noHp, '08')) {
                $noHp = '62' . substr($noHp, 1);
            }
        $data['no_hp_santri'] = $noHp;

        $santri->update($data);

        return redirect()->route('admin.santri.index')->with('success', 'Data santri berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus santri dari database (untuk Admin).
     */
    public function destroy(Santri $santri)
    {
        if ($santri->user) {
            $santri->user->delete();
        }

        if ($santri->foto_profil && file_exists(public_path($santri->foto_profil))) {
            unlink(public_path($santri->foto_profil));
        }
        $santri->delete();

        return redirect()->route('admin.santri.index')->with('success', 'Data santri berhasil dihapus!');
    }

    /**
     * Menampilkan halaman dashboard untuk santri.
     */
      public function dashboardSantri()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Anda harus login untuk mengakses dashboard.');
        }

        // Logic untuk related_entity_id dan related_entity_type (dipertahankan dari kode pengguna)
        // Ini memastikan bahwa user memiliki relasi yang benar ke entitas santri
        if (is_null($user->related_entity_id) || is_null($user->related_entity_type)) {
            $santri = Santri::where('user_id', $user->id)->first();

            if ($santri) {
                $user->related_entity_id = $santri->id;
                $user->related_entity_type = Santri::class;
                $user->save();

                if (is_null($santri->user_id)) {
                    $santri->user_id = $user->id;
                    $santri->save();
                }
            }
        }

        // Pastikan santri di-load ulang setelah potensi update related_entity_id
        // Atau ambil langsung dari relasi user
        $santri = $user->santri;

        if (!$santri) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Data santri tidak ditemukan. Silakan hubungi admin.');
        }

        // Ambil data kepengurusan aktif santri ini
        $pengurusAktif = Kepengurusan::where('santri_id', $santri->id)
                                     ->where('is_active', true)
                                     ->first();

        $isPengurusAktif = !is_null($pengurusAktif);

        // 📆 Jadwal Pelajaran Hari Ini (dipertahankan dari kode pengguna)
        Carbon::setLocale('id');
        $todayDayName = Carbon::now()->dayName;

        $jadwalPelajaranHariIni = JadwalPelajaran::where('kelas_id', $santri->kelas_id)
                                                 ->where('hari', $todayDayName)
                                                 ->with(['mataPelajaran', 'ustadz'])
                                                 ->orderBy('jam_mulai')
                                                 ->get();

        // --- BAGIAN PENTING: Jadwal Pengurus Hari Ini (Untuk Santri yang Ditugaskan) ---
        $todayDate = Carbon::today()->toDateString(); // Format YYYY-MM-DD

        // Query untuk mengambil jadwal pengurus di mana santri yang login adalah anggota yang ditugaskan
        $rawJadwalPengurus = JadwalPengurus::where('tanggal', $todayDate)
            ->whereHas('santriAnggota', function ($q) use ($santri) {
                // Memastikan santri.id yang di-join oleh whereHas cocok dengan ID santri yang login.
                // 'santri.id' merujuk ke kolom 'id' pada tabel 'santri' yang di-join oleh relasi many-to-many.
                $q->where('santri.id', $santri->id);
            })
            // Jika ada kemungkinan santri juga ditugaskan sebagai ustadz, dan ada relasi yang sesuai,
            // Anda bisa menambahkan orWhereHas untuk ustadzAnggota di sini.
            // Contoh (jika Santri memiliki user_id yang sama dengan Ustadz, atau relasi lain):
            /*
            ->orWhereHas('ustadzAnggota', function ($q) use ($santri) {
                // Asumsi: Ada cara untuk mengidentifikasi Ustadz dari Santri (misal via user_id)
                // $q->where('ustadz.user_id', $santri->user_id);
            })
            */
            ->with(['kepengurusan.santri', 'santriAnggota', 'ustadzAnggota']) // Muat relasi yang diperlukan
            ->orderBy('waktu', 'asc')
            ->get(); // Ambil hasilnya

        // Kelompokkan berdasarkan jabatan kepengurusan. Ini akan menghasilkan koleksi dari koleksi,
        // di mana kunci utamanya adalah jabatan kepengurusan.
        $jadwalPengurusHariIni = $rawJadwalPengurus->groupBy('kepengurusan.jabatan');

        // --- AKHIR BAGIAN PENTING ---

        // 📊 Rekap Kehadiran Bulan Ini (dipertahankan dari kode pengguna)
        $bulanIni = now()->month;
        $tahunIni = now()->year;

        $rekapKehadiran = Kehadiran::where('santri_id', $santri->id)
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->selectRaw('SUM(CASE WHEN status_kehadiran = "H" THEN 1 ELSE 0 END) as hadir')
            ->selectRaw('SUM(CASE WHEN status_kehadiran = "I" THEN 1 ELSE 0 END) as izin')
            ->selectRaw('SUM(CASE WHEN status_kehadiran = "S" THEN 1 ELSE 0 END) as sakit')
            ->selectRaw('SUM(CASE WHEN status_kehadiran = "A" THEN 1 ELSE 0 END) as alpha')
            ->first() ?? (object)['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0];

        // 📈 Rata-rata Nilai (dipertahankan dari kode pengguna)
        $rataRataNilai = 0;
        $nilaiCollection = $santri->nilai ?? collect();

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

        // 📛 Total Pelanggaran (dipertahankan dari kode pengguna)
        $totalPelanggaran = $santri->pelanggaran()->count() ?? 0;

        // 📝 Status Perizinan Terbaru (dipertahankan dari kode pengguna)
        $statusPerizinanTerbaru = $santri->perizinan()->latest('created_at')->value('status_persetujuan') ?? 'Tidak ada';

        // Jumlah Izin Pending (dipertahankan dari kode pengguna)
        $jumlahIzinPending = Perizinan::where('santri_id', $santri->id)->where('status_persetujuan', 'Pending')->count();

        // Progres Hafalan (dipertahankan dari kode pengguna)
        $progressHafalan = HafalanSantri::where('santri_id', $santri->id)->sum('progress_point');

        $santri->loadMissing('kelas', 'asrama');

        return view('dashboard.santri', compact(
            'user',
            'santri',
            'rekapKehadiran',
            'rataRataNilai',
            'totalPelanggaran',
            'statusPerizinanTerbaru',
            'jadwalPelajaranHariIni',
            'jadwalPengurusHariIni',
            'pengurusAktif',
            'isPengurusAktif',
            'jumlahIzinPending',
            'progressHafalan'
        ));
    }

    /**
     * Metode untuk menampilkan jadwal pelajaran santri.
     */
    public function showJadwal()
    {
        $santri = Auth::user()->santri;

        if (!$santri) {
            return redirect('/login')->with('error', 'Data santri tidak ditemukan untuk akun ini.');
        }

        if (!$santri->kelas_id) {
            return redirect()->back()->with('error', 'Kelas tidak ditemukan untuk santri ini.');
        }

        $jadwal = JadwalPelajaran::where('kelas_id', $santri->kelas_id)
                                ->with('mataPelajaran', 'ustadz')
                                ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
                                ->orderBy('jam_mulai', 'asc')
                                ->get()
                                ->groupBy('hari');

        return view('santri.jadwal', compact('jadwal', 'santri'));
    }

    /**
     * Metode untuk menampilkan nilai-nilai santri.
     */
    public function showNilai()
    {
        $santri = Auth::user()->santri;

        if (!$santri) {
            return redirect('/login')->with('error', 'Data santri tidak ditemukan untuk akun ini.');
        }

        $nilais = Nilai::where('santri_id', $santri->id)
                      ->with('mataPelajaran')
                      ->orderBy('tahun_ajaran', 'desc')
                      ->orderBy('semester', 'desc')
                      ->get();

        return view('santri.nilai', compact('nilais', 'santri'));
    }

    /**
     * Metode untuk menampilkan riwayat kehadiran santri secara detail.
     */
    public function showKehadiranPribadi()
    {
        $user = Auth::user();

        if (!$user || !$user->santri) {
            return redirect()->route('dashboard')->with('error', 'Data santri tidak ditemukan untuk akun ini.');
        }

        $santri = $user->santri;

        $kehadiranPribadi = Kehadiran::where('santri_id', $santri->id)
                                     ->with(['jadwalPelajaran.mataPelajaran'])
                                     ->orderBy('tanggal', 'desc')
                                     ->get();

        return view('santri.kehadiran', compact('kehadiranPribadi', 'santri'));
    }


    /**
     * Metode untuk menampilkan catatan pelanggaran santri.
     */
    public function showPelanggaran()
    {
        $santri = Auth::user()->santri;

        if (!$santri) {
            return redirect('/login')->with('error', 'Data santri tidak ditemukan untuk akun ini.');
        }

        $pelanggaran = Pelanggaran::where('santri_id', $santri->id)
                                    ->orderBy('tanggal_pelanggaran', 'desc')
                                    ->get();

        return view('santri.pelanggaran', compact('pelanggaran', 'santri'));
    }

    /**
     * Metode untuk menampilkan daftar perizinan santri.
     * Termasuk form pengajuan.
     */
    public function showPerizinanForm(Request $request)
    {
        $santri = Auth::user()->santri;

        if (!$santri) {
            return redirect('/login')->with('error', 'Data santri tidak ditemukan untuk akun ini.');
        }

        $semuaPerizinan = \App\Models\Perizinan::where('santri_id', $santri->id)
            ->orderByDesc('created_at')
            ->get();

        $perizinanTerakhir = $semuaPerizinan->first();

        $jadwalDalamRentang = collect();

        if ($request->filled(['tanggal_mulai_izin', 'tanggal_selesai_izin'])) {
            try {
                $tanggalMulai = Carbon::parse($request->tanggal_mulai_izin);
                $tanggalSelesai = Carbon::parse($request->tanggal_selesai_izin);

                $rangeTanggal = CarbonPeriod::create($tanggalMulai, $tanggalSelesai);

                foreach ($rangeTanggal as $tanggal) {
                    $hari = $tanggal->translatedFormat('l');
                    $jadwal = \App\Models\JadwalPelajaran::with('matapelajaran', 'ustadz')
                        ->where('kelas_id', $santri->kelas_id)
                        ->where('hari', $hari)
                        ->orderBy('jam_ke')
                        ->get();

                    if ($jadwal->isNotEmpty()) {
                        $jadwal->each(fn ($j) => $j->tanggal_real = $tanggal->toDateString());
                        $jadwalDalamRentang->put($tanggal->toDateString(), $jadwal);
                    }
                }
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Gagal memuat jadwal: ' . $e->getMessage());
            }
        }

        return view('santri.perizinan', compact(
            'santri',
            'semuaPerizinan',
            'perizinanTerakhir',
            'jadwalDalamRentang'
        ));
    }

    /**
     * Menyimpan pengajuan perizinan dari Santri.
     */
    public function storePerizinanSantri(Request $request)
    {
        $user = Auth::user();
        $santri = $user->santri;

        if (!$santri) {
            return redirect()->back()->with('error', 'Data santri tidak ditemukan.');
        }

        try {
            $request->validate([
                'jenis_izin' => 'required|string|max:255',
                'alasan_izin' => 'required|string|max:1000',
                'tanggal_mulai_izin' => 'required|date',
                'tanggal_selesai_izin' => 'required|date|after_or_equal:tanggal_mulai_izin',
            ]);

            DB::transaction(function () use ($request, $santri) {
                Perizinan::create([
                    'santri_id' => $santri->id,
                    'tanggal_pengajuan' => \Carbon\Carbon::now(),
                    'tanggal_mulai_izin' => $request->tanggal_mulai_izin,
                    'tanggal_selesai_izin' => $request->tanggal_selesai_izin,
                    'jenis_izin' => $request->jenis_izin,
                    'alasan_izin' => $request->alasan_izin,
                    'status_persetujuan' => 'Menunggu',
                ]);
            });

            return redirect()->route('santri.perizinan.index')->with('success', 'Pengajuan izin Anda berhasil dikirim! Menunggu persetujuan.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengajukan izin: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan halaman informasi profil anak untuk Wali Santri.
     * Mengambil data santri yang terkait dengan user wali.
     */
     public function waliInfo()
    {
        $user = Auth::user();

        if (!$user) {
            dd('DEBUG: ERROR - User tidak terautentikasi. Pastikan Anda sudah login.');
        }
        $loggedInUserId = $user->id;

        $wali = Wali::where('user_id', $loggedInUserId)->first();

        if (!$wali) {
            dd('DEBUG: ERROR - Profil Wali tidak ditemukan.', [
                'User ID yang login' => $loggedInUserId,
                'Pesan' => 'Mohon periksa tabel `wali` di database Anda. Pastikan ada entri dengan `user_id` = ' . $loggedInUserId . '.'
            ]);
        }
        $waliProfileId = $wali->id;

        $santri = Santri::where('wali_id', $waliProfileId)->get();

        if ($santri->isEmpty()) {
            dd('DEBUG: ERROR - Data santri anak tidak ditemukan untuk akun wali ini.', [
                'User ID yang login' => $loggedInUserId,
                'ID Profil Wali yang ditemukan (wali.id)' => $waliProfileId,
                'Pesan' => 'Meskipun wali ditemukan, tidak ada santri yang memiliki `wali_id` = ' . $waliProfileId . '.'
            ]);
        }

        $santri->load(['kelas', 'asrama', 'user']);

        return view('wali.santri.info', compact('santri', 'wali'));
    }

     public function showHafalanProgress()
    {
        $user = Auth::user();
        $santri = $user->santri;

        if (!$santri) {
            return redirect()->route('dashboard')->with('error', 'Akun ini tidak terkait dengan data santri.');
        }

        $hafalanData = HafalanSantri::where('santri_id', $santri->id)
                                     ->with('jenisHafalanMaster')
                                     ->get();

        $chartData = [];
        foreach ($hafalanData as $hafalan) {
            if ($hafalan->jenisHafalanMaster) {
                $chartData[] = [
                    'nama_kitab' => $hafalan->jenisHafalanMaster->nama_mapel,
                    'progress_point' => $hafalan->progress_point,
                    'total_target_units' => $hafalan->jenisHafalanMaster->total_halaman_ayat_bait,
                    'unit_type' => $hafalan->jenisHafalanMaster->unit_type ?? 'Bait',
                    'percentage' => $hafalan->getProgressPercentageAttribute(),
                ];
            }
        }

        return view('santri.hafalan.progress', compact('santri', 'chartData'));
    }
}
