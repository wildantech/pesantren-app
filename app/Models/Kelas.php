<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Santri;
use App\Models\Ustadz;
use App\Models\MataPelajaran;
use App\Models\JadwalPelajaran; // Jika Anda memiliki model JadwalPelajaran

class Kelas extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'kelas'; // Pastikan nama tabel ini sesuai dengan tabel kelas di database Anda

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_kelas',
        'deskripsi',
        'mustahiq_id', // Jika Anda memiliki kolom mustahiq_id untuk ustadz pengampu kelas
        // Tambahkan kolom lain yang boleh diisi secara massal di sini
    ];

    /**
     * Get the santri for the kelas.
     * Relasi satu-ke-banyak dengan model Santri.
     * Sebuah kelas bisa memiliki banyak santri.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function santris()
{
    return $this->hasMany(Santri::class);
}

public function santri()
{
    return $this->hasMany(Santri::class);
}
    /**
     * Get the ustadz (mustahiq) that owns the Kelas.
     * Relasi satu-ke-satu (inverse) dengan model Ustadz.
     * Sebuah kelas dimiliki oleh satu ustadz (sebagai pengampu/mustahiq).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function ustadz()
{
    return $this->belongsTo(Ustadz::class, 'mustahiq_id'); // foreign key = mustahiq_id
}

    /**
     * The MataPelajaran that belong to the Kelas.
     * Relasi banyak-ke-banyak dengan model MataPelajaran.
     * Sebuah kelas bisa memiliki banyak mata pelajaran (kitab), dan sebuah mata pelajaran bisa diajarkan di banyak kelas.
     * Tabel pivot yang digunakan adalah 'kelas_mata_pelajaran'.
     * Kita juga menyertakan kolom pivot 'is_hafalan_book', 'total_target_units', dan 'unit_type'
     * karena Anda menggunakannya di controller untuk menyimpan data tambahan pada relasi ini.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function mataPelajaran()
    {
        return $this->belongsToMany(MataPelajaran::class, 'kelas_mata_pelajaran', 'kelas_id', 'mata_pelajaran_id')
                    ->withPivot('is_hafalan_book', 'total_target_units', 'unit_type');
    }
public function jadwalPelajaran()
{
    return $this->hasMany(JadwalPelajaran::class);
}
    
}
