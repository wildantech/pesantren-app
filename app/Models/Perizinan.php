<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Wali;   
use App\Models\Ustadz; 
use App\Models\Santri; 
use App\Models\IzinMapel; // Pastikan ini juga ada

class Perizinan extends Model
{
    use HasFactory;

    protected $table = 'perizinan'; // Pastikan nama tabel ini benar

    protected $fillable = [
        'santri_id',
        'wali_id',        // Pastikan kolom ini ada di tabel 'perizinan' jika Anda ingin menyimpan ID wali
        'ustadz_id',      // Pastikan kolom ini ada di tabel 'perizinan' jika Anda ingin menyimpan ID ustadz (jika berbeda dari ustadz_penyetuju_id)
        'ustadz_penyetuju_id', // Ini yang sudah ada di fillable Anda
        'jenis_izin',
        'tanggal_pengajuan',
        'tanggal_mulai_izin',
        'tanggal_selesai_izin', // Menggunakan nama kolom ini
        'alasan_izin',        // Menggunakan nama kolom ini
        'status_persetujuan', // Menggunakan nama kolom ini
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
     * Relasi ke model Wali
     */
    public function wali()
    {
        return $this->belongsTo(Wali::class, 'wali_id');
    }

    /**
     * Relasi ke model Ustadz sebagai penyetuju
     */
    public function ustadzPenyetuju()
    {
        return $this->belongsTo(Ustadz::class, 'ustadz_penyetuju_id');
    }

    /**
     * Relasi hasMany ke IzinMapel
     */
    public function izinMapels()
    {
        return $this->hasMany(IzinMapel::class);
    }
}
