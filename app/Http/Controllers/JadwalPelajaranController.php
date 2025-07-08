<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelajaran; // Import Model JadwalPelajaran
use App\Models\MataPelajaran;   // Import Model MataPelajaran
use App\Models\Guru;            // Import Model Guru
use App\Models\Ustadz;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class JadwalPelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua jadwal pelajaran.
     */
    public function index()
    {
        $jadwalPelajaran = JadwalPelajaran::with(['mataPelajaran', 'ustadz'])->latest()->paginate(10);

        return view('admin.jadwal_pelajaran.index', compact('jadwalPelajaran'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah jadwal pelajaran baru.
     */
    public function create()
    {
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();
        $ustadz = Ustadz::orderBy('nama_lengkap')->get();
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        return view('admin.jadwal_pelajaran.create', compact('mataPelajaran', 'ustadz', 'kelas', 'hari'));
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data jadwal pelajaran baru ke database.
     */
  public function store(Request $request)
{
    $request->validate([
        'kelas_id' => 'required|exists:kelas,id',
        'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
        'ustadz_id' => 'required|exists:ustadz,id',
        'hari' => 'required|string',
        'jam_mulai' => 'required|date_format:H:i',
        'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        'ruang_kelas' => 'nullable|string|max:50',
    ]);

    // Normalisasi input jam_mulai jadi H:i:s
    $normalizedJamMulai = Carbon::createFromFormat('H:i', $request->jam_mulai)->format('H:i:s');

    // Cegah duplikat jam di hari dan kelas yang sama
    $duplikat = JadwalPelajaran::where('kelas_id', $request->kelas_id)
        ->where('hari', $request->hari)
        ->where('jam_mulai', $normalizedJamMulai)
        ->exists();

    if ($duplikat) {
        return back()->with('error', 'Sudah ada jadwal di jam tersebut untuk hari dan kelas ini.');
    }

    // Ambil jadwal eksisting dan tambahkan jadwal baru (sementara)
    $jadwalLama = JadwalPelajaran::where('kelas_id', $request->kelas_id)
        ->where('hari', $request->hari)
        ->get();

    $jadwalBaru = new JadwalPelajaran([
        'jam_mulai' => $normalizedJamMulai
    ]);

    $gabungan = $jadwalLama->push($jadwalBaru)
        ->sortBy(fn($j) => Carbon::parse($j->jam_mulai)->format('H:i:s'))
        ->values();

    $jamKe = $gabungan->search(fn($j) => $j->jam_mulai === $normalizedJamMulai) + 1;

    // Simpan ke database dengan jam_ke yang sudah dihitung
    JadwalPelajaran::create([
        'kelas_id' => $request->kelas_id,
        'mata_pelajaran_id' => $request->mata_pelajaran_id,
        'ustadz_id' => $request->ustadz_id,
        'hari' => $request->hari,
        'jam_mulai' => $normalizedJamMulai,
        'jam_selesai' => Carbon::createFromFormat('H:i', $request->jam_selesai)->format('H:i:s'),
        'ruang_kelas' => $request->ruang_kelas,
        'jam_ke' => $jamKe,
    ]);

    // Re-order ulang semua jam_ke agar selalu presisi
    $semua = JadwalPelajaran::where('kelas_id', $request->kelas_id)
        ->where('hari', $request->hari)
        ->orderBy('jam_mulai')
        ->get()
        ->values();

    foreach ($semua as $i => $jadwal) {
        $jadwal->update(['jam_ke' => $i + 1]);
    }

    return redirect()->route('admin.jadwal-pelajaran.index')
        ->with('success', 'Jadwal berhasil ditambahkan dan jam ke otomatis terurut.');
}


    /**
     * Display the specified resource.
     * Menampilkan detail jadwal pelajaran tertentu.
     */
    public function show(JadwalPelajaran $jadwalPelajaran)
    {
        $jadwalPelajaran->load(['mataPelajaran', 'ustadz']);
        return view('admin.jadwal_pelajaran.show', compact('jadwalPelajaran'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit jadwal pelajaran tertentu.
     */
    public function edit($id)
    {
        $jadwalPelajaran = JadwalPelajaran::findOrFail($id);
        $mataPelajaran = MataPelajaran::all();
        $ustadz = Ustadz::all();
        $kelas = Kelas::all();
        $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        return view('admin.jadwal_pelajaran.edit', compact('jadwalPelajaran', 'mataPelajaran', 'ustadz', 'kelas', 'hari'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data jadwal pelajaran di database.
     */
    public function update(Request $request, JadwalPelajaran $jadwalPelajaran)
    {
        $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'ustadz_id' => 'required|exists:ustadz,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruangan' => 'nullable|string|max:255',
            'tahun_ajaran' => 'nullable|string|max:255',
        ]);

        $jadwalPelajaran->update($request->all());

        return redirect()->route('admin.jadwal-pelajaran.index')->with('success', 'Data jadwal pelajaran berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus jadwal pelajaran dari database.
     */
    public function destroy(JadwalPelajaran $jadwalPelajaran)
    {
        $jadwalPelajaran->delete();

        return redirect()->route('admin.jadwal-pelajaran.index')->with('success', 'Data jadwal pelajaran berhasil dihapus!');
    }

    /**
     * Menampilkan halaman jadwal pelajaran untuk Ustadz.
     * @return \Illuminate\View\View
     */
   public function ustadzIndex()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login')->with('error', 'Anda harus login untuk melihat jadwal.');
        }

        $ustadz = Ustadz::where('user_id', $user->id)->first();

        if (!$ustadz) {
            return redirect()->back()->with('error', 'Profil Ustadz tidak ditemukan untuk akun ini. Silakan hubungi administrator.');
        }

        // --- DEBUG: Cek hasil query jadwal ---
        $jadwal = JadwalPelajaran::where('ustadz_id', $ustadz->id)
                                ->with('kelas', 'mataPelajaran')
                                ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
                                ->orderBy('jam_mulai', 'asc')
                                ->get()
                                ->groupBy('hari');

        // dd('Hasil query jadwal:', $jadwal->toArray()); // BARIS INI TELAH DIKOMENTARI

        return view('ustadz.jadwal.index', compact('jadwal', 'ustadz'));
    }

    /**
     * Menampilkan halaman jadwal pelajaran pribadi untuk Santri.
     * @return \Illuminate\View\View
     */
  public function santriIndex()
{
    $santri = auth()->user()->santri;

    if (!$santri) {
        return redirect()->back()->with('error', 'Santri tidak ditemukan.');
    }

    $hariIni = strtolower(\Carbon\Carbon::now()->locale('id')->isoFormat('dddd'));

    $jadwalHariIni = JadwalPelajaran::with('mataPelajaran', 'kelas')
        ->where('kelas_id', $santri->kelas_id)
        ->where('hari', $hariIni)
        ->orderBy('jam_mulai')
        ->get();

    return view('santri.dashboard', compact('santri', 'jadwalHariIni'));
}
}