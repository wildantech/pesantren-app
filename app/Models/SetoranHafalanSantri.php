<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SetoranHafalanSantri extends Model
{
    use HasFactory;

    // Nggunakake nama tabel 'hafalan_santri' (tunggal)
    protected $table = 'hafalan_santri';

    // Kolom-kolom ingkang saged diisi (fillable)
    // Disetel supados cocog kaliyan struktur tabel 'hafalan_santri' panjenengan
    protected $fillable = [
        'santri_id',
        'mata_pelajaran_id',
        'progress_point', // Gantos 'nilai' dados 'progress_point'
        'last_updated_by_ustadz_id', // Gantos 'ustadz_id' dados 'last_updated_by_ustadz_id'
        'tanggal_setoran',
        // 'created_at' lan 'updated_at' otomatis diurus dening Eloquent
    ];

    /**
     * Relasi kaliyan model User (kangge ustadz ingkang nganyari)
     */
    public function ustadz()
    {
        // Nggunakake 'last_updated_by_ustadz_id' minangka foreign key
        return $this->belongsTo(User::class, 'last_updated_by_ustadz_id');
    }

    /**
     * Relasi kaliyan model Santri
     */
    public function santri()
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }

    /**
     * Relasi kaliyan model MataPelajaran
     */
    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    // Relasi 'kelas()' lan kolom-kolom sanes (jenis_setoran, halaman_awal, dll.)
    // Dibusak amargi mboten wonten ing struktur tabel 'hafalan_santri' panjenengan.
    // Menawi panjenengan tetep mbutuhake data menika, panjenengan kedah nyimpen ing tabel sanes
    // utawi nambahake kolom-kolom menika ing tabel 'hafalan_santri' (nanging panjenengan mboten pengin ngowahi DB).
}
