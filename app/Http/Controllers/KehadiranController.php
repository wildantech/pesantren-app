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
use App\Models\JadwalPelajaran;
use App\Models\Wali; // Pastikan model Wali sudah ada
use Illuminate\Support\Facades\Auth;

class KehadiranController extends Controller
{



    public function adminOverallRecap()
{
    $mataPelajaranList = MataPelajaran::all()->keyBy('id');

    $rekapPerMapel = Kehadiran::select('kehadiran.mata_pelajaran_id')
        ->selectRaw('COUNT(DISTINCT kehadiran.santri_id) as jumlah_santri_terlibat')
        ->selectRaw('SUM(CASE WHEN kehadiran.status_kehadiran = "H" THEN 1 ELSE 0 END) as total_hadir')
        ->selectRaw('SUM(CASE WHEN kehadiran.status_kehadiran = "I" THEN 1 ELSE 0 END) as total_izin')
        ->selectRaw('SUM(CASE WHEN kehadiran.status_kehadiran = "S" THEN 1 ELSE 0 END) as total_sakit')
        ->selectRaw('SUM(CASE WHEN kehadiran.status_kehadiran = "A" THEN 1 ELSE 0 END) as total_alpha')
        ->selectRaw('SUM(CASE WHEN kehadiran.status_kehadiran = "T" THEN 1 ELSE 0 END) as total_telat')
        ->groupBy('kehadiran.mata_pelajaran_id')
        ->orderBy('kehadiran.mata_pelajaran_id', 'asc')
        ->get()
        ->map(function ($item) use ($mataPelajaranList) {
            $item->nama_mapel = $item->mata_pelajaran_id 
                ? ($mataPelajaranList[$item->mata_pelajaran_id]->nama_mapel ?? '-') 
                : 'Tidak Diketahui';

            // Opsional: total semua entri untuk persentase
            $total = $item->total_hadir + $item->total_izin + $item->total_sakit + $item->total_alpha + $item->total_telat;

            $item->persentase_hadir = $total ? round(($item->total_hadir / $total) * 100, 2) : 0;

            return $item;
        });

    return view('admin.kehadiran_santri.index', compact('rekapPerMapel'));
}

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

    public function formIsiPresensi($jadwalId)
    {
        $jadwal = JadwalPelajaran::with(['kelas.santris', 'mataPelajaran'])->findOrFail($jadwalId);


        $santris = $jadwal->kelas->santris;
        return view('ustadz.kehadiran.form', compact('jadwal', 'santris'));
    }

    public function simpanPresensi(Request $request, $jadwalId)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'presensi' => 'required|array',
        ]);

        foreach ($request->presensi as $santriId => $status) {
            Kehadiran::updateOrCreate(
                [
                    'santri_id' => $santriId,
                    'jadwal_pelajaran_id' => $jadwalId,
                    'tanggal' => $request->tanggal
                ],
                [
                    'status_kehadiran' => $status,
                    'mata_pelajaran_id' => JadwalPelajaran::find($jadwalId)->mapel_id,
                    'kelas_id' => JadwalPelajaran::find($jadwalId)->kelas_id
                ]
            );
        }

        return redirect()->route('ustadz.kehadiran.index')->with('success', 'Presensi berhasil disimpan.');
    }

    public function create()
    {
        $santri = Santri::orderBy('nama_lengkap')->get();
        $status_kehadiran = ['Hadir', 'Izin', 'Sakit', 'Alpha', 'Telat'];
        return view('admin.kehadiran_santri.create', compact('santri', 'status_kehadiran'));
    }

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

    public function show(Kehadiran $kehadiran)
    {
        $kehadiran->load('santri.user');
        return view('admin.kehadiran_santri.show', compact('kehadiran'));
    }

    public function edit(Kehadiran $kehadiran)
    {
        $santri = Santri::orderBy('nama_lengkap')->get();
        $status_kehadiran_options = ['Hadir', 'Izin', 'Sakit', 'Alpha'];
        return view('admin.kehadiran_santri.edit', compact('kehadiran', 'santri', 'status_kehadiran_options'));
    }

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

    public function destroy(Kehadiran $kehadiran)
    {
        $kehadiran->delete();
        return redirect()->route('admin.kehadiran.index')->with('success', 'Data kehadiran santri berhasil dihapus!');
    }

    public function formPresensi(Request $request)
    {
        $related = auth()->user()->relatedEntity;

        if (!$related instanceof \App\Models\Ustadz) {
            abort(403, 'Akun Anda bukan ustadz.');
        }

        $ustadzId = $related->id;

        $jadwalList = JadwalPelajaran::with(['mataPelajaran', 'kelas'])
            ->where('ustadz_id', $ustadzId)
            ->get();

        $jadwalTerpilih = null;
        $santris = [];

        if ($request->has('jadwal_id')) {
            $jadwalTerpilih = JadwalPelajaran::with('kelas.santris', 'mataPelajaran')->find($request->jadwal_id);
            $santris = $jadwalTerpilih?->kelas?->santris ?? [];
        }

      return view('ustadz.kehadiran.form', [
    'jadwal' => $jadwalTerpilih,
    'santris' => $santris,
]);
    }


    public function storePresensiUstadz(Request $request)
    {
        $request->validate([
            'presensi' => 'required|array',
            'presensi.*' => ['required', Rule::in(['H', 'I', 'S', 'A', 'T'])],
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'tanggal' => 'required|date',
        ]);

        foreach ($request->presensi as $santri_id => $status) {
            dd($request->mata_pelajaran_id);
            Kehadiran::updateOrCreate(
                [
                    'santri_id' => $santri_id,
                    'tanggal' => $request->tanggal,
                    'mata_pelajaran_id' => $request->mata_pelajaran_id,
                ],
                [
                    'status_kehadiran' => $status,
                    'jadwal_pelajaran_id' => $request->jadwal_id,
                    'keterangan' => null,
                ]
            );
        }

        return redirect()->route('ustadz.kehadiran.index')->with('success', 'Presensi berhasil disimpan.');
    }


    public function ustadzIndex()
{
    $user = auth()->user();
    $ustadz = $user->ustadz;

    if (!$ustadz) {
        return redirect()->route('dashboard')->with('error', 'Akun ini tidak terkait dengan data ustadz.');
    }

    $hariIni = Carbon::now()->translatedFormat('l');

    $jadwalHariIni = $ustadz->jadwalPelajaran()
        ->with(['kelas', 'mataPelajaran'])
        ->where('hari', $hariIni)
        ->get();

    return view('ustadz.kehadiran.index', compact('jadwalHariIni'));
}

    

    public function formPilihJadwal()
    {
        $related = auth()->user()->relatedEntity;

        if (!$related instanceof \App\Models\Ustadz) {
            abort(403, 'Akun Anda bukan ustadz atau belum dikaitkan dengan data ustadz.');
        }

        $ustadzId = $related->id;

        $jadwals = JadwalPelajaran::where('ustadz_id', $ustadzId)->with('kelas', 'mapel')->get();

        return view('ustadz.kehadiran.pilih_jadwal', compact('jadwals'));
    }



    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user->hasRole('Admin')) {
            return $this->adminOverallRecap();
        }

        if ($user->hasRole('Ustadz')) {
            return $this->indexUstadz($request);
        }

        if ($user->hasRole('Wali Santri')) {
            return $this->indexWali();
        }

        if ($user->hasRole('Santri')) {
            return $this->indexSantri();
        }

        abort(403, 'Anda tidak memiliki akses ke halaman kehadiran.');
    }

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

        return view('ustadz.kehadiran.index', compact('santriUntukAbsen', 'tanggal'));
    }

    private function indexWali()
    {
        $user = auth()->user();
        $santriList = $user->santriWali;

        if (!$santriList || $santriList->isEmpty()) {
            abort(403, 'Data santri tidak ditemukan.');
        }

        $kehadiran = Kehadiran::whereIn('santri_id', $santriList->pluck('id'))
            ->latest('tanggal')
            ->get();

        return view('wali.kehadiran.index', compact('kehadiran'));
    }

    private function indexSantri()
    {
        $santriId = auth()->user()->relatedEntity->id;

        $kehadiranPribadi = Kehadiran::with('mataPelajaran')
            ->where('santri_id', $santriId)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('santri.kehadiran', compact('kehadiranPribadi'));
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

        // Ambil riwayat kehadiran pribadi santri ini
        // Mengubah nama variabel menjadi $kehadiran agar sesuai dengan yang mungkin diharapkan oleh view
        $kehadiran = Kehadiran::where('santri_id', $santri->id)
                                ->with('mataPelajaran') // Muat relasi ke MataPelajaran
                                ->orderBy('tanggal', 'desc')
                                ->get();

        // Mengirimkan variabel $kehadiran (bukan $kehadiranPribadi) ke view
        return view('wali.kehadiran.index', compact('kehadiran', 'santri')); // Kirim juga objek santri ke view
    }

}
