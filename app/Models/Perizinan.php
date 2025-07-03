<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perizinan extends Model
{
    use HasFactory;

    protected $table = 'perizinan';

    protected $fillable = [
        'santri_id',
        'jenis_izin',
        'tanggal_pengajuan',
        'tanggal_mulai_izin',
        'tanggal_selesai_izin',
        'alasan_izin',
        'status_persetujuan',
        'ustadz_penyetuju_id',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'tanggal_mulai_izin' => 'date',
        'tanggal_selesai_izin' => 'date',
    ];

    /**
     * Relasi ke model Santri
     */
    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    /**
     * Relasi ke model Ustadz sebagai penyetuju
     */
    public function ustadzPenyetuju()
    {
        return $this->belongsTo(Ustadz::class, 'ustadz_penyetuju_id');
    }

    public function izinMapels()
{
    return $this->hasMany(IzinMapel::class);
}
}