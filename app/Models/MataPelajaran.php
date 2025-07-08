<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Import model yang dibutuhkan
use App\Models\Ustadz;
use App\Models\HafalanSantri;
use App\Models\JadwalPelajaran;
use App\Models\Nilai;
use App\Models\Kelas; // Import model Kelas

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
        'nama_mapel',
        'deskripsi',
        'ustadz_pengampu_id',
        'is_hafalan_book', // Pastikan ini ada
        'total_halaman_ayat_bait', // Pastikan ini ada
    ];

    protected $casts = [
        'is_hafalan_book' => 'boolean', // Pastikan ini di-cast sebagai boolean
    ];

    // Relasi: MataPelajaran (one) to HafalanSantri (many)
    public function hafalanSantri()
    {
        return $this->hasMany(HafalanSantri::class);
    }

    // Relasi: MataPelajaran (many) to Ustadz (one) - sebagai pengampu
    public function ustadzPengampu()
    {
        return $this->belongsTo(Ustadz::class, 'ustadz_pengampu_id');
    }

    // Relasi: MataPelajaran (one) to JadwalPelajaran (many)
    public function jadwalPelajaran()
    {
        return $this->hasMany(JadwalPelajaran::class);
    }

    // Relasi: MataPelajaran (one) to Nilai (many)
    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }

    // Relasi Many-to-Many ke Kelas
    // Menggunakan tabel pivot 'kelas_mata_pelajaran'
    public function kelas()
    {
        return $this->belongsToMany(Kelas::class, 'kelas_mata_pelajaran', 'mata_pelajaran_id', 'kelas_id');
    }

    // CATATAN: Relasi berikut ini ("mataPelajaran" di dalam model MataPelajaran itu sendiri)
    // tidak diperlukan dan kemungkinan besar adalah kesalahan copy-paste dari model lain (misalnya Kehadiran).
    // public function mataPelajaran()
    // {
    //     return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    // }
}
