<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriKonten extends Model
{
    use HasFactory;

    protected $table = 'kategori_konten'; // pastikan ini ada

    protected $fillable = [
        'nama_kategori',
        'slug',
        'deskripsi',
    ];

    // Relasi: KategoriKonten (one) to KontenInformasi (many)
    public function kontenInformasi()
    {
        return $this->hasMany(KontenInformasi::class);
    }
}