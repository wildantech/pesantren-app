<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IzinMapel extends Model
{
    use HasFactory;

    protected $table = 'izin_mapels'; 

    protected $fillable = [
        'perizinan_id', 
        'santri_id',
        'jadwal_pelajaran_id', // Ini harusnya jadwal_pelajaran_id, bukan mapel_id langsung
        'tanggal', // Menggunakan 'tanggal' sesuai struktur tabel Anda
        'status',  // Menggunakan 'status' yang sudah ada di tabel Anda
        'catatan_ustadz', // Pastikan ini ada di fillable
        'ustadz_penyetuju_id', // Pastikan ini ada di fillable
    ];

    protected $casts = [
        'tanggal' => 'date', // Sesuaikan dengan nama kolom tanggal Anda
    ];

    public function perizinan()
    {
        return $this->belongsTo(Perizinan::class);
    }

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function jadwalPelajaran()
    {
        return $this->belongsTo(JadwalPelajaran::class);
    }

    // Relasi mataPelajaran melalui jadwalPelajaran
    public function mataPelajaran()
    {
        return $this->hasOneThrough(MataPelajaran::class, JadwalPelajaran::class, 'id', 'id', 'jadwal_pelajaran_id', 'mata_pelajaran_id');
    }

    public function ustadzPenyetuju()
    {
        return $this->belongsTo(Ustadz::class, 'ustadz_penyetuju_id');
    }
}
