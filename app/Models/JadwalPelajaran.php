<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\MataPelajaran; // Pastikan ini ada
use App\Models\Kelas; // Pastikan ini ada
use App\Models\Ustadz; // Pastikan ini ada
use Carbon\Carbon; // Pastikan ini ada


class JadwalPelajaran extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pelajaran'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
        'kelas_id',
        'mata_pelajaran_id',
        'ustadz_id',
        'hari',
        'jam_ke',
        'jam_mulai',
        'jam_selesai',
        'ruang_kelas',
    ];

    // DEFINISIKAN RELASI DENGAN BENAR
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function ustadz()
    {
        return $this->belongsTo(Ustadz::class, 'ustadz_id');
    }

    // PASTIKAN TIDAK ADA ACCESSOR SEPERTI INI YANG MUNGKIN MENGAKSES RELASI SECARA LANGSUNG
    // Jika Anda memiliki ini, HAPUS atau GANTI namanya:
    /*
    public function getNamaMapelAttribute()
    {
        // Ini bisa menyebabkan masalah jika mataPelajaran belum dimuat
        return $this->mataPelajaran->nama_mapel ?? '-';
    }
    */

    // Jika Anda ingin accessor, pastikan namanya unik dan tidak konflik dengan nama relasi
    // Contoh:
    // public function getNamaMataPelajaranLengkapAttribute()
    // {
    //     return $this->mataPelajaran->nama_mapel ?? '-';
    // }
}
