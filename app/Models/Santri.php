<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Kelas;
use App\Models\Perizinan;
use App\Models\HafalanSantri;
use App\Models\Kehadiran;
use Illuminate\Database\Eloquent\Relations\MorphToMany; 

class Santri extends Model
{
    use HasFactory;

    protected $table = 'santri';

    protected $fillable = [
        'nis',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_hp_wali',
        'nama_wali',
        'kelas_id',
        'status_aktif',
        'foto_profil',
        'user_id',
        'nisn',
        'agama',
        'nama_panggilan',
        'angkatan_masuk',
        'asrama_id', // Pastikan kolom ini ada di tabel 'santri' dan ditambahkan ke $fillable
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // Relasi: Santri (many) to Kelas (one)
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    // Relasi: Santri (one) to Perizinan (many)
    public function perizinan(): HasMany
    {
        return $this->hasMany(Perizinan::class, 'santri_id');
    }

    // Relasi: Santri (one) to HafalanSantri (many)
    public function hafalanSantri()
    {
        return $this->hasMany(HafalanSantri::class, 'santri_id');
    }

    // Relasi: Santri (one) to Nilai (many)
    public function nilai(): HasMany
    {
        return $this->hasMany(Nilai::class, 'santri_id');
    }

    // Relasi: Santri (one) to Pelanggaran (many)
    public function pelanggaran(): HasMany
    {
        return $this->hasMany(Pelanggaran::class, 'santri_id');
    }

    // Relasi polimorfik untuk User (jika santri memiliki akun user)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi BARU: Santri (many) to Asrama (one)
    // Asumsi: Setiap santri hanya memiliki satu asrama.
    // Pastikan Anda memiliki model 'Asrama' di App\Models\Asrama.php
    // Dan tabel 'santri' memiliki kolom 'asrama_id'
    public function asrama(): BelongsTo
    {
        return $this->belongsTo(Asrama::class, 'asrama_id');
    }

     public function setoranHafalans(): HasMany
    {
        return $this->hasMany(SetoranHafalanSantri::class, 'santri_id');
    }
public function wali()
{
    return $this->belongsTo(Wali::class);
}

    // Relasi: Santri (one) to Kehadiran (many)
    public function kehadiran(): HasMany
    {
        return $this->hasMany(Kehadiran::class, 'santri_id');
    }

    // Method untuk mendapatkan umur santri
   public function kepengurusan(): HasMany // <<< BARIS INI YANG DITAMBAHKAN
    {
        return $this->hasMany(Kepengurusan::class);
    }
 
     public function jadwalPengurus(): MorphToMany
    {
        return $this->morphToMany(JadwalPengurus::class, 'anggota', 'jadwal_pengurus_anggota');
    }
     public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }
}