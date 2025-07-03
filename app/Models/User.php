<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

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
        'role_id',
        // HAPUS INI jika kolom 'related_entity_id' dan 'related_entity_type'
        // TIDAK ADA di tabel 'users' Anda. Error Anda menunjukkan mereka TIDAK ADA.
        // 'related_entity_id',
        // 'related_entity_type',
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
    ];

    // Relasi ke Model Role
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // KOREKSI: Relasi User (one) to Santri (one)
    // Ini mengasumsikan tabel 'santri' memiliki kolom 'user_id' yang merupakan foreign key ke 'users.id'.
    // Ini adalah akun login untuk santri itu sendiri.
    public function santri()
{
    return $this->hasOne(Santri::class);
}


    // Relasi: User (one) to Wali (one)
    // Ini mengasumsikan tabel 'wali' memiliki kolom 'user_id' yang merupakan foreign key ke 'users.id'.
    // Ini adalah akun login untuk wali itu sendiri.
    public function wali()
    {
        return $this->hasOne(Wali::class, 'user_id');
    }

    // KOREKSI: Relasi User (one) to Ustadz (one)
    // Ini mengasumsikan tabel 'ustadz' memiliki kolom 'user_id' yang merupakan foreign key ke 'users.id'.
    // Ini adalah akun login untuk ustadz itu sendiri.
    // Di model User:
public function ustadz()
{
    return $this->hasOne(Ustadz::class);
}


    // Helper untuk pengecekan peran
    public function hasRole($roleName)
    {
        return $this->role && $this->role->name === $roleName;
    }

    // HAPUS RELASI-RELASI BERIKUT KARENA:
    // 1. relatedEntity() mencoba polymorphic tanpa kolom yang sesuai.
    // 2. anak() dan santriWali() seharusnya didefinisikan di model Wali,
    //    bukan di model User, karena User (wali) tidak langsung memiliki anak,
    //    tapi profil Wali yang memiliki relasi ke Santri.
    // public function relatedEntity() { ... }
    // public function anak() { ... }
    // public function santriWali() { ... }
}
