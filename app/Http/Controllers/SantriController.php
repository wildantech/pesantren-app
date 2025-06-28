<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Kelas;
use App\Models\Asrama;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Kehadiran;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // Pastikan Carbon diimpor!

// Import model lain yang Anda gunakan di controller ini
use App\Models\Nilai;
use App\Models\Pelanggaran;
use App\Models\Perizinan; // Pastikan Perizinan Model diimpor!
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

        $lastSantri = Santri::latest('id')->first();
        $lastNisnNumber = $lastSantri ? (int) $lastSantri->nisn : 0;
        $newNisn = str_pad($lastNisnNumber + 1, 10, '0', STR_PAD_LEFT);

        return view('admin.santri.create', compact('kelas', 'asrama', 'newNisn'));
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data santri baru dan membuatkan akun login (User) untuknya.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_name' => ['required', 'string', 'max:255'],
            'user_email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'user_password' => ['required', 'string', 'min:6', 'confirmed'],

            'nisn' => 'required|string|max:255|unique:santri,nisn',
            'nama_lengkap' => 'required|string|max:255',
            'nama_panggilan' => 'nullable|string|max:255',
            'tempat_lahir' => 'required|date',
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

        $idRoleSantri = Role::where('name', 'Santri')->value('id');
        if (!$idRoleSantri) {
            return back()->withErrors(['role_id' => 'Role "Santri" belum ada di tabel roles! Silakan tambahkan role tersebut terlebih dahulu.'])->withInput();
        }

        DB::transaction(function () use ($request, $idRoleSantri) {
            $user = User::create([
                'name' => $request->user_name,
                'email' => $request->user_email,
                'password' => Hash::make($request->user_password),
                'role_id' => $idRoleSantri,
            ]);

            $fotoProfilPath = null;
            if ($request->hasFile('foto_profil')) {
                $imageName = time().'.'.$request->foto_profil->extension();
                $request->foto_profil->move(public_path('images/santri'), $imageName);
                $fotoProfilPath = 'images/santri/' . $imageName;
            }

            $dataSantri = $request->except([
                '_token', 'user_name', 'user_email', 'user_password', 'user_password_confirmation', 'foto_profil'
            ]);

            $noHp = $request->input('no_hp_santri');
            if (str_starts_with($noHp, '08')) {
                $noHp = '62' . substr($noHp, 1);
            }
            $dataSantri['no_hp_santri'] = $noHp;

            $dataSantri['user_id'] = $user->id;

            if ($fotoProfilPath) {
                $dataSantri['foto_profil'] = $fotoProfilPath;
            }

            Santri::create($dataSantri);
        });

        return redirect()->route('admin.santri.index')->with('success', 'Santri baru dan akun login berhasil ditambahkan!');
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
            'tempat_lahir' => 'required|date',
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

        $santri = $user->santri;

        if (!$santri) {
            return redirect('/login')->with('error', 'Data santri tidak ditemukan untuk akun ini. Silakan hubungi admin.');
        }

        $rataRataNilai = 0;
        $totalPelanggaran = 0;
        $statusPerizinanTerbaru = 'Tidak ada';

        $bulanIni = now()->month;
        $tahunIni = now()->year;

        $rekapKehadiran = Kehadiran::where('santri_id', $santri->id)
                                ->whereMonth('tanggal', $bulanIni)
                                ->whereYear('tanggal', $tahunIni)
                                ->selectRaw('SUM(CASE WHEN status_kehadiran = "H" THEN 1 ELSE 0 END) as hadir')
                                ->selectRaw('SUM(CASE WHEN status_kehadiran = "I" THEN 1 ELSE 0 END) as izin')
                                ->selectRaw('SUM(CASE WHEN status_kehadiran = "S" THEN 1 ELSE 0 END) as sakit')
                                ->selectRaw('SUM(CASE WHEN status_kehadiran = "A" THEN 1 ELSE 0 END) as alpha')
                                ->first();

        if (!$rekapKehadiran) {
            $rekapKehadiran = (object)['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0];
        }

        if (method_exists($santri, 'nilai') && $santri->nilai()->exists()) {
            $totalNilaiKumulatif = 0;
            $jumlahMapelDinilai = 0;
            foreach ($santri->nilai as $item) {
                $countPerMapel = 0;
                $sumPerMapel = 0;
                if (isset($item->nilai_hafalan) && is_numeric($item->nilai_hafalan)) {
                    $sumPerMapel += $item->nilai_hafalan;
                    $countPerMapel++;
                }
                if (isset($item->nilai_pembacaan) && is_numeric($item->nilai_pembacaan)) {
                    $sumPerMapel += $item->nilai_pembacaan;
                    $countPerMapel++;
                }
                if (isset($item->nilai_pemahaman) && is_numeric($item->nilai_pemahaman)) {
                    $sumPerMapel += $item->nilai_pemahaman;
                    $countPerMapel++;
                }
                if ($countPerMapel > 0) {
                    $totalNilaiKumulatif += ($sumPerMapel / $countPerMapel);
                    $jumlahMapelDinilai++;
                }
            }
            if ($jumlahMapelDinilai > 0) {
                $rataRataNilai = round($totalNilaiKumulatif / $jumlahMapelDinilai, 2);
            }
        }


        if (method_exists($santri, 'pelanggaran') && $santri->pelanggaran()->exists()) {
            $totalPelanggaran = $santri->pelanggaran()->count();
        }

        if (method_exists($santri, 'perizinan') && $santri->perizinan()->exists()) {
            $perizinanTerbaru = $santri->perizinan()->latest('created_at')->first();
            if ($perizinanTerbaru) {
                $statusPerizinanTerbaru = $perizinanTerbaru->status;
            }
        }

        return view('dashboard.santri', compact(
            'user',
            'santri',
            'rekapKehadiran',
            'rataRataNilai',
            'totalPelanggaran',
            'statusPerizinanTerbaru'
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
     * Catatan: Rute santri.nilai.index sekarang mengarah ke NilaiController::santriIndex().
     * Metode ini dipertahankan di SantriController jika ada kebutuhan lain yang memanggilnya.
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
        $santri = Auth::user()->santri;

        if (!$santri) {
            return redirect('/login')->with('error', 'Data santri tidak ditemukan untuk akun ini.');
        }

        $kehadiranPribadi = Kehadiran::where('santri_id', $santri->id)
                                ->with('mataPelajaran')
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
    public function showPerizinanForm()
    {
        $santri = Auth::user()->santri;

        if (!$santri) {
            return redirect('/login')->with('error', 'Data santri tidak ditemukan untuk akun ini.');
        }

        // Mengambil semua perizinan terkait santri yang sedang login
        $semuaPerizinan = Perizinan::where('santri_id', $santri->id)
                                   ->orderBy('created_at', 'desc')
                                   ->get();

        // Mengambil perizinan terakhir (bisa digunakan untuk mengisi form default, dll.)
        $perizinanTerakhir = $semuaPerizinan->first();

        return view('santri.perizinan', compact('perizinanTerakhir', 'semuaPerizinan', 'santri'));
    }

    /**
     * Menyimpan pengajuan perizinan dari Santri.
     */
    public function storePerizinanSantri(Request $request)
    {
        $user = Auth::user();
        $santri = $user->santri; // Dapatkan objek santri yang sedang login

        if (!$santri) {
            return redirect()->back()->with('error', 'Data santri tidak ditemukan untuk akun ini.');
        }

        $request->validate([
            // santri_id tidak perlu divalidasi dari request karena kita akan mengambil dari Auth::user()->santri->id
            'jenis_izin' => 'required|string|max:255',
            'alasan_izin' => 'required|string|max:1000',
            'tanggal_mulai_izin' => 'required|date',
            'tanggal_selesai_izin' => 'required|date|after_or_equal:tanggal_mulai_izin',
        ]);

        Perizinan::create([
            'santri_id' => $santri->id, // Ambil santri_id dari user yang login
            'tanggal_pengajuan' => Carbon::now(), // Isi tanggal pengajuan otomatis
            'tanggal_mulai_izin' => $request->tanggal_mulai_izin,
            'tanggal_selesai_izin' => $request->tanggal_selesai_izin,
            'jenis_izin' => $request->jenis_izin,
            'alasan_izin' => $request->alasan_izin,
            'status_persetujuan' => 'Menunggu Persetujuan', // Default status saat diajukan
        ]);

        return redirect()->back()->with('success', 'Pengajuan izin Anda berhasil dikirim! Menunggu persetujuan.');
    }


    /**
     * Menampilkan halaman informasi profil anak untuk Wali Santri.
     * Mengambil data santri yang terkait dengan user wali.
     */
    public function waliInfo()
    {
        $user = Auth::user();

        $santri = $user->santri;

        if (!$santri) {
             return redirect()->back()->with('error', 'Data santri anak tidak ditemukan untuk akun wali ini.');
        }

        return view('wali.santri.info', compact('santri'));
    }
}
