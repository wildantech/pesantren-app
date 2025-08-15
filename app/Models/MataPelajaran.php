<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

// Import model yang dibutuhkan
use App\Models\Ustadz;
use App\Models\HafalanSantri;
use App\Models\JadwalPelajaran;
use App\Models\Nilai;
use App\Models\Kelas;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
        'nama_mapel',
        'deskripsi',
        'ustadz_pengampu_id',
        'is_hafalan_book',
        'total_halaman_ayat_bait',
    ];

    protected $casts = [
        'is_hafalan_book' => 'boolean',
    ];

    /**
     * Relasi: MataPelajaran (one) ke HafalanSantri (many).
     * Satu mata pelajaran dapat memiliki banyak catatan hafalan santri.
     * Foreign key 'mata_pelajaran_id' di tabel 'hafalan_santri' merujuk ke 'id' di tabel 'mata_pelajaran'.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function hafalanSantri(): HasMany
    {
        return $this->hasMany(HafalanSantri::class, 'mata_pelajaran_id');
    }

    /**
     * Relasi: MataPelajaran (many) ke Ustadz (one) - sebagai pengampu.
     * Satu mata pelajaran diampu oleh satu ustadz.
     * Foreign key 'ustadz_pengampu_id' di tabel 'mata_pelajaran' merujuk ke 'id' di tabel 'ustadz'.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function ustadzPengampu(): BelongsTo
    {
        return $this->belongsTo(Ustadz::class, 'ustadz_pengampu_id');
    }

    /**
     * Relasi: MataPelajaran (one) ke JadwalPelajaran (many).
     * Satu mata pelajaran dapat memiliki banyak jadwal pelajaran.
     * Foreign key 'mata_pelajaran_id' di tabel 'jadwal_pelajaran' merujuk ke 'id' di tabel 'mata_pelajaran'.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jadwalPelajaran(): HasMany
    {
        return $this->hasMany(JadwalPelajaran::class, 'mata_pelajaran_id');
    }

    /**
     * Relasi: MataPelajaran (one) ke Nilai (many).
     * Satu mata pelajaran dapat memiliki banyak catatan nilai.
     * Foreign key 'mata_pelajaran_id' di tabel 'nilai' merujuk ke 'id' di tabel 'mata_pelajaran'.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function nilai(): HasMany
    {
        return $this->hasMany(Nilai::class, 'mata_pelajaran_id');
    }

    /**
     * Relasi Many-to-Many ke Kelas.
     * Satu mata pelajaran dapat diajarkan di banyak kelas, dan satu kelas dapat memiliki banyak mata pelajaran.
     * Menggunakan tabel pivot 'kelas_mata_pelajaran'.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function kelas(): BelongsToMany
    {
        return $this->belongsToMany(Kelas::class, 'kelas_mata_pelajaran', 'mata_pelajaran_id', 'kelas_id');
    }

    // app/Models/MataPelajaran.php
public function ustadz()
{
    // Sesuaikan dengan pivot table dan foreign key Anda
    return $this->belongsToMany(Ustadz::class, 'ustadz_mata_pelajaran', 'mata_pelajaran_id', 'ustadz_id');
}
}
