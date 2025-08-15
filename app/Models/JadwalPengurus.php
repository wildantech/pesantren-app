<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class JadwalPengurus extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pengurus';

    protected $fillable = [
        'kepengurusan_id',
        'hari',
        'waktu',
        'jenis_jadwal',
        'deskripsi',
        'lokasi',
        // 'tanggal' Dihapus karena tidak digunakan dalam sistem jadwal berulang
    ];

    protected $casts = [
        'waktu' => 'datetime',
        // 'tanggal' Dihapus dari casts
    ];

    /**
     * Relasi dengan model Kepengurusan.
     */
    public function kepengurusan(): BelongsTo
    {
        return $this->belongsTo(Kepengurusan::class);
    }

    /**
     * Relasi polymorphic many-to-many dengan Santri yang ditugaskan.
     */
    public function santriAnggota(): MorphToMany
    {
        return $this->morphedByMany(Santri::class, 'anggota', 'jadwal_pengurus_anggota');
    }

    /**
     * Relasi polymorphic many-to-many dengan Ustadz yang ditugaskan.
     */
    public function ustadzAnggota(): MorphToMany
    {
        return $this->morphedByMany(Ustadz::class, 'anggota', 'jadwal_pengurus_anggota');
    }
}
