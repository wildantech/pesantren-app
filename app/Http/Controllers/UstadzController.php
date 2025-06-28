<?php

namespace App\Http\Controllers;

use App\Models\Ustadz; // Import Model Ustadz
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // Untuk validasi unique kecuali id tertentu
use App\Models\JadwalPelajaran; // Import Model JadwalPelajaran
use Illuminate\Support\Carbon;

class UstadzController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua ustadz.
     */
    public function index()
    {
        $ustadz = Ustadz::latest()->paginate(10); // Menampilkan 10 ustadz per halaman

        return view('admin.ustadz.index', compact('ustadz'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk menambah ustadz baru.
     */
    public function create()
    {
        return view('admin.ustadz.create');
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan data ustadz baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|string|max:255|unique:ustadz,nip',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_hp' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:255|unique:ustadz,email',
            'spesialisasi' => 'nullable|string|max:255',
            'status_aktif' => 'required|in:Aktif,Non-aktif',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('foto_profil');

        if ($request->hasFile('foto_profil')) {
            $imageName = time().'.'.$request->foto_profil->extension();
            $request->foto_profil->move(public_path('images/ustadz'), $imageName);
            $data['foto_profil'] = 'images/ustadz/' . $imageName;
        }

        Ustadz::create($data);

        return redirect()->route('admin.ustadz.index')->with('success', 'Data ustadz berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     * Menampilkan detail ustadz tertentu.
     */
    public function show(Ustadz $ustadz)
    {
        return view('admin.ustadz.show', compact('ustadz'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit ustadz tertentu.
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
        // Hapus foto profil jika ada
        if ($ustadz->foto_profil && file_exists(public_path($ustadz->foto_profil))) {
            unlink(public_path($ustadz->foto_profil));
        }

        $ustadz->delete();

        return redirect()->route('admin.ustadz.index')->with('success', 'Data ustadz berhasil dihapus!');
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
public function dashboard()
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

    return view('dashboard.ustadz', compact('jadwalHariIni'));
}




}