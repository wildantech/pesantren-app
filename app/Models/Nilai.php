<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $table = 'nilai'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

   protected $fillable = [
    'santri_id',
    'mata_pelajaran_id',
    'nilai_hafalan',
    'nilai_pembacaan',
    'nilai_pemahaman',
    'catatan_ustadz',
    'tahun_ajaran',
    'semester',
    'ustadz_pencatat_id',
];

    protected $casts = [
        'nilai_hafalan'   => 'integer', // Cast sebagai integer
        'nilai_pembacaan' => 'integer', // Cast sebagai integer
        'nilai_pemahaman' => 'integer', // Cast sebagai integer
    ];

    // Relasi: Nilai (many) to Santri (one)
    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    // Relasi: Nilai (many) to MataPelajaran (one)
   public function mataPelajaran()
{
    return $this->belongsTo(\App\Models\MataPelajaran::class, 'mata_pelajaran_id');
}

    // Relasi: Nilai (many) to Ustadz (one) - ustadz pencatat
    public function ustadzPencatat()
    {
        return $this->belongsTo(Ustadz::class, 'ustadz_pencatat_id');
    }
}
