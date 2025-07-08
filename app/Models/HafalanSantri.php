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
        'jenis_hafalan_master_id', // Ini harus cocok dengan nama kolom di tabel
        'progress_point',
        'last_updated_by_ustadz_id', // Tambahkan jika ada
        'tanggal_setoran', // Tambahkan jika ada
        'last_updated_by_user_id', // Tambahkan jika ada
    ];

    // Relasi ke Santri
    public function santri()
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }

    // Relasi ke MataPelajaran (sebagai jenis hafalan master)
    public function jenisHafalanMaster()
    {
        // GANTI INI DARI 'jenis_hafalan_id' MENJADI 'jenis_hafalan_master_id'
        return $this->belongsTo(MataPelajaran::class, 'jenis_hafalan_master_id');
    }

    // Accessor untuk menghitung persentase progress
    public function getProgressPercentageAttribute()
    {
        // GANTI total_target_units MENJADI total_halaman_ayat_bait
        if ($this->jenisHafalanMaster && $this->jenisHafalanMaster->total_halaman_ayat_bait > 0) {
            return ($this->progress_point / $this->jenisHafalanMaster->total_halaman_ayat_bait) * 100;
        }
        return 0;
    }

    public function lastUpdatedBy()
{
    return $this->belongsTo(User::class, 'updated_by');
}
}
