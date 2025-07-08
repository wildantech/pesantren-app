<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Kehadiran extends Model
{

   
    // ...

    public const STATUS_H = 'H';
    public const STATUS_I = 'I';
    public const STATUS_S = 'S';
    public const STATUS_A = 'A';
    public const STATUS_T = 'T';

    public const STATUS_LABELS = [
        self::STATUS_H => 'Hadir',
        self::STATUS_I => 'Izin',
        self::STATUS_S => 'Sakit',
        self::STATUS_A => 'Alpa',
        self::STATUS_T => 'Telat',
    ];

    // ...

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

    // Relasi: Kehadiran (many) to Santri (one)
    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

   // Di model Kehadiran.php
public function jadwalPelajaran()
{
    return $this->belongsTo(JadwalPelajaran::class, 'jadwal_pelajaran_id');
}
    public function getNamaMataPelajaranAttribute()
    {
        return $this->jadwalPelajaran->mataPelajaran->nama ?? '-';
    }

    // app/Models/Kehadiran.php
    public function mataPelajaran(): BelongsTo
    {
        // Pastikan 'mata_pelajaran_id' adalah foreign key yang benar di tabel 'kehadiran'
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }
}