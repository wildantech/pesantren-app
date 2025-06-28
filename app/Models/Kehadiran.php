<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    // Relasi: Kehadiran (many) to Santri (one)
    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function jadwalPelajaran()
    {
        return $this->belongsTo(JadwalPelajaran::class, 'jadwal_pelajaran_id');
    }
    public function getNamaMataPelajaranAttribute()
    {
        return $this->jadwalPelajaran->mataPelajaran->nama ?? '-';
    }

    // app/Models/Kehadiran.php
    public function mataPelajaran()
{
    return $this->belongsTo(MataPelajaran::class);
}

}