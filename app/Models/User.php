<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Role; // Pastikan ini diimpor
use App\Models\Santri; // Pastikan ini diimpor
use App\Models\Wali; // Pastikan ini diimpor
use App\Models\Ustadz; // Pastikan ini diimpor
use App\Models\JadwalPelajaran; // <-- PASTIKAN INI DIIMPOR
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Models\Kelas; // <-- PASTIKAN INI DIIMPOR



class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id', // Pastikan ini ada di fillable
        // Kolom tambahan jika ada
        'nama_lengkap',
        'nip',
        'tanggal_lahir',
        'tempat_lahir',
        'jenis_kelamin',
        'alamat',
        'no_telepon',
        'status_aktif',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'tanggal_lahir' => 'date', // Pastikan tanggal_lahir di-cast jika ada
    ];

    // Relasi ke Model Role
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function getRoleNameAttribute() // <-- PASTIKAN METHOD INI ADA, TIDAK ADA TYPO
    {
        return $this->role ? $this->role->name : null;
    }

    // Relasi User (one) to Santri (one)
    public function santri()
    {
        return $this->hasOne(Santri::class, 'user_id'); // Asumsi santri memiliki user_id
    }

    // Relasi User (one) to Wali (one)
    public function wali()
    {
        return $this->hasOne(Wali::class, 'user_id'); // Asumsi wali memiliki user_id
    }

    // Relasi User (one) to Ustadz (one)
    public function ustadz()
    {
        return $this->hasOne(Ustadz::class, 'user_id'); // Asumsi ustadz memiliki user_id
    }

    /**
     * Relasi untuk Jadwal Pelajaran yang diajar oleh Ustadz ini.
     * Asumsi: Tabel 'jadwal_pelajaran' memiliki kolom 'ustadz_id'.
     */
    public function jadwalPelajarans() // <-- RELASI BARU INI DITAMBAHKAN
    {
        return $this->hasMany(JadwalPelajaran::class, 'ustadz_id');
    }

    /**
     * Relasi untuk mendapatkan kelas-kelas yang diajar oleh ustadz ini
     * melalui jadwal pelajaran.
     */
    public function kelassYangDiajar()
    {
        return $this->hasManyThrough(
            Kelas::class,
            JadwalPelajaran::class,
            'ustadz_id',    // Foreign key on JadwalPelajaran table
            'id',           // Foreign key on Kelas table (ini adalah primary key Kelas)
            'id',           // Local key on User table (this model, yaitu id user ustadz)
            'kelas_id'      // Local key on JadwalPelajaran table (ini adalah foreign key ke Kelas)
        )->distinct();
    }

    // Helper untuk pengecekan peran
    public function hasRole($roleName)
    {
        return $this->getRoleNameAttribute() === $roleName;
    }

    // Di model User.php
public function santriDiasuh()
{
    return $this->hasMany(Santri::class, 'wali_id'); // asumsikan santri punya kolom wali_id
}
 public function isAdmin()
    {
        return $this->getRoleNameAttribute() === 'Admin'; // <-- MENGGUNAKAN getRoleNameAttribute()
    }

    // Method untuk memeriksa apakah user adalah Bendahara Aktif
    public function isBendaharaAktif()
    {
        if (!$this->santri) {
            return false;
        }
        return $this->santri->kepengurusan()
                    ->where('jabatan', 'Bendahara')
                    ->where('is_active', true)
                    ->exists();
    }
}
