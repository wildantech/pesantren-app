<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\MataPelajaran;
use App\Models\Kelas;
use App\Models\Ustadz;
use Carbon\Carbon;


class JadwalPelajaran extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pelajaran'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
        'kelas_id',
        'mata_pelajaran_id',
        'ustadz_id',
        'hari',
        'jam_ke',
        'jam_mulai',
        'jam_selesai',
        'ruang_kelas',
    ];

    // Relasi: JadwalPelajaran (many) to Kelas (one)
   // Di model JadwalPelajaran.php
public function mataPelajaran()
{
    return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
}


public function kelas() {
    return $this->belongsTo(Kelas::class);
}


    // Relasi: JadwalPelajaran (many) to Ustadz (one)
    public function ustadz()
{
    return $this->belongsTo(Ustadz::class, 'ustadz_id');
}
    
    public function getNamaMataPelajaranAttribute()
    {
        return $this->mataPelajaran->nama ?? '-';
    }

   
}