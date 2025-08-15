<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // <--- DIKOREKSI: Menambahkan import yang hilang
use Illuminate\Database\Eloquent\Relations\BelongsTo; // <--- DIKOREKSI: Menambahkan import yang hilang
use App\Models\Santri; // <--- DIKOREKSI: Menambahkan import yang hilang
use App\Models\User; // <--- DIKOREKSI: Menambahkan import yang hilang

class Wali extends Model
{
    use HasFactory;

    protected $table = 'walis'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
        'nama_wali',
        'no_hp_wali',
        'email_wali',
        'alamat_wali',
        'hubungan_dengan_santri',
        'santri_id', // Jika ini adalah foreign key untuk 1 santri, pertimbangkan relasi BelongsTo
        'user_id',   // ID user yang terkait dengan wali
    ];

    // Relasi: Wali (one) to Santri (many)
    // Ini berarti satu Wali bisa memiliki banyak Santri.
    // Pastikan tabel 'santri' memiliki kolom 'wali_id' yang merujuk ke 'id' di tabel 'walis'.
    public function santri(): HasMany
    {
        return $this->hasMany(Santri::class, 'wali_id', 'id');
    }

    // Relasi: Wali (one) to User (one)
    // Ini berarti setiap Wali terhubung ke satu akun User.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id'); // Menggunakan 'user_id' secara eksplisit
    }
}
