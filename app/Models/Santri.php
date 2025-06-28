<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    use HasFactory;

    protected $table = 'santri'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
        'user_id',
        'nisn',
        'nama_lengkap',
        'nama_panggilan',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'alamat',
        'no_hp_santri',
        'angkatan_masuk',
        'status_aktif',
        'kelas_id',
        'asrama_id',
        'foto_profil',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];


    public function user()
{
    // Ini menunjukkan bahwa tabel 'santri' memiliki kolom 'user_id'
    // yang merupakan foreign key ke tabel 'users'.
    return $this->belongsTo(User::class, 'user_id');
}
    // Relasi: Santri (many) to Kelas (one)
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    // Relasi: Santri (many) to Asrama (one)
    public function asrama()
    {
        return $this->belongsTo(Asrama::class);
    }

    // Relasi: Santri (one) to Wali (one)
    public function wali()
{
    return $this->belongsTo(User::class, 'wali_user_id');
}


    // Relasi: Santri (one) to Pembayaran (many)
    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }

    // Relasi: Santri (one) to Pelanggaran (many)
    public function pelanggaran()
    {
        return $this->hasMany(Pelanggaran::class);
    }

    // Relasi: Santri (one) to Perizinan (many)
    public function perizinan()
    {
        return $this->hasMany(Perizinan::class);
    }

    // Relasi: Santri (one) to Kehadiran (many)
    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class);
    }

    // Relasi: Santri (one) to Nilai (many)
   // Di app/Models/Santri.php
public function nilai()
{
    return $this->hasMany(\App\Models\Nilai::class);
}



    // Relasi polimorfik untuk User
    
}