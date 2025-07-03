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

    public function dashboard()
    {
        $user = auth()->user();

        // Mengambil profil Ustadz menggunakan relasi hasOne
        $ustadz = $user->ustadz;

        if (!$ustadz) {
            auth()->logout(); // Opsional: logoutkan user
            return redirect()->route('login')->with('error', 'Akun ustadz tidak valid atau belum terhubung.');
        }

        $hariIni = Carbon::now()->translatedFormat('l');

        $jadwalHariIni = $ustadz->jadwalPelajaran()
            ->with(['kelas', 'mataPelajaran'])
            ->where('hari', $hariIni)
            ->get();

        return view('dashboard.ustadz', compact('jadwalHariIni'));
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
}
