<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Santri;
use App\Models\Ustadz;
use App\Models\JadwalPelajaran;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'tahun_ajaran',
        'mustahiq_id',
        'tingkat',
        'kapasitas',
    ];

    // Relasi: Kelas to Santri (one-to-many)
   public function santris()
{
    return $this->hasMany(Santri::class);
}



    // Relasi: Kelas to Ustadz (sebagai mustahiq/wali kelas)
    public function ustadz()
    {
        return $this->belongsTo(Ustadz::class, 'mustahiq_id');
    }

    // Relasi: Kelas to Jadwal Pelajaran (one-to-many)
    public function jadwalPelajaran()
    {
        return $this->hasMany(JadwalPelajaran::class);
    }
}
