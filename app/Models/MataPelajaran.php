<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
        'nama_mapel',
        'deskripsi',
        'ustadz_pengampu_id',
    ];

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

    // app/Models/Kehadiran.php
public function mataPelajaran()
{
    return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
}
}