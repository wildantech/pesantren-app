<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Import model yang dibutuhkan
use App\Models\Santri;
use App\Models\JadwalPelajaran;
use App\Models\MataPelajaran;
use App\Models\Kelas;

class Kehadiran extends Model
{
    use HasFactory;

    protected $table = 'kehadiran'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
        'santri_id',
        'tanggal',
        'status_kehadiran',
        'keterangan',
        'jadwal_pelajaran_id',
        'mata_pelajaran_id',
        'kelas_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Konstanta untuk status kehadiran
    public const STATUS_H = 'H'; // Hadir
    public const STATUS_I = 'I'; // Izin
    public const STATUS_S = 'S'; // Sakit
    public const STATUS_A = 'A'; // Alpa (Tidak Hadir Tanpa Keterangan)
    public const STATUS_T = 'T'; // Telat

    // Label deskriptif untuk setiap status
    public const STATUS_LABELS = [
        self::STATUS_H => 'Hadir',
        self::STATUS_I => 'Izin',
        self::STATUS_S => 'Sakit',
        self::STATUS_A => 'Alpa',
        self::STATUS_T => 'Telat',
    ];

    /**
     * Relasi: Kehadiran (many) ke Santri (one).
     * Satu catatan kehadiran terkait dengan satu santri.
     * Foreign key 'santri_id' di tabel 'kehadiran' merujuk ke 'id' di tabel 'santri'.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }

    /**
     * Relasi: Kehadiran (many) ke JadwalPelajaran (one).
     * Satu catatan kehadiran terkait dengan satu jadwal pelajaran.
     * Foreign key 'jadwal_pelajaran_id' di tabel 'kehadiran' merujuk ke 'id' di tabel 'jadwal_pelajaran'.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function jadwalPelajaran(): BelongsTo
    {
        return $this->belongsTo(JadwalPelajaran::class, 'jadwal_pelajaran_id');
    }

    /**
     * Relasi: Kehadiran (many) ke MataPelajaran (one).
     * Satu catatan kehadiran terkait dengan satu mata pelajaran.
     * Foreign key 'mata_pelajaran_id' di tabel 'kehadiran' merujuk ke 'id' di tabel 'mata_pelajaran'.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    /**
     * Relasi: Kehadiran (many) ke Kelas (one).
     * Satu catatan kehadiran terkait dengan satu kelas.
     * Foreign key 'kelas_id' di tabel 'kehadiran' merujuk ke 'id' di tabel 'kelas'.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Aksesor untuk mendapatkan nama mata pelajaran.
     * Mengambil nama mata pelajaran melalui relasi jadwal pelajaran.
     *
     * @return string|null
     */
    public function getNamaMataPelajaranAttribute(): ?string
    {
        // Menggunakan optional chaining untuk menghindari error jika relasi tidak dimuat atau null
        return $this->jadwalPelajaran->mataPelajaran->nama_mapel ?? null;
    }
}
