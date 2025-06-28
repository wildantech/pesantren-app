<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggaran extends Model
{
    use HasFactory;

    protected $table = 'pelanggaran'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
        'santri_id',
        'jenis_pelanggaran',
        'deskripsi_pelanggaran',
        'poin_pelanggaran',
        'tanggal_pelanggaran',
        'ustadz_pencatat_id',
        'tindakan_disipliner',
    ];

    protected $casts = [
        'tanggal_pelanggaran' => 'date',
    ];

    // Relasi: Pelanggaran (many) to Santri (one)
    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    // Relasi: Pelanggaran (many) to Ustadz (one) - ustadz pencatat
    public function ustadzPencatat()
    {
        return $this->belongsTo(Ustadz::class, 'ustadz_pencatat_id');
    }
}