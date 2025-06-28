<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perizinan extends Model
{
    use HasFactory;

    protected $table = 'perizinan'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
    'santri_id',
    'jenis_izin',
    'tanggal_mulai',
    'tanggal_selesai',
    'alasan_izin',
    'status_persetujuan',
];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'tanggal_mulai_izin' => 'date',
        'tanggal_selesai_izin' => 'date',
    ];

    // Relasi: Perizinan (many) to Santri (one)
    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    // Relasi: Perizinan (many) to Ustadz (one) - ustadz penyetuju
    public function ustadzPenyetuju()
    {
        return $this->belongsTo(Ustadz::class, 'ustadz_penyetuju_id');
    }
}