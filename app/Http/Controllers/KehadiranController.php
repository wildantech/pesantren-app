<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Santri;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\JadwalPelajaran; // Pastikan model JadwalPelajaran diimpor
use App\Models\Wali; // Pastikan model Wali sudah ada
use Illuminate\Support\Facades\Auth;
use App\Models\Ustadz; // Pastikan model Ustadz diimpor jika digunakan untuk relatedEntity

class KehadiranController extends Controller
{
    /**
     * Menampilkan rekapitulasi kehadiran keseluruhan untuk admin per mata pelajaran.
     *
     * @return \Illuminate\View\View
     */
     public function adminOverallRecap(Request $request)
    {
        // 🧠 Ambil semua data mata pelajaran, key-kan sebagai string ID
        $mataPelajaranList = MataPelajaran::all()->keyBy(fn($mapel) => (string) $mapel->id);

        // 📅 Ambil tanggal filter dari request, default hari ini
        $tanggalFilter = $request->input('tanggal', Carbon::today()->toDateString());

        // 📊 Query rekap kehadiran per mata pelajaran
        $rekapPerMapelRaw = Kehadiran::select('mata_pelajaran_id')
            ->selectRaw('COUNT(DISTINCT santri_id) as jumlah_santri_terlibat')
            ->selectRaw('SUM(CASE WHEN status_kehadiran = "H" THEN 1 ELSE 0 END) as total_hadir')
            ->selectRaw('SUM(CASE WHEN status_kehadiran = "I" THEN 1 ELSE 0 END) as total_izin')
            ->selectRaw('SUM(CASE WHEN status_kehadiran = "S" THEN 1 ELSE 0 END) as total_sakit')
            ->selectRaw('SUM(CASE WHEN status_kehadiran = "A" THEN 1 ELSE 0 END) as total_alpha')
            ->selectRaw('SUM(CASE WHEN status_kehadiran = "T" THEN 1 ELSE 0 END) as total_telat')
            // FIX: Tambahkan filter tanggal di sini
            ->whereDate('tanggal', $tanggalFilter)
            ->groupBy('mata_pelajaran_id')
            ->orderBy('mata_pelajaran_id', 'asc')
            ->get();

        // 🎯 Mapping nama mapel dan persentase hadir
        $rekapPerMapel = $rekapPerMapelRaw->map(function ($item) use ($mataPelajaranList) {
            $idStr = (string) $item->mata_pelajaran_id;
            $item->nama_mapel = $mataPelajaranList->has($idStr)
                ? $mataPelajaranList[$idStr]->nama_mapel
                : 'Tidak Diketahui';

            $total = $item->total_hadir + $item->total_izin + $item->total_sakit + $item->total_alpha + $item->total_telat;
            $item->persentase_hadir = $total > 0 ? round(($item->total_hadir / $total) * 100, 2) : 0;

            return $item;
        });

        // Kirim tanggal filter ke view agar bisa ditampilkan di form
        return view('admin.kehadiran_santri.index', compact('rekapPerMapel', 'tanggalFilter'));
    }

    /**
     * Menampilkan rekapitulasi kehadiran harian untuk admin.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function adminRecap(Request $request)
    {
        $search = $request->input('search');
        $tanggalFilter = $request->input('tanggal', Carbon::today()->toDateString());

        $query = Kehadiran::with(['santri.user', 'santri.kelas', 'mataPelajaran'])
            ->whereDate('tanggal', $tanggalFilter);

        if ($search) {
            $query->whereHas('santri.user', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        $kehadiranRecords = $query->orderBy('tanggal', 'desc')
            ->orderBy('santri_id', 'asc')
            ->paginate(20)
            ->appends($request->query());

        return view('admin.kehadiran.rekap', compact('kehadiranRecords', 'search', 'tanggalFilter'));
    }

    /**
     * Menampilkan form untuk mengisi presensi berdasarkan jadwal.
     *
     * @param int $jadwalId
     * @return \Illuminate\View\View
     */
    public function formIsiPresensi($jadwalId)
    {
        $jadwal = JadwalPelajaran::with(['kelas.santris', 'mataPelajaran'])->findOrFail($jadwalId);

        $santris = $jadwal->kelas->santris;
        return view('ustadz.kehadiran.form', compact('jadwal', 'santris'));
    }

    /**
     * Menyimpan presensi yang diisi oleh ustadz (dari formIsiPresensi).
     *
     * @param \Illuminate\Http\Request $request
     * @param int $jadwalId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function simpanPresensi(Request $request, $jadwalId)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'presensi' => 'required|array',
            'presensi.*' => 'required|string|in:H,I,S,A,T', // Memperbaiki validasi status_kehadiran
        ]);

        // Ambil jadwal pelajaran sekali saja untuk efisiensi
        $jadwalPelajaran = JadwalPelajaran::find($jadwalId);

        if (!$jadwalPelajaran) {
            return redirect()->back()->with('error', 'Jadwal pelajaran tidak ditemukan.');
        }

        foreach ($request->presensi as $santriId => $status) {
            Kehadiran::updateOrCreate(
                [
                    'santri_id' => $santriId,
                    'jadwal_pelajaran_id' => $jadwalId,
                    'tanggal' => $request->tanggal
                ],
                [
                    'status_kehadiran' => $status,
                    // FIX: Menggunakan 'mata_pelajaran_id' sesuai nama kolom di model JadwalPelajaran
                    'mata_pelajaran_id' => $jadwalPelajaran->mata_pelajaran_id,
                    'kelas_id' => $jadwalPelajaran->kelas_id,
                    'keterangan' => null, // Pastikan kolom ini ada di tabel kehadiran
                ]
            );
        }

        return redirect()->route('ustadz.kehadiran.index')->with('success', 'Presensi berhasil disimpan.');
    }

    /**
     * Menampilkan form untuk menambah data kehadiran secara manual (oleh admin).
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $santri = Santri::orderBy('nama_lengkap')->get();
        $status_kehadiran = ['Hadir', 'Izin', 'Sakit', 'Alpha', 'Telat'];
        return view('admin.kehadiran_santri.create', compact('santri', 'status_kehadiran'));
    }

    /**
     * Menyimpan data kehadiran yang ditambahkan secara manual (oleh admin).
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'tanggal' => 'required|date',
            'status_kehadiran' => ['required', Rule::in(['Hadir', 'Izin', 'Sakit', 'Alpha'])],
            'keterangan' => 'nullable|string|max:255',
        ]);

        Kehadiran::create($request->all());

        return redirect()->route('admin.kehadiran.index')->with('success', 'Data kehadiran santri berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail data kehadiran.
     *
     * @param \App\Models\Kehadiran $kehadiran
     * @return \Illuminate\View\View
     */
    public function show(Kehadiran $kehadiran)
    {
        $kehadiran->load('santri.user');
        return view('admin.kehadiran_santri.show', compact('kehadiran'));
    }

    /**
     * Menampilkan form untuk mengedit data kehadiran.
     *
     * @param \App\Models\Kehadiran $kehadiran
     * @return \Illuminate\View\View
     */
    public function edit(Kehadiran $kehadiran)
    {
        $santri = Santri::orderBy('nama_lengkap')->get();
        $status_kehadiran_options = ['Hadir', 'Izin', 'Sakit', 'Alpha'];
        return view('admin.kehadiran_santri.edit', compact('kehadiran', 'santri', 'status_kehadiran_options'));
    }

    /**
     * Memperbarui data kehadiran.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Kehadiran $kehadiran
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Kehadiran $kehadiran)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'tanggal' => 'required|date',
            'status_kehadiran' => ['required', Rule::in(['Hadir', 'Izin', 'Sakit', 'Alpha'])],
            'keterangan' => 'nullable|string|max:255',
        ]);

        $kehadiran->update($request->all());

        return redirect()->route('admin.kehadiran.index')->with('success', 'Data kehadiran santri berhasil diperbarui!');
    }

    /**
     * Menghapus data kehadiran.
     *
     * @param \App\Models\Kehadiran $kehadiran
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Kehadiran $kehadiran)
    {
        $kehadiran->delete();
        return redirect()->route('admin.kehadiran.index')->with('success', 'Data kehadiran santri berhasil dihapus!');
    }

    /**
     * Menampilkan form presensi untuk ustadz, termasuk daftar jadwal dan santri.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function formPresensi(Request $request)
    {
        $user = auth()->user();
        // Asumsi user memiliki relasi hasOne ke Ustadz
        $ustadz = $user->ustadz; // Menggunakan relasi langsung jika ada, atau cari manual

        // Jika tidak ada relasi ustadz, coba cari berdasarkan user_id di tabel ustadz
        if (!$ustadz) {
            $ustadz = Ustadz::where('user_id', $user->id)->first();
        }

        if (!$ustadz) {
            abort(403, 'Akun Anda bukan ustadz atau belum dikaitkan dengan data ustadz.');
        }

        $jadwalList = JadwalPelajaran::with(['mataPelajaran', 'kelas'])
            ->where('ustadz_id', $ustadz->id)
            ->get();

        $jadwalTerpilih = null;
        $santris = collect(); // Gunakan collect() untuk inisialisasi koleksi kosong

        if ($request->has('jadwal_id')) {
            $jadwalTerpilih = JadwalPelajaran::with('kelas.santri', 'mataPelajaran')->find($request->jadwal_id);
            // FIX: Pastikan relasi santri di model Kelas adalah 'santri' (singular) atau 'santris' (plural)
            // Sesuaikan dengan nama relasi yang benar di model Kelas Anda
            $santris = $jadwalTerpilih?->kelas?->santri ?? collect(); // Menggunakan 'santri' sebagai contoh
        }

        return view('ustadz.kehadiran.form', [
            'jadwalList' => $jadwalList, // Kirim daftar jadwal ke view
            'jadwalTerpilih' => $jadwalTerpilih,
            'santris' => $santris,
            'mataPelajaranId' => $jadwalTerpilih?->mata_pelajaran_id,
        ]);
    }

    /**
     * Menyimpan presensi yang diisi oleh ustadz (dari formPresensi).
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storePresensiUstadz(Request $request)
    {
        $request->validate([
            'presensi' => 'required|array',
            'presensi.*' => ['required', Rule::in(['H', 'I', 'S', 'A', 'T'])],
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'tanggal' => 'required|date',
            'jadwal_id' => 'required|exists:jadwal_pelajaran,id', // FIX: Tambahkan validasi ini
        ]);

        foreach ($request->presensi as $santri_id => $status) {
            Kehadiran::updateOrCreate(
                [
                    'santri_id' => $santri_id,
                    'tanggal' => $request->tanggal,
                    'mata_pelajaran_id' => $request->mata_pelajaran_id,
                    // FIX: Pastikan jadwal_pelajaran_id juga disimpan
                    'jadwal_pelajaran_id' => $request->jadwal_id,
                ],
                [
                    'status_kehadiran' => $status,
                    'keterangan' => null,
                ]
            );
        }

        return redirect()->route('ustadz.kehadiran.index')->with('success', 'Presensi berhasil disimpan.');
    }

    /**
     * Menampilkan indeks kehadiran untuk ustadz, termasuk jadwal hari ini.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function ustadzIndex()
    {
        $user = auth()->user();
        $ustadz = $user->ustadz; // Menggunakan relasi langsung jika ada, atau cari manual

        // Jika tidak ada relasi ustadz, coba cari berdasarkan user_id di tabel ustadz
        if (!$ustadz) {
            $ustadz = Ustadz::where('user_id', $user->id)->first();
        }

        if (!$ustadz) {
            return redirect()->route('dashboard')->with('error', 'Akun ini tidak terkait dengan data ustadz.');
        }

        $hariIni = Carbon::now()->translatedFormat('l'); // Menggunakan format lokal untuk nama hari

        $jadwalHariIni = $ustadz->jadwalPelajaran()
            ->with(['kelas', 'mataPelajaran'])
            ->where('hari', $hariIni)
            ->get();

        return view('ustadz.kehadiran.index', compact('jadwalHariIni'));
    }

    /**
     * Menampilkan form untuk memilih jadwal bagi ustadz.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function formPilihJadwal()
    {
        $user = auth()->user();
        $related = $user->relatedEntity; // Menggunakan relatedEntity yang sudah ada

        // Jika relatedEntity bukan instance Ustadz, coba cari manual
        if (!$related instanceof Ustadz) {
            $related = Ustadz::where('user_id', $user->id)->first();
        }

        if (!$related instanceof Ustadz) {
            abort(403, 'Akun Anda bukan ustadz atau belum dikaitkan dengan data ustadz.');
        }

        $ustadzId = $related->id;

        // FIX: Menggunakan 'mataPelajaran' sebagai nama relasi di model JadwalPelajaran
        $jadwals = JadwalPelajaran::where('ustadz_id', $ustadzId)->with('kelas', 'mataPelajaran')->get();

        return view('ustadz.kehadiran.pilih_jadwal', compact('jadwals'));
    }

    /**
     * Mengarahkan pengguna ke halaman kehadiran yang sesuai berdasarkan peran.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index(Request $request)
    {
        $user = auth()->user();

         if ($user->hasRole('Admin')) {
            return $this->adminOverallRecap($request); // FIX: Teruskan $request ke adminOverallRecap
        }

        if ($user->hasRole('Ustadz')) {
            return $this->ustadzIndex(); // Menggunakan ustadzIndex yang sudah ada
        }

        if ($user->hasRole('Wali Santri')) {
            return $this->waliIndex(); // Menggunakan waliIndex yang sudah ada
        }

        if ($user->hasRole('Santri')) {
            return $this->indexSantri(); // Menggunakan indexSantri yang sudah ada
        }

        abort(403, 'Anda tidak memiliki akses ke halaman kehadiran.');
    }

    /**
     * Menampilkan indeks kehadiran untuk ustadz.
     * (Ini adalah method internal yang dipanggil oleh index() jika peran adalah Ustadz)
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    private function indexUstadz(Request $request)
    {
        $tanggal = $request->input('tanggal', Carbon::today()->toDateString());

        $santriUntukAbsen = Santri::orderBy('nama_lengkap')
            ->with([
                'kehadiran' => function ($query) use ($tanggal) {
                    $query->where('tanggal', $tanggal);
                }
            ])->get();

        $santriUntukAbsen = $santriUntukAbsen->map(function ($santri) {
            $santri->kehadiran_terkini = $santri->kehadiran->first();
            return $santri;
        });

        // Catatan: View ini mungkin perlu disesuaikan jika ingin menampilkan jadwal juga
        return view('ustadz.kehadiran.index', compact('santriUntukAbsen', 'tanggal'));
    }

    /**
     * Menampilkan indeks kehadiran untuk wali santri.
     * (Ini adalah method internal yang dipanggil oleh index() jika peran adalah Wali Santri)
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    private function indexWali()
    {
        $user = auth()->user();
        $wali = Wali::where('user_id', $user->id)->first();

        if (!$wali) {
            return redirect()->back()->with('error', 'Profil Wali tidak ditemukan untuk akun ini. Silakan hubungi administrator.');
        }

        $santri = Santri::where('wali_id', $wali->id)->first();

        if (!$santri) {
            return redirect()->back()->with('error', 'Data santri anak tidak ditemukan untuk akun wali ini. Pastikan NISN anak sudah terdaftar dan terhubung dengan akun wali Anda.');
        }

        $kehadiran = Kehadiran::where('santri_id', $santri->id)
            ->with('mataPelajaran') // Muat relasi ke MataPelajaran
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('wali.kehadiran.index', compact('kehadiran', 'santri'));
    }

    /**
     * Menampilkan indeks kehadiran untuk santri.
     * (Ini adalah method internal yang dipanggil oleh index() jika peran adalah Santri)
     *
     * @return \Illuminate\View\View
     */
    private function indexSantri()
    {
        $user = auth()->user();
        $santri = $user->santri; // Asumsi user memiliki relasi hasOne ke Santri

        if (!$santri) {
            // Jika relasi santri tidak ditemukan, coba cari manual
            $santri = Santri::where('user_id', $user->id)->first();
            if (!$santri) {
                // Jika masih tidak ditemukan, mungkin perlu penanganan error lebih lanjut
                abort(403, 'Data santri tidak ditemukan untuk akun Anda.');
            }
        }

        $kehadiranPribadi = Kehadiran::with('mataPelajaran')
            ->where('santri_id', $santri->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('santri.kehadiran', compact('kehadiranPribadi'));
    }

    /**
     * Menampilkan indeks kehadiran untuk wali santri (method publik).
     * Ini duplikasi dari indexWali, namun mungkin dipanggil langsung oleh route.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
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

        // Ambil riwayat kehadiran pribadi santri ini
        $kehadiran = Kehadiran::where('santri_id', $santri->id)
            ->with('mataPelajaran') // Muat relasi ke MataPelajaran
            ->orderBy('tanggal', 'desc')
            ->get();

        // Mengirimkan variabel $kehadiran (bukan $kehadiranPribadi) ke view
        return view('wali.kehadiran.index', compact('kehadiran', 'santri')); // Kirim juga objek santri ke view
    }
}
