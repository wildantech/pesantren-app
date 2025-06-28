<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KontenInformasi extends Model
{
    use HasFactory;

    protected $table = 'konten_informasi'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
        'judul',
        'slug',
        'isi_konten',
        'gambar_thumbnail',
        'jenis_konten',
        'kategori_konten_id',
        'penulis_id',
        'tanggal_publikasi',
        'status_publikasi',
        'jumlah_dilihat',
    ];

    protected $casts = [
        'tanggal_publikasi' => 'datetime',
    ];

    // Relasi: KontenInformasi (many) to KategoriKonten (one)
    public function kategori()
    {
        return $this->belongsTo(KategoriKonten::class, 'kategori_konten_id');
    }

    // Relasi: KontenInformasi (many) to User (one) - penulis
    public function penulis()
    {
        return $this->belongsTo(User::class, 'penulis_id');
    }
    
    public function kategoriKonten()
    {
        return $this->belongsTo(\App\Models\KategoriKonten::class, 'kategori_konten_id');
    }
}