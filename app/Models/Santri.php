<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    use HasFactory;

    protected $table = 'santri'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
        'user_id',
        'nisn',
        'nama_lengkap',
        'nama_panggilan',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'alamat',
        'no_hp_santri',
        'angkatan_masuk',
        'status_aktif',
        'kelas_id',
        'asrama_id',
        'foto_profil',
        'wali_id', // KOREKSI UTAMA: Tambahkan wali_id ke fillable
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // Relasi: Santri (one) to User (one) - Akun login santri
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // Menggunakan 'user_id' secara eksplisit
    }

    // Relasi: Santri (many) to Kelas (one)
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    // Relasi: Santri (many) to Asrama (one)
    public function asrama()
    {
        return $this->belongsTo(Asrama::class);
    }

    // Relasi: Santri (many) to Wali (one)
    // KOREKSI UTAMA: Mengubah relasi agar menunjuk ke model Wali::class
    // Ini berarti 'wali_id' di tabel 'santri' merujuk ke 'id' di tabel 'wali'.
    public function wali()
    {
        return $this->belongsTo(Wali::class, 'wali_id');
    }

    // Relasi: Santri (one) to Pembayaran (many)
    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }

    // Relasi: Santri (one) to Pelanggaran (many)
    public function pelanggaran()
    {
        return $this->hasMany(Pelanggaran::class);
    }

    // Relasi: Santri (one) to Perizinan (many)
    public function perizinan()
    {
        return $this->hasMany(Perizinan::class);
    }

    // Relasi: Santri (one) to Kehadiran (many)
    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class);
    }

    // Relasi: Santri (one) to Nilai (many)
    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }
}
