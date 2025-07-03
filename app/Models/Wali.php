<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wali extends Model
{
    use HasFactory;

    protected $table = 'walis'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
        'nama_wali',
        'no_hp_wali',
        'email_wali',
        'alamat_wali',
        'hubungan_dengan_santri',
        'santri_id',
        'user_id', // ID user yang terkait dengan wali
    ];

    // Relasi: Wali (one) to Santri (one)
    // di model Wali.php
 public function santri()
    {
        return $this->hasMany(Santri::class, 'wali_id', 'id');
    }

    // Relasi polimorfik untuk User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // Menggunakan 'user_id' secara eksplisit
    }
}