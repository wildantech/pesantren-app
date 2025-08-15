<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class JadwalPengurusAnggota extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pengurus_anggota'; // Pastikan nama tabelnya sesuai

    protected $fillable = [
        'jadwal_pengurus_id',
        'anggota_id',
        'anggota_type',
        // Tambahkan kolom lain jika ada di tabel pivot Anda, misal 'status_kehadiran'
    ];

    /**
     * Get the parent anggota model (Santri, Ustadz, etc.).
     */
    public function anggota(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the jadwal pengurus that owns the JadwalPengurusAnggota.
     */
    public function jadwalPengurus()
    {
        return $this->belongsTo(JadwalPengurus::class);
    }
}
