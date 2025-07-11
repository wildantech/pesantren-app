<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PondokInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pondok',
        'alamat',
        'telepon',
        'email',
        'deskripsi_singkat',
        'visi',
        'misi',
        'logo',
    ];
}
