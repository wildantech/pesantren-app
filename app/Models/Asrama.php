<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asrama extends Model
{
    use HasFactory;

    protected $table = 'asrama'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
        'nama_asrama',
        'jenis_asrama',
        'kapasitas',
        'lokasi',
    ];

    // Relasi: Asrama (one) to Santri (many)
    public function santri()
    {
        return $this->hasMany(Santri::class);
    }
}