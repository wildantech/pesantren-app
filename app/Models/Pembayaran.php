<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran'; // Nama tabel jika tidak mengikuti konvensi plural Laravel

    protected $fillable = [
        'santri_id',
        'jenis_pembayaran',
        'jumlah_bayar',
        'tanggal_bayar',
        'periode',
        'status_pembayaran',
        'bukti_pembayaran',
        'admin_pencatat_id',
        'metode_pembayaran',   // tambahkan ini
        'keterangan',          // tambahkan ini
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
    ];

    // Relasi: Pembayaran (many) to Santri (one)
    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    // Relasi: Pembayaran (many) to User (one) - admin pencatat
    public function adminPencatat()
    {
        return $this->belongsTo(User::class, 'admin_pencatat_id');
    }
}