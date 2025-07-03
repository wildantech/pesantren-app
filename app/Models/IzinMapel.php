<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IzinMapel extends Model
{

     protected $table = 'izin_mapels'; // Nama tabel sesuai dengan konvensi Laravel
    protected $fillable = [
        'perizinan_id',
        'ustadz_id',
        'kelas_id',
        'mapel',
        'jam_ke',
        'tanggal',
        'status',
    ];

    public function perizinan()
    {
        return $this->belongsTo(Perizinan::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function ustadz()
    {
        return $this->belongsTo(Ustadz::class);
    }
}