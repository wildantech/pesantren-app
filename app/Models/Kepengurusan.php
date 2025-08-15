<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Diperlukan jika ada relasi santri

class Kepengurusan extends Model
{
    use HasFactory;

    protected $table = 'kepengurusan'; // Pastikan nama tabelnya benar

    protected $fillable = [
        'santri_id',
        'divisi',
        'tanggal_mulai',
        'tanggal_selesai',
        'jabatan',
        'masa_jabatan_mulai',
        'masa_jabatan_selesai',
        'is_active',
    ];

    // Tambahkan properti $casts ini untuk mengonversi kolom tanggal menjadi objek Carbon
    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'masa_jabatan_mulai' => 'date',
        'masa_jabatan_selesai' => 'date',
        'is_active' => 'boolean', // Ini juga bagus untuk memastikan boolean
    ];

    // Relasi ke Santri (jika ada)
    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }

    // Anda bisa menambahkan relasi lain di sini jika diperlukan
}
