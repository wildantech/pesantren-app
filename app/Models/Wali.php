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
    ];

    // Relasi: Wali (one) to Santri (one)
    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    // Relasi polimorfik untuk User
    public function user()
    {
        return $this->morphOne(User::class, 'relatedEntity');
    }
}