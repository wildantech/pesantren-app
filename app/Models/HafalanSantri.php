<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HafalanSantri extends Model
{
    use HasFactory;

    protected $table = 'hafalan_santri';
    protected $fillable = [
        'santri_id',
        'jenis_hafalan_master_id', 
        'progress_point',
        'last_updated_by_ustadz_id', 
        'tanggal_setoran', 
        'last_updated_by_user_id', // Pastikan kolom ini ada di database jika digunakan
    ];

    // === INI BAGIAN YANG HARUS DITAMBAHKAN ATAU DIPASTIKAN ADA ===
    protected $casts = [
        'tanggal_setoran' => 'date',    // Mengonversi ke objek Carbon (hanya tanggal)
        'created_at' => 'datetime',     // Mengonversi ke objek Carbon (tanggal dan waktu)
        'updated_at' => 'datetime',     // Mengonversi ke objek Carbon (tanggal dan waktu)
    ];
    // =============================================================

    // Relasi ke Santri
    public function santri()
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }

    // Relasi ke JenisHafalanMaster (sebagai jenis hafalan master)
    public function jenisHafalanMaster()
    {
        return $this->belongsTo(MataPelajaran::class, 'jenis_hafalan_master_id'); 
    }

    // Accessor untuk menghitung persentase progress
    public function getProgressPercentageAttribute()
    {
        if ($this->jenisHafalanMaster && $this->jenisHafalanMaster->total_halaman_ayat_bait > 0) {
            return ($this->progress_point / $this->jenisHafalanMaster->total_halaman_ayat_bait) * 100;
        }
        return 0;
    }

    public function lastUpdatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function lastUpdatedByUstadz()
    {
        return $this->belongsTo(Ustadz::class, 'last_updated_by_ustadz_id');
    }
     public function mataPelajaranHafalan()
    {
        return $this->belongsTo(MataPelajaran::class, 'jenis_hafalan_master_id');
    }
}
