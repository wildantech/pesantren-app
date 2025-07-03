<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;


class Ustadz extends Model
{
    use HasFactory;

    protected $table = 'ustadz'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
        'nip',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'email',
        'spesialisasi',
        'status_aktif',
        'foto_profil',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // Relasi: Ustadz (one) to Kelas (many) - sebagai mustahiq
    public function kelasDibimbing()
    {
        return $this->hasMany(Kelas::class, 'mustahiq_id');
    }

    // Relasi: Ustadz (one) to MataPelajaran (many) - sebagai pengampu
    public function mataPelajaranDiampu()
    {
        return $this->hasMany(MataPelajaran::class, 'ustadz_pengampu_id');
    }

    // Relasi: Ustadz (one) to JadwalPelajaran (many)
    public function jadwalPelajaran()
{
    return $this->hasMany(JadwalPelajaran::class, 'ustadz_id');
}


    // Relasi: Ustadz (one) to Pelanggaran (many) - sebagai pencatat
    public function pelanggaranDicatat()
    {
        return $this->hasMany(Pelanggaran::class, 'ustadz_pencatat_id');
    }

    // Relasi: Ustadz (one) to Perizinan (many) - sebagai penyetuju
    public function perizinanDisetujui()
    {
        return $this->hasMany(Perizinan::class, 'ustadz_penyetuju_id');
    }

    // Relasi: Ustadz (one) to Nilai (many) - sebagai pencatat
    public function nilaiDicatat()
    {
        return $this->hasMany(Nilai::class, 'ustadz_pencatat_id');
    }

    // Relasi polimorfik untuk User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // Menggunakan 'user_id' secara eksplisit
    }

    public function formPresensi()
{
    $ustadz = auth()->user()->ustadz;
    $jadwal = \App\Models\JadwalPelajaran::with(['kelas', 'mataPelajaran'])
        ->where('ustadz_id', $ustadz->id)
        ->get();

    return view('ustadz.presensi.form', compact('jadwal'));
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

}