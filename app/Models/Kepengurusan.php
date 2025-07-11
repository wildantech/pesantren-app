<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kepengurusan extends Model
{
    use HasFactory;

    protected $table = 'kepengurusan';

    protected $fillable = [
        'santri_id',
        'jabatan',
        'divisi',
        'tanggal_mulai',
        'tanggal_selesai', // Pastikan ini ada di fillable
        'is_active',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date', // <--- PASTIKAN BARIS INI ADA
        'is_active' => 'boolean',
    ];

    /**
     * Relasi dengan model Santri.
     */
    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }
}
