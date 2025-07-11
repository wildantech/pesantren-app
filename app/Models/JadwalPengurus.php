<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany; // Import MorphToMany

class JadwalPengurus extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pengurus';

    protected $fillable = [
        'kepengurusan_id',
        'tanggal',
        'waktu',
        'jenis_jadwal',
        'deskripsi',
        'lokasi',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'waktu' => 'datetime',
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
    // Di dalam App\Models\JadwalPengurus.php
public function anggota()
{
    return $this->morphToMany(Santri::class, 'anggota', 'jadwal_pengurus_anggota', 'jadwal_pengurus_id', 'anggota_id');
    // Atau jika Anda juga menghubungkan ke Ustadz:
    // return $this->morphTo('anggota'); // Ini jika 'anggota' adalah kolom di JadwalPengurus itu sendiri
    // Jika tabel pivotnya bernama 'jadwal_pengurus_anggota' dan memiliki 'anggota_id', 'anggota_type'
    // Maka relasinya di JadwalPengurus seharusnya seperti ini:
    // public function santriAnggota() {
    //     return $this->morphedByMany(Santri::class, 'anggota', 'jadwal_pengurus_anggota');
    // }
    // public function ustadzAnggota() {
    //     return $this->morphedByMany(Ustadz::class, 'anggota', 'jadwal_pengurus_anggota');
    // }
    // Dan di Santri/Ustadz:
    // public function jadwalPengurus() {
    //     return $this->morphToMany(JadwalPengurus::class, 'anggota', 'jadwal_pengurus_anggota');
    // }
}
}
