<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggaran extends Model
{
    use HasFactory;

    protected $table = 'pelanggaran'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
        'santri_id',
        'jenis_pelanggaran',
        'deskripsi_pelanggaran',
        'poin_pelanggaran',
        'tanggal_pelanggaran',
        'santri_pencatat_id',
        'tindakan_disipliner',
    ];

    protected $casts = [
        'tanggal_pelanggaran' => 'date',
    ];

    // Relasi: Pelanggaran (many) to Santri (one) - santri pelaku
    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    // Relasi: Pelanggaran (many) to Santri (one) - santri pencatat (keamanan)
    public function santriPencatat()
    {
        return $this->belongsTo(Santri::class, 'santri_pencatat_id');
    }
}