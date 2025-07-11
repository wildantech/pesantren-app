<?php

namespace App\Http\Controllers;

use App\Models\Perizinan;
use App\Models\Santri;
use App\Models\Ustadz;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Carbon\Period;
use Illuminate\Support\Facades\DB;
use App\Models\Wali; // Pastikan model Wali sudah ada


use App\Models\IzinMapel;
use App\Models\JadwalPelajaran;


class PerizinanController extends Controller
{
    /**
     * Display a listing of the resource (for Admin).
     */
    public function index()
    {
        $perizinan = Perizinan::with(['santri'])->latest()->paginate(10);
        return view('admin.perizinan.index', compact('perizinan'));

        
    }

    /**
     * Show the form for creating a new resource (for Admin).
     */
    
    public function create()
    {
        
        $santri = Santri::all();
        $jenis_izin_options = ['Sakit', 'Pulang Kampung', 'Acara Keluarga', 'Dinas', 'Lain-lain'];
        $status_persetujuan_options = ['Menunggu', 'Disetujui', 'Ditolak'];
        return view('admin.perizinan.create', compact('santri', 'jenis_izin_options', 'status_persetujuan_options'));
    }

    /**
     * Store a newly created resource in storage (untuk Admin).
     */
    public function store(Request $request)
{
    try {
        $request->validate([
            'jenis_izin' => 'required|string|max:255',
            'tanggal_mulai_izin' => 'required|date',
            'tanggal_selesai_izin' => 'required|date|after_or_equal:tanggal_mulai_izin',
            'alasan_izin' => 'required|string|max:1000',
        ]);

        $santri = auth()->user()->santri;

        Perizinan::create([
            'santri_id' => $santri->id,
            'tanggal_pengajuan' => now(),
            'tanggal_mulai_izin' => $request->tanggal_mulai_izin,
            'tanggal_selesai_izin' => $request->tanggal_selesai_izin,
            'jenis_izin' => $request->jenis_izin,
            'alasan_izin' => $request->alasan_izin,
            'status_persetujuan' => 'Menunggu',
        ]);

        return redirect()->route('santri.perizinan')->with('success', 'Pengajuan izin berhasil!');
    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()->withErrors($e->errors())->withInput();
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan perizinan: ' . $e->getMessage())->withInput();
    }
}
    /**
     * Display the specified resource (for Admin).
     */
    public function show(Perizinan $perizinan)
    {
        $perizinan->load('santri');
        return view('admin.perizinan.show', compact('perizinan'));
    }

    /**
     * Show the form for editing the specified resource (for Admin).
     */
    public function edit(Perizinan $perizinan)
    {
        $santri = Santri::all();
        $jenis_izin_options = ['Sakit', 'Pulang Kampung', 'Acara Keluarga', 'Dinas', 'Lain-lain'];
        $status_persetujuan_options = ['Menunggu', 'Disetujui', 'Ditolak'];
        return view('admin.perizinan.edit', compact('perizinan', 'santri', 'jenis_izin_options', 'status_persetujuan_options'));
    }

    /**
     * Update the specified resource in storage (for Admin).
     */
    public function update(Request $request, Perizinan $perizinan)
    {
        try {
            $request->validate([
                'santri_id' => ['required', 'exists:santri,id'],
                'tanggal_pengajuan' => 'required|date',
                'tanggal_mulai_izin' => 'required|date',
                'tanggal_selesai_izin' => 'required|date|after_or_equal:tanggal_mulai_izin',
                'jenis_izin' => 'required|string|max:255',
                'alasan_izin' => 'required|string|max:1000',
                'status_persetujuan' => 'required|in:Menunggu,Disetujui,Ditolak',
                'catatan_admin' => 'nullable|string|max:1000',
            ]);

            $perizinan->update($request->all());

            return redirect()->route('admin.perizinan.index')->with('success', 'Perizinan berhasil diperbarui!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui perizinan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage (for Admin).
     */
    public function destroy(Perizinan $perizinan)
    {
        try {
            $perizinan->delete();
            return redirect()->route('admin.perizinan.index')->with('success', 'Perizinan berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus perizinan: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan daftar perizinan yang perlu ditinjau oleh Ustadz.
     */
    public function ustadzIndex()
    {
        $perizinan = Perizinan::with('santri')
            ->where('status_persetujuan', 'Menunggu')
            ->orderBy('tanggal_pengajuan', 'asc')
            ->get();

        return view('ustadz.perizinan.index', compact('perizinan'));
    }

    /**
     * Mengubah status perizinan oleh Ustadz.
     */
    public function setStatusUstadz(Request $request, Perizinan $perizinan)
    {
        try {
            $request->validate([
                'status_persetujuan' => 'required|in:Disetujui,Ditolak',
                'catatan_ustadz' => 'nullable|string|max:1000',
            ]);

            $perizinan->update([
                'status_persetujuan' => $request->status_persetujuan,
                'catatan_ustadz' => $request->catatan_ustadz,
            ]);

            return redirect()->route('ustadz.perizinan.index')->with('success', 'Status perizinan berhasil diperbarui.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui status perizinan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan daftar perizinan untuk Wali Santri.
     */
    

    public function ajukan()
    {
        $user = Auth::user();

        // --- DEBUG 1: Pastikan user terautentikasi dan dapatkan ID-nya ---
        if (!$user) {
            dd('ERROR: User tidak terautentikasi. Pastikan Anda login.');
        }
        $loggedInUserId = $user->id;
        // dd('DEBUG 1: User ID yang login:', $loggedInUserId); // Uncomment ini untuk melihat ID user login

        // --- DEBUG 2: Cari profil Wali yang terkait dengan user yang login ---
        $wali = Wali::where('user_id', $loggedInUserId)->first();

        if (!$wali) {
            dd('ERROR: Profil Wali tidak ditemukan untuk user_id: ' . $loggedInUserId . '. Pastikan ada entri di tabel `wali` dengan `user_id` ini.');
        }
        $waliProfileId = $wali->id;
        // dd('DEBUG 2: ID Profil Wali yang ditemukan (wali.id):', $waliProfileId); // Uncomment ini untuk melihat ID profil wali

        // --- DEBUG 3: Cari santri yang terkait dengan ID profil Wali ini ---
        $santriList = Santri::where('wali_id', $waliProfileId)->get();

        // dd('DEBUG 3: Query untuk santri:', ['wali_id' => $waliProfileId, 'hasil_santri_list' => $santriList->toArray()]); // Uncomment ini untuk melihat query dan hasilnya

        if ($santriList->isEmpty()) {
            // --- DEBUG 4: Jika santriList kosong, tampilkan detail untuk verifikasi manual ---
            dd('ERROR: Tidak ada data santri yang terkait dengan akun ini.', [
                'User ID yang login' => $loggedInUserId,
                'ID Profil Wali yang dicari (wali.id)' => $waliProfileId,
                'Pesan' => 'Mohon periksa tabel `santri` di database Anda. Pastikan ada santri yang memiliki `wali_id` = ' . $waliProfileId . '.'
            ]);
            // return redirect()->back()->with('error', 'Tidak ada data santri yang terkait dengan akun ini.'); // Ini adalah baris asli jika tidak ada dd()
        }

        $jenis_izin_options = ['Sakit', 'Pulang Kampung', 'Acara Keluarga', 'Dinas', 'Lain-lain'];

        return view('wali.perizinan.ajukan', compact('santriList', 'jenis_izin_options'));
    }

    /**
     * Metode untuk menyetujui perizinan dan membuat entri IzinMapel secara otomatis.
     */
    public function approve(Perizinan $perizinan)
    {
        try {
            $perizinan->update([
                'status_persetujuan' => 'Disetujui',
            ]);

            $santri = $perizinan->santri;
            $kelasId = $santri->kelas_id;

            $tanggalMulai = Carbon::parse($perizinan->tanggal_mulai_izin);
            $tanggalSelesai = Carbon::parse($perizinan->tanggal_selesai_izin);

            $period = Period::create($tanggalMulai, $tanggalSelesai);

            foreach ($period as $tanggalIterasi) {
                $hari = strtolower($tanggalIterasi->locale('id')->isoFormat('dddd'));

                $jadwalHariItu = JadwalPelajaran::with('mataPelajaran')
                    ->where('kelas_id', $kelasId)
                    ->where('hari', $hari)
                    ->get();

                foreach ($jadwalHariItu as $jadwal) {
                    if (
                        !$jadwal->ustadz_id || !$jadwal->kelas_id || !$jadwal->jam_ke ||
                        !$jadwal->mataPelajaran || !isset($jadwal->mataPelajaran->nama_mapel)
                    ) {
                        \Log::warning('Skipping IzinMapel creation due to incomplete jadwal data.', ['jadwal' => $jadwal->toArray()]);
                        continue;
                    }

                    IzinMapel::create([
                        'perizinan_id' => $perizinan->id,
                        'ustadz_id' => $jadwal->ustadz_id,
                        'kelas_id' => $jadwal->kelas_id,
                        'mapel' => $jadwal->mataPelajaran->nama_mapel,
                        'jam_ke' => $jadwal->jam_ke,
                        'tanggal' => $tanggalIterasi->format('Y-m-d'),
                        'status' => 'izin',
                    ]);
                }
            }
            return back()->with('success', 'Izin berhasil disetujui dan dijadwalkan otomatis.');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menyetujui izin: ' . $e->getMessage());
        }
    }

    /**
     * Metode alternatif untuk menyetujui perizinan dan membuat/memperbarui entri IzinMapel.
     */
    public function approveAndGenerateMapel(Perizinan $perizinan)
    {
        try {
            $perizinan->update([
                'status_persetujuan' => 'Disetujui',
            ]);

            $santri = $perizinan->santri;
            $kelasId = $santri->kelas_id;

            $tanggalMulai = Carbon::parse($perizinan->tanggal_mulai_izin);
            $tanggalSelesai = Carbon::parse($perizinan->tanggal_selesai_izin);

            $period = Period::create($tanggalMulai, $tanggalSelesai);

            foreach ($period as $tanggalIterasi) {
                $hari = strtolower($tanggalIterasi->locale('id')->isoFormat('dddd'));

                $jadwalHariItu = JadwalPelajaran::with('mataPelajaran')
                    ->where('kelas_id', $kelasId)
                    ->where('hari', $hari)
                    ->get();

                foreach ($jadwalHariItu as $jadwal) {
                    if (
                        !$jadwal->ustadz_id || !$jadwal->kelas_id || !$jadwal->jam_ke ||
                        !$jadwal->mataPelajaran || !isset($jadwal->mataPelajaran->nama_mapel)
                    ) {
                        \Log::warning('Skipping IzinMapel updateOrCreate due to incomplete jadwal data.', ['jadwal' => $jadwal->toArray()]);
                        continue;
                    }

                    IzinMapel::updateOrCreate([
                        'perizinan_id' => $perizinan->id,
                        'tanggal' => $tanggalIterasi->format('Y-m-d'),
                        'jam_ke' => $jadwal->jam_ke,
                    ], [
                        'ustadz_id' => $jadwal->ustadz_id,
                        'kelas_id' => $jadwal->kelas_id,
                        'mapel' => $jadwal->mataPelajaran->nama_mapel,
                        'status' => 'izin',
                    ]);
                }
            }
            return back()->with('success', 'Izin disetujui otomatis dan sudah dikonversi ke mapel harian.');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menyetujui izin (generate mapel): ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan form pengajuan perizinan untuk Santri, dengan daftar jadwal yang bisa dipilih.
     */

    public function createFormSantri(Request $request)
    {
        $santri = auth()->user()->santri;

        if (!$santri) {
            return redirect()->back()->with('error', 'Data santri tidak ditemukan untuk akun ini.');
        }

        $semuaPerizinan = Perizinan::where('santri_id', $santri->id)->latest()->get();

        $jadwalDalamRentang = collect();

        if ($request->filled('tanggal_mulai_izin') && $request->filled('tanggal_selesai_izin')) {
            $tanggalMulai = Carbon::parse($request->tanggal_mulai_izin);
            $tanggalSelesai = Carbon::parse($request->tanggal_selesai_izin);

            if ($tanggalSelesai->diffInDays($tanggalMulai) > 30) {
                return redirect()->back()->with('error', 'Rentang tanggal perizinan terlalu panjang. Maksimal 30 hari.');
            }

            $tanggalIterasi = $tanggalMulai->copy();

            while ($tanggalIterasi->lte($tanggalSelesai)) {
                $hari = $tanggalIterasi->locale('id')->isoFormat('dddd');

                // PENTING: Pastikan eager loading 'with()' ada di sini
                $jadwals = JadwalPelajaran::with('mataPelajaran', 'ustadz')
                    ->where('kelas_id', $santri->kelas_id)
                    ->where('hari', $hari)
                    ->orderBy('jam_mulai')
                    ->get();

                foreach ($jadwals as $jadwal) {
                    $jadwalDalamRentang->push([
                        'tanggal' => $tanggalIterasi->format('Y-m-d'),
                        'jadwal_id' => $jadwal->id,
                        // Mengakses relasi yang sudah di-eager load
                        'mapel' => $jadwal->mataPelajaran?->nama_mapel ?? '-',
                        'jam_ke' => $jadwal->jam_ke ?? '-',
                        'jam_mulai' => $jadwal->jam_mulai,
                        'jam_selesai' => $jadwal->jam_selesai,
                        'ustadz' => $jadwal->ustadz?->nama_lengkap ?? '-',
                        'full_id' => $jadwal->id . '-' . $tanggalIterasi->format('Y-m-d'),
                    ]);
                }

                $tanggalIterasi->addDay();
            }
        }

        return view('santri.perizinan', compact('semuaPerizinan', 'jadwalDalamRentang', 'santri'));
    }

    public function storeIzinMapelSantri(Request $request)
{
    $user = Auth::user();
    $santri = $user->santri;

    if (!$santri) {
        return redirect()->back()->with('error', 'Data santri tidak ditemukan.');
    }

    $request->validate([
        'jadwal_ids' => 'required|array|min:1',
        'alasan_izin' => 'required|string|max:1000',
        'tanggal_mulai_izin' => 'required|date',
        'tanggal_selesai_izin' => 'required|date|after_or_equal:tanggal_mulai_izin',
    ]);

    try {
        DB::transaction(function () use ($request, $santri) {
            // 💡 Buat entri perizinan utama
            $perizinan = \App\Models\Perizinan::create([
                'santri_id' => $santri->id,
                'tanggal_pengajuan' => now(),
                'tanggal_mulai_izin' => $request->tanggal_mulai_izin,
                'tanggal_selesai_izin' => $request->tanggal_selesai_izin,
                'jenis_izin' => 'Izin Tidak Masuk Kelas',
                'alasan_izin' => $request->alasan_izin,
                'status_persetujuan' => 'Menunggu',
            ]);

            foreach ($request->jadwal_ids as $jadwalId) {
                $jadwal = \App\Models\JadwalPelajaran::with('mataPelajaran', 'ustadz')->find($jadwalId);

                if (!$jadwal) continue;

                \App\Models\IzinMapel::create([
                    'perizinan_id' => $perizinan->id, // ⬅️ Kaitkan ke entri utama
                    'santri_id' => $santri->id,
                    'ustadz_id' => $jadwal->ustadz_id,
                    'kelas_id' => $jadwal->kelas_id,
                    'mapel_id' => $jadwal->mapel_id,
                    'jam_ke' => $jadwal->jam_ke,
                    'tanggal' => $jadwal->tanggal_real ?? now()->toDateString(),
                    'status' => 'Menunggu',
                    'catatan_penyetuju' => null,
                ]);
            }
        });

        return redirect()->route('santri.perizinan')->with('success', 'Izin mapel berhasil diajukan!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Gagal menyimpan izin: ' . $e->getMessage());
    }
}
public function waliIndex()
    {
        $user = Auth::user();

        // 1. Cari record Wali yang terkait dengan user yang sedang login
        $wali = Wali::where('user_id', $user->id)->first();

        if (!$wali) {
            return redirect()->back()->with('error', 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.');
        }

        // 2. Cari santri yang terkait dengan Wali ini
        $santri = Santri::where('wali_id', $wali->id)->first();

        if (!$santri) {
            return redirect()->back()->with('error', 'Data santri anak tidak ditemukan untuk akun wali ini. Pastikan NISN anak sudah terdaftar dan terhubung dengan akun wali Anda.');
        }

        // Ambil semua perizinan yang terkait dengan santri ini
        $perizinan = Perizinan::where('santri_id', $santri->id)
                                ->orderBy('created_at', 'desc')
                                ->get();

        return view('wali.perizinan.index', compact('perizinan', 'santri')); // Kirim juga objek santri ke view
    }

    /**
     * Menyimpan pengajuan perizinan dari Wali Santri.
     */
    public function storeWaliPerizinan(Request $request)
    {
        $user = Auth::user();

        // 1. Cari record Wali yang terkait dengan user yang sedang login
        $wali = Wali::where('user_id', $user->id)->first();

        if (!$wali) {
            return redirect()->back()->with('error', 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.');
        }

        // 2. Cari santri yang terkait dengan Wali ini
        $santri = Santri::where('wali_id', $wali->id)->first();

        if (!$santri) {
            return redirect()->back()->with('error', 'Data santri anak tidak ditemukan untuk akun wali ini. Pastikan NISN anak sudah terdaftar dan terhubung dengan akun wali Anda.');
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
                    'tanggal_pengajuan' => Carbon::now(),
                    'tanggal_mulai_izin' => $request->tanggal_mulai_izin,
                    'tanggal_selesai_izin' => $request->tanggal_selesai_izin,
                    'jenis_izin' => $request->jenis_izin,
                    'alasan_izin' => $request->alasan_izin,
                    'status_persetujuan' => 'Menunggu',
                    // Anda bisa menambahkan kolom 'wali_id' di tabel perizinan jika ingin melacak siapa wali yang mengajukan
                    // 'wali_id' => $wali->id,
                ]);
            });

            return redirect()->route('wali.perizinan.index')->with('success', 'Pengajuan izin berhasil dikirim! Menunggu persetujuan.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengajukan izin: ' . $e->getMessage())->withInput();
        }
    }


public function dashboard()
{
    $perizinanPending = Perizinan::where('status', 'Menunggu')->count(); // hanya jumlah untuk card

    return view('admin.dashboard', compact('perizinanPending'));
}
}
