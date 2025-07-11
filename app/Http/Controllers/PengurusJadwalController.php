<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Santri;
use App\Models\Kepengurusan;
use App\Models\JadwalPengurus;
use App\Models\Ustadz;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class PengurusJadwalController extends Controller
{
    /**
     * Menampilkan daftar jadwal yang dibuat oleh pengurus yang sedang login.
     * Halaman ini ditujukan untuk pengurus melihat dan mengelola jadwalnya sendiri.
     */
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Anda harus login untuk mengakses halaman ini.');
        }

        $santri = $user->santri;
        if (!$santri) {
            return redirect()->route('dashboard')->with('error', 'Data santri tidak ditemukan untuk akun ini.');
        }

        $pengurusAktif = Kepengurusan::where('santri_id', $santri->id)
                                     ->where('is_active', true)
                                     ->first();

        if (!$pengurusAktif) {
            // Mengarahkan ke dashboard santri jika tidak memiliki peran pengurus aktif
            return redirect()->route('santri.dashboard')->with('info', 'Anda tidak memiliki peran pengurus aktif untuk melihat halaman ini.');
        }

        $mySchedules = JadwalPengurus::where('kepengurusan_id', $pengurusAktif->id)
                                     ->with(['kepengurusan.santri', 'santriAnggota', 'ustadzAnggota'])
                                     ->latest('tanggal')
                                     ->orderBy('waktu', 'desc')
                                     ->paginate(10);

        return view('santri.pengurus.jadwal.index', compact('pengurusAktif', 'mySchedules'));
    }

    /**
     * Menampilkan form untuk membuat jadwal oleh pengurus.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $santriPengurus = $user->santri;

        if (!$santriPengurus) {
            return redirect()->route('santri.dashboard')->with('error', 'Data santri tidak ditemukan.');
        }

        $pengurusAktif = Kepengurusan::where('santri_id', $santriPengurus->id)
                                     ->where('is_active', true)
                                     ->first();

        if (!$pengurusAktif) {
            // Mengarahkan ke dashboard santri jika tidak memiliki peran pengurus aktif
            return redirect()->route('santri.dashboard')->with('info', 'Anda tidak memiliki jabatan kepengurusan aktif untuk membuat jadwal.');
        }

        $availableJadwalTypes = [];
        $membersToSelect = collect();

        $genderFilter = null;
        if ($pengurusAktif->divisi === 'putra') {
            $genderFilter = 'Laki-laki';
        } elseif ($pengurusAktif->divisi === 'putri') {
            $genderFilter = 'Perempuan';
        }

        $daysOfWeek = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $waktuSholatOptions = ['Subuh', 'Dzuhur', 'Ashar', 'Maghrib', 'Isya'];
        $waktuDapurOptions = ['Siang', 'Malam'];
        $waktuKebersihanOptions = ['Pagi', 'Sore'];


        switch ($pengurusAktif->jabatan) {
            case 'takmir':
                $availableJadwalTypes = ['Imam Sholat', 'Imam Mujahadah Maghrib', 'Imam Mujahadah Malam', 'Adzan'];
                $ustadzMembers = Ustadz::all();
                $santriMembers = Santri::all();
                $membersToSelect = $ustadzMembers->map(function($member) {
                    return ['id' => 'ustadz_' . $member->id, 'nama_lengkap' => $member->nama_lengkap . ' (Ustadz)'];
                })->merge($santriMembers->map(function($member) {
                    return ['id' => 'santri_' . $member->id, 'nama_lengkap' => $member->nama_lengkap . ' (Santri)'];
                }));
                break;
            case 'kebersihan':
                $availableJadwalTypes = ['Jadwal Piket Kebersihan Pondok', 'Jadwal Piket Kebersihan MA'];
                $querySantri = Santri::query();
                if ($genderFilter) {
                    $querySantri->where('jenis_kelamin', $genderFilter);
                }
                $membersToSelect = $querySantri->get();
                break;
            case 'dapur':
                $availableJadwalTypes = ['Jadwal Piket Dapur', 'Menu Makanan'];
                $querySantri = Santri::query();
                if ($genderFilter) {
                    $querySantri->where('jenis_kelamin', $genderFilter);
                }
                $membersToSelect = $querySantri->get();
                break;
            case 'keamanan':
                $availableJadwalTypes = ['Jadwal Jaga Malam'];
                $querySantri = Santri::query();
                if ($genderFilter) {
                    $querySantri->where('jenis_kelamin', $genderFilter);
                }
                $membersToSelect = $querySantri->get();
                break;
            case 'bendahara':
                $availableJadwalTypes = ['Jadwal Penarikan Kas', 'Laporan Keuangan'];
                $querySantri = Santri::query();
                if ($genderFilter) {
                    $querySantri->where('jenis_kelamin', $genderFilter);
                }
                $membersToSelect = $querySantri->get();
                break;
            case 'sekretaris':
                $availableJadwalTypes = ['Jadwal Rapat', 'Pengumpulan Laporan'];
                $querySantri = Santri::query();
                if ($genderFilter) {
                    $querySantri->where('jenis_kelamin', $genderFilter);
                }
                $membersToSelect = $querySantri->get();
                break;
            default:
                // Mengarahkan ke rute index jadwal pengurus
                return redirect()->route('santri.pengurus.jadwal.index')->with('error', 'Jabatan Anda tidak memiliki hak untuk membuat jadwal.');
        }

        return view('santri.pengurus.jadwal.create', compact('pengurusAktif', 'availableJadwalTypes', 'membersToSelect', 'daysOfWeek', 'waktuSholatOptions', 'waktuDapurOptions', 'waktuKebersihanOptions'));
    }

    /**
     * Menyimpan jadwal yang dibuat oleh pengurus.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $santriPengurus = $user->santri;

        if (!$santriPengurus) {
            return redirect()->route('santri.dashboard')->with('error', 'Data santri tidak ditemukan.');
        }

        $pengurusAktif = Kepengurusan::where('santri_id', $santriPengurus->id)
                                     ->where('is_active', true)
                                     ->first();

        if (!$pengurusAktif) {
            // Mengarahkan ke dashboard santri jika tidak memiliki peran pengurus aktif
            return redirect()->route('santri.dashboard')->with('error', 'Anda tidak memiliki jabatan kepengurusan aktif.');
        }

        $validJadwalTypes = [];
        $memberModelClass = null;

        $genderFilter = null;
        if ($pengurusAktif->divisi === 'putra') {
            $genderFilter = 'Laki-laki';
        } elseif ($pengurusAktif->divisi === 'putri') {
            $genderFilter = 'Perempuan';
        }

        $waktuSholatMap = [
            'Subuh' => '04:30:00',
            'Dzuhur' => '12:00:00',
            'Ashar' => '15:30:00',
            'Maghrib' => '18:00:00',
            'Isya' => '19:30:00',
        ];

        $waktuDapurMap = [
            'Siang' => '13:00:00',
            'Malam' => '20:00:00',
        ];

        $waktuKebersihanMap = [
            'Pagi' => '07:00:00',
            'Sore' => '16:00:00',
        ];

        switch ($pengurusAktif->jabatan) {
            case 'takmir':
                $validJadwalTypes = ['Imam Sholat', 'Imam Mujahadah Maghrib', 'Imam Mujahadah Malam', 'Adzan'];
                break;
            case 'kebersihan':
                $validJadwalTypes = ['Jadwal Piket Kebersihan Pondok', 'Jadwal Piket Kebersihan MA'];
                $memberModelClass = Santri::class;
                break;
            case 'dapur':
                $validJadwalTypes = ['Jadwal Piket Dapur', 'Menu Makanan'];
                $memberModelClass = Santri::class;
                break;
            case 'keamanan':
                $validJadwalTypes = ['Jadwal Jaga Malam'];
                $memberModelClass = Santri::class;
                break;
            case 'bendahara':
                $validJadwalTypes = ['Jadwal Penarikan Kas', 'Laporan Keuangan'];
                $memberModelClass = Santri::class;
                break;
            case 'sekretaris':
                $validJadwalTypes = ['Jadwal Rapat', 'Pengumpulan Laporan'];
                $memberModelClass = Santri::class;
                break;
            default:
                // Mengarahkan ke rute index jadwal pengurus
                return redirect()->route('santri.pengurus.jadwal.index')->with('error', 'Jabatan Anda tidak memiliki hak untuk membuat jadwal.');
        }

        $validationRules = [
            'hari' => ['required', Rule::in(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'])],
            'jenis_jadwal' => ['required', Rule::in($validJadwalTypes)],
            'deskripsi' => 'nullable|string|max:1000',
            'lokasi' => 'nullable|string|max:255',
            'assigned_members' => 'nullable|array',
        ];

        if ($request->jenis_jadwal === 'Adzan') {
            $validationRules['waktu_opsi'] = ['required', Rule::in(array_keys($waktuSholatMap))];
        } elseif (in_array($request->jenis_jadwal, ['Jadwal Piket Dapur', 'Menu Makanan']) && $pengurusAktif->jabatan === 'dapur') {
            $validationRules['waktu_opsi'] = ['required', Rule::in(array_keys($waktuDapurMap))];
        } elseif (in_array($request->jenis_jadwal, ['Jadwal Piket Kebersihan Pondok', 'Jadwal Piket Kebersihan MA']) && $pengurusAktif->jabatan === 'kebersihan') {
            $validationRules['waktu_opsi'] = ['required', Rule::in(array_keys($waktuKebersihanMap))];
        }

        if ($pengurusAktif->jabatan !== 'takmir') {
            if ($memberModelClass === Santri::class && $genderFilter) {
                $validationRules['assigned_members.*'] = [
                    'exists:santri,id',
                    Rule::exists('santri', 'id')->where(function ($query) use ($genderFilter) {
                        $query->where('jenis_kelamin', $genderFilter);
                    }),
                ];
            } else {
                $validationRules['assigned_members.*'] = 'exists:' . (new $memberModelClass)->getTable() . ',id';
            }
        } else {
            $validationRules['assigned_members.*'] = ['required', 'string', function ($attribute, $value, $fail) {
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

        $request->validate($validationRules);

        DB::transaction(function () use ($request, $pengurusAktif, $waktuSholatMap, $waktuDapurMap, $waktuKebersihanMap) {
            $dayMap = [
                'Senin' => Carbon::MONDAY,
                'Selasa' => Carbon::TUESDAY,
                'Rabu' => Carbon::WEDNESDAY,
                'Kamis' => Carbon::THURSDAY,
                'Jumat' => Carbon::FRIDAY,
                'Sabtu' => Carbon::SATURDAY,
                'Minggu' => Carbon::SUNDAY,
            ];

            Carbon::setLocale('id');
            $selectedDayName = $request->hari;
            $carbonDayConstant = $dayMap[$selectedDayName];

            // --- PERBAIKAN LOGIKA TANGGAL ---
            // Tentukan tanggal yang akan digunakan:
            // Jika hari yang dipilih adalah hari ini, gunakan hari ini.
            // Jika tidak, gunakan hari yang terdekat berikutnya.
            $today = Carbon::today();
            $targetDay = Carbon::now()->startOfDay(); // Mulai dari hari ini
            
            if ($targetDay->dayOfWeekIso == $carbonDayConstant) { // dayOfWeekIso: 1=Senin, ..., 7=Minggu
                $dateToAssign = $today->format('Y-m-d');
            } else {
                $dateToAssign = $targetDay->next($carbonDayConstant)->format('Y-m-d');
            }
            // --- AKHIR PERBAIKAN LOGIKA TANGGAL ---

            $waktu = '00:00:00';
            if ($request->jenis_jadwal === 'Adzan' && isset($request->waktu_opsi) && isset($waktuSholatMap[$request->waktu_opsi])) {
                $waktu = $waktuSholatMap[$request->waktu_opsi];
            } elseif (in_array($request->jenis_jadwal, ['Jadwal Piket Dapur', 'Menu Makanan']) && $pengurusAktif->jabatan === 'dapur' && isset($request->waktu_opsi) && isset($waktuDapurMap[$request->waktu_opsi])) {
                $waktu = $waktuDapurMap[$request->waktu_opsi];
            } elseif (in_array($request->jenis_jadwal, ['Jadwal Piket Kebersihan Pondok', 'Jadwal Piket Kebersihan MA']) && $pengurusAktif->jabatan === 'kebersihan' && isset($request->waktu_opsi) && isset($waktuKebersihanMap[$request->waktu_opsi])) {
                $waktu = $waktuKebersihanMap[$request->waktu_opsi];
            } elseif ($pengurusAktif->jabatan === 'keamanan' && $request->jenis_jadwal === 'Jadwal Jaga Malam') {
                $waktu = '22:00:00';
            }

            $jadwal = JadwalPengurus::create([
                'kepengurusan_id' => $pengurusAktif->id,
                'tanggal' => $dateToAssign, // Menggunakan tanggal yang sudah diperbaiki
                'waktu' => $waktu,
                'jenis_jadwal' => $request->jenis_jadwal,
                'deskripsi' => $request->deskripsi,
                'lokasi' => $request->lokasi,
            ]);

            if (!empty($request->assigned_members)) {
                if ($pengurusAktif->jabatan === 'takmir') {
                    foreach ($request->assigned_members as $memberString) {
                        preg_match('/^(santri|ustadz)_(\d+)$/', $memberString, $matches);
                        $type = $matches[1];
                        $id = $matches[2];

                        if ($type === 'santri') {
                            $jadwal->santriAnggota()->attach($id);
                        } elseif ($type === 'ustadz') {
                            $jadwal->ustadzAnggota()->attach($id);
                        }
                    }
                } else {
                    $syncSantriIds = [];
                    foreach ($request->assigned_members as $memberId) {
                        $syncSantriIds[] = $memberId;
                    }
                    $jadwal->santriAnggota()->sync($syncSantriIds);
                }
            }
        });

        // Mengarahkan ke rute index jadwal pengurus setelah berhasil membuat
        return redirect()->route('santri.pengurus.jadwal.index')->with('success', 'Jadwal berhasil dibuat!');
    }

    /**
     * Menampilkan form untuk mengedit jadwal pengurus.
     *
     * @param  \App\Models\JadwalPengurus  $jadwalPengurus
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit(JadwalPengurus $jadwalPengurus)
    {
        $user = Auth::user();
        if (!$user || !$user->santri) {
            return redirect()->route('login')->with('error', 'Anda harus login sebagai santri untuk mengakses halaman ini.');
        }

        $santri = $user->santri;

        if ($jadwalPengurus->kepengurusan->santri_id !== $santri->id) {
            return redirect()->route('santri.pengurus.jadwal.index')->with('error', 'Anda tidak memiliki izin untuk mengedit jadwal ini.');
        }

        $pengurusAktif = Kepengurusan::where('santri_id', $santri->id)
                                    ->where('is_active', true)
                                    ->first();

        if (!$pengurusAktif) {
            return redirect()->route('santri.pengurus.jadwal.index')->with('error', 'Anda tidak memiliki kepengurusan aktif.');
        }

        $availableJadwalTypes = [];
        $membersToSelect = collect();

        $genderFilter = null;
        if ($pengurusAktif->divisi === 'putra') {
            $genderFilter = 'Laki-laki';
        } elseif ($pengurusAktif->divisi === 'putri') {
            $genderFilter = 'Perempuan';
        }

        $daysOfWeek = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $waktuSholatOptions = ['Subuh', 'Dzuhur', 'Ashar', 'Maghrib', 'Isya'];
        $waktuDapurOptions = ['Siang', 'Malam'];
        $waktuKebersihanOptions = ['Pagi', 'Sore'];

        switch ($pengurusAktif->jabatan) {
            case 'takmir':
                $availableJadwalTypes = ['Imam Sholat', 'Imam Mujahadah Maghrib', 'Imam Mujahadah Malam', 'Adzan'];
                $ustadzMembers = Ustadz::all();
                $santriMembers = Santri::all();
                $membersToSelect = $ustadzMembers->map(function($member) {
                    return ['id' => 'ustadz_' . $member->id, 'nama_lengkap' => $member->nama_lengkap . ' (Ustadz)'];
                })->merge($santriMembers->map(function($member) {
                    return ['id' => 'santri_' . $member->id, 'nama_lengkap' => $member->nama_lengkap . ' (Santri)'];
                }));
                break;
            case 'kebersihan':
                $availableJadwalTypes = ['Jadwal Piket Kebersihan Pondok', 'Jadwal Piket Kebersihan MA'];
                $querySantri = Santri::query();
                if ($genderFilter) {
                    $querySantri->where('jenis_kelamin', $genderFilter);
                }
                $membersToSelect = $querySantri->get();
                break;
            case 'dapur':
                $availableJadwalTypes = ['Jadwal Piket Dapur', 'Menu Makanan'];
                $querySantri = Santri::query();
                if ($genderFilter) {
                    $querySantri->where('jenis_kelamin', $genderFilter);
                }
                $membersToSelect = $querySantri->get();
                break;
            case 'keamanan':
                $availableJadwalTypes = ['Jadwal Jaga Malam'];
                $querySantri = Santri::query();
                if ($genderFilter) {
                    $querySantri->where('jenis_kelamin', $genderFilter);
                }
                $membersToSelect = $querySantri->get();
                break;
            case 'bendahara':
                $availableJadwalTypes = ['Jadwal Penarikan Kas', 'Laporan Keuangan'];
                $querySantri = Santri::query();
                if ($genderFilter) {
                    $querySantri->where('jenis_kelamin', $genderFilter);
                }
                $membersToSelect = $querySantri->get();
                break;
            case 'sekretaris':
                $availableJadwalTypes = ['Jadwal Rapat', 'Pengumpulan Laporan'];
                $querySantri = Santri::query();
                if ($genderFilter) {
                    $querySantri->where('jenis_kelamin', $genderFilter);
                }
                $membersToSelect = $querySantri->get();
                break;
            default:
                return redirect()->route('santri.pengurus.jadwal.index')->with('error', 'Jabatan Anda tidak memiliki hak untuk mengedit jadwal.');
        }

        // Ambil ID anggota yang sudah ditugaskan untuk jadwal ini
        $selectedSantriIds = $jadwalPengurus->santriAnggota->pluck('id')->toArray();
        $selectedUstadzIds = $jadwalPengurus->ustadzAnggota->pluck('id')->toArray();

        // Jika jabatan takmir, format ID anggota yang dipilih agar sesuai dengan format 'santri_ID' atau 'ustadz_ID'
        $selectedMembers = [];
        if ($pengurusAktif->jabatan === 'takmir') {
            foreach ($selectedSantriIds as $id) {
                $selectedMembers[] = 'santri_' . $id;
            }
            foreach ($selectedUstadzIds as $id) {
                $selectedMembers[] = 'ustadz_' . $id;
            }
        } else {
            // Untuk jabatan lain, hanya santri yang ditugaskan
            $selectedMembers = $selectedSantriIds;
        }

        return view('santri.pengurus.jadwal.edit', compact('jadwalPengurus', 'pengurusAktif', 'availableJadwalTypes', 'membersToSelect', 'daysOfWeek', 'waktuSholatOptions', 'waktuDapurOptions', 'waktuKebersihanOptions', 'selectedMembers'));
    }

    /**
     * Memperbarui jadwal pengurus di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\JadwalPengurus  $jadwalPengurus
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, JadwalPengurus $jadwalPengurus)
    {
        $user = Auth::user();
        if (!$user || !$user->santri) {
            return redirect()->route('login')->with('error', 'Anda harus login sebagai santri untuk mengakses halaman ini.');
        }

        $santri = $user->santri;

        if ($jadwalPengurus->kepengurusan->santri_id !== $santri->id) {
            return redirect()->route('santri.pengurus.jadwal.index')->with('error', 'Anda tidak memiliki izin untuk memperbarui jadwal ini.');
        }

        $pengurusAktif = Kepengurusan::where('santri_id', $santri->id)
                                    ->where('is_active', true)
                                    ->first();

        if (!$pengurusAktif) {
            return redirect()->route('santri.pengurus.jadwal.index')->with('error', 'Anda tidak memiliki kepengurusan aktif.');
        }

        $validJadwalTypes = [];
        $memberModelClass = null;

        $genderFilter = null;
        if ($pengurusAktif->divisi === 'putra') {
            $genderFilter = 'Laki-laki';
        } elseif ($pengurusAktif->divisi === 'putri') {
            $genderFilter = 'Perempuan';
        }

        $waktuSholatMap = [
            'Subuh' => '04:30:00',
            'Dzuhur' => '12:00:00',
            'Ashar' => '15:30:00',
            'Maghrib' => '18:00:00',
            'Isya' => '19:30:00',
        ];

        $waktuDapurMap = [
            'Siang' => '13:00:00',
            'Malam' => '20:00:00',
        ];

        $waktuKebersihanMap = [
            'Pagi' => '07:00:00',
            'Sore' => '16:00:00',
        ];

        switch ($pengurusAktif->jabatan) {
            case 'takmir':
                $validJadwalTypes = ['Imam Sholat', 'Imam Mujahadah Maghrib', 'Imam Mujahadah Malam', 'Adzan'];
                break;
            case 'kebersihan':
                $validJadwalTypes = ['Jadwal Piket Kebersihan Pondok', 'Jadwal Piket Kebersihan MA'];
                $memberModelClass = Santri::class;
                break;
            case 'dapur':
                $validJadwalTypes = ['Jadwal Piket Dapur', 'Menu Makanan'];
                $memberModelClass = Santri::class;
                break;
            case 'keamanan':
                $validJadwalTypes = ['Jadwal Jaga Malam'];
                $memberModelClass = Santri::class;
                break;
            case 'bendahara':
                $validJadwalTypes = ['Jadwal Penarikan Kas', 'Laporan Keuangan'];
                $memberModelClass = Santri::class;
                break;
            case 'sekretaris':
                $validJadwalTypes = ['Jadwal Rapat', 'Pengumpulan Laporan'];
                $memberModelClass = Santri::class;
                break;
            default:
                return redirect()->route('santri.pengurus.jadwal.index')->with('error', 'Jabatan Anda tidak memiliki hak untuk memperbarui jadwal.');
        }

        $validationRules = [
            'hari' => ['required', Rule::in(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'])],
            'jenis_jadwal' => ['required', Rule::in($validJadwalTypes)],
            'deskripsi' => 'nullable|string|max:1000',
            'lokasi' => 'nullable|string|max:255',
            'assigned_members' => 'nullable|array',
        ];

        if ($request->jenis_jadwal === 'Adzan') {
            $validationRules['waktu_opsi'] = ['required', Rule::in(array_keys($waktuSholatMap))];
        } elseif (in_array($request->jenis_jadwal, ['Jadwal Piket Dapur', 'Menu Makanan']) && $pengurusAktif->jabatan === 'dapur') {
            $validationRules['waktu_opsi'] = ['required', Rule::in(array_keys($waktuDapurMap))];
        } elseif (in_array($request->jenis_jadwal, ['Jadwal Piket Kebersihan Pondok', 'Jadwal Piket Kebersihan MA']) && $pengurusAktif->jabatan === 'kebersihan') {
            $validationRules['waktu_opsi'] = ['required', Rule::in(array_keys($waktuKebersihanMap))];
        }

        if ($pengurusAktif->jabatan !== 'takmir') {
            if ($memberModelClass === Santri::class && $genderFilter) {
                $validationRules['assigned_members.*'] = [
                    'exists:santri,id',
                    Rule::exists('santri', 'id')->where(function ($query) use ($genderFilter) {
                        $query->where('jenis_kelamin', $genderFilter);
                    }),
                ];
            } else {
                $validationRules['assigned_members.*'] = 'exists:' . (new $memberModelClass)->getTable() . ',id';
            }
        } else {
            $validationRules['assigned_members.*'] = ['required', 'string', function ($attribute, $value, $fail) {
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

        $request->validate($validationRules);

        DB::transaction(function () use ($request, $jadwalPengurus, $pengurusAktif, $waktuSholatMap, $waktuDapurMap,
         $waktuKebersihanMap) { // Tambahkan $jadwalPengurus ke use clause
            $dayMap = [
                'Senin' => Carbon::MONDAY,
                'Selasa' => Carbon::TUESDAY,
                'Rabu' => Carbon::WEDNESDAY,
                'Kamis' => Carbon::THURSDAY,
                'Jumat' => Carbon::FRIDAY,
                'Sabtu' => Carbon::SATURDAY,
                'Minggu' => Carbon::SUNDAY,
            ];

            Carbon::setLocale('id');
            $selectedDayName = $request->hari;
            $carbonDayConstant = $dayMap[$selectedDayName];

            // --- PERBAIKAN LOGIKA TANGGAL ---
            // Tentukan tanggal yang akan digunakan:
            // Jika hari yang dipilih adalah hari ini, gunakan hari ini.
            // Jika tidak, gunakan hari yang terdekat berikutnya.
            $today = Carbon::today();
            $targetDay = Carbon::now()->startOfDay(); // Mulai dari hari ini
            
            if ($targetDay->dayOfWeekIso == $carbonDayConstant) { // dayOfWeekIso: 1=Senin, ..., 7=Minggu
                $dateToAssign = $today->format('Y-m-d');
            } else {
                $dateToAssign = $targetDay->next($carbonDayConstant)->format('Y-m-d');
            }
            // --- AKHIR PERBAIKAN LOGIKA TANGGAL ---

            $waktu = '00:00:00';
            if ($request->jenis_jadwal === 'Adzan' && isset($request->waktu_opsi) && isset($waktuSholatMap[$request->waktu_opsi])) {
                $waktu = $waktuSholatMap[$request->waktu_opsi];
            } elseif (in_array($request->jenis_jadwal, ['Jadwal Piket Dapur', 'Menu Makanan']) && $pengurusAktif->jabatan === 'dapur' && isset($request->waktu_opsi) && isset($waktuDapurMap[$request->waktu_opsi])) {
                $waktu = $waktuDapurMap[$request->waktu_opsi];
            } elseif (in_array($request->jenis_jadwal, ['Jadwal Piket Kebersihan Pondok', 'Jadwal Piket Kebersihan MA']) && $pengurusAktif->jabatan === 'kebersihan' && isset($request->waktu_opsi) && isset($waktuKebersihanMap[$request->waktu_opsi])) {
                $waktu = $waktuKebersihanMap[$request->waktu_opsi];
            } elseif ($pengurusAktif->jabatan === 'keamanan' && $request->jenis_jadwal === 'Jadwal Jaga Malam') {
                $waktu = '22:00:00';
            }

            $jadwalPengurus->update([
                'tanggal' => $dateToAssign, // Menggunakan tanggal yang sudah diperbaiki
                'waktu' => $waktu,
                'jenis_jadwal' => $request->jenis_jadwal,
                'deskripsi' => $request->deskripsi,
                'lokasi' => $request->lokasi,
            ]);

            if (!empty($request->assigned_members)) {
                if ($pengurusAktif->jabatan === 'takmir') {
                    $santriIdsToSync = [];
                    $ustadzIdsToSync = [];
                    foreach ($request->assigned_members as $memberString) {
                        preg_match('/^(santri|ustadz)_(\d+)$/', $memberString, $matches);
                        $type = $matches[1];
                        $id = $matches[2];

                        if ($type === 'santri') {
                            $santriIdsToSync[] = $id;
                        } elseif ($type === 'ustadz') {
                            $ustadzIdsToSync[] = $id;
                        }
                    }
                    $jadwalPengurus->santriAnggota()->sync($santriIdsToSync);
                    $jadwalPengurus->ustadzAnggota()->sync($ustadzIdsToSync);
                } else {
                    $jadwalPengurus->santriAnggota()->sync($request->assigned_members);
                    $jadwalPengurus->ustadzAnggota()->detach();
                }
            } else {
                $jadwalPengurus->santriAnggota()->detach();
                $jadwalPengurus->ustadzAnggota()->detach();
            }
        });

        // Mengarahkan ke rute index jadwal pengurus setelah berhasil memperbarui
        return redirect()->route('santri.pengurus.jadwal.index')->with('success', 'Jadwal pengurus berhasil diperbarui!');
    }

    /**
     * Menghapus jadwal pengurus dari database.
     *
     * @param  \App\Models\JadwalPengurus  $jadwalPengurus
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(JadwalPengurus $jadwalPengurus)
    {
        $user = Auth::user();
        if (!$user || !$user->santri) {
            return redirect()->route('login')->with('error', 'Anda harus login sebagai santri untuk mengakses halaman ini.');
        }

        $santri = $user->santri;

        if ($jadwalPengurus->kepengurusan->santri_id !== $santri->id) {
            return redirect()->route('santri.pengurus.jadwal.index')->with('error', 'Anda tidak memiliki izin untuk menghapus jadwal ini.');
        }

        DB::transaction(function () use ($jadwalPengurus) {
            $jadwalPengurus->santriAnggota()->detach();
            $jadwalPengurus->ustadzAnggota()->detach();
            $jadwalPengurus->delete();
        });

        // Mengarahkan ke rute index jadwal pengurus setelah berhasil menghapus
        return redirect()->route('santri.pengurus.jadwal.index')->with('success', 'Jadwal pengurus berhasil dihapus!');
    }
}
