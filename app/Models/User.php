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

    // Relasi polimorfik untuk menghubungkan User ke Santri/Ustadz/Wali
    //public function relatedEntity()
    //{
      //  return $this->morphTo(__FUNCTION__, 'related_entity_type', 'related_entity_id');
    //}

    // Contoh: Untuk pengecekan peran
    public function hasRole($roleName)
    {
        return $this->role && $this->role->name === $roleName;
    }

// App\Models\User.php
public function santri()
{
    return $this->hasOne(\App\Models\Santri::class);
}

public function wali()
{
    return $this->belongsTo(User::class, 'wali_user_id');
}


public function anak()
{
    return $this->hasOne(Santri::class, 'wali_id'); // sesuaikan nama kolom foreign key
}
// app/Models/User.php

public function santriWali()
{
    return $this->hasMany(Santri::class, 'wali_user_id');
}



public function ustadz()
{
    return $this->hasOne(Ustadz::class);
}


public function relatedEntity()
{
    if ($this->hasRole('Santri')) {
        return $this->hasOne(\App\Models\Santri::class, 'user_id');
    }

    // Tambahkan lainnya jika perlu
    return null;
}


}