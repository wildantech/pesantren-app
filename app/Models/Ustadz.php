<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon; // Pastikan ini digunakan jika ada operasi tanggal yang spesifik
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

// Import model yang dibutuhkan
use App\Models\User;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\JadwalPelajaran;
use App\Models\Pelanggaran;
use App\Models\Perizinan;
use App\Models\Nilai;
use App\Models\HafalanSantri;
use App\Models\JadwalPengurus;

class Ustadz extends Model
{
    use HasFactory;

    // Nama tabel di database jika tidak mengikuti konvensi plural Laravel
    protected $table = 'ustadz';

    // Kolom-kolom yang dapat diisi secara massal (mass assignable)
    protected $fillable = [
        'user_id',           // Foreign key untuk relasi ke model User
        'nip',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'email',
        'spesialisasi',
        'status_aktif',
        'foto_profil',
        'kelas_id',          // Jika Ustadz secara langsung ditugaskan ke satu Kelas.
                             // Jika ini hanya untuk wali kelas, gunakan relasi 'kelasWali' saja.
    ];

    // Atribut yang harus di-cast ke tipe data tertentu
    protected $casts = [
        'tanggal_lahir' => 'date', // Mengubah 'tanggal_lahir' menjadi objek Carbon Date
    ];

    /**
     * Relasi dengan model User.
     * Setiap entri Ustadz terhubung ke satu User.
     * Foreign key 'user_id' di tabel 'ustadz' merujuk ke 'id' di tabel 'users'.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi dengan model Kelas sebagai wali kelas (mustahiq).
     * Satu Ustadz bisa menjadi wali kelas (mustahiq) untuk SATU Kelas.
     * Kolom 'mustahiq_id' di tabel 'kelas' merujuk ke 'id' di tabel 'ustadz'.
     * Ini adalah relasi 1-ke-1 (one-to-one) dari sisi Ustadz.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function kelasWali(): HasOne
    {
        return $this->hasOne(Kelas::class, 'mustahiq_id');
    }

    /**
     * Relasi dengan model Kelas jika Ustadz secara langsung ditugaskan ke satu Kelas
     * melalui kolom 'kelas_id' di tabel 'ustadz'.
     * Catatan: Jika 'kelasWali' adalah relasi utama untuk wali kelas, relasi ini mungkin redundan
     * atau digunakan untuk tujuan lain (misalnya, Ustadz mengajar di kelas tertentu tetapi bukan wali kelasnya).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function kelasAssigned(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Relasi: Ustadz (one) ke MataPelajaran (many) - sebagai pengampu.
     * Satu Ustadz dapat mengampu banyak MataPelajaran.
     * Foreign key 'ustadz_pengampu_id' di tabel 'mata_pelajaran' merujuk ke 'id' di tabel 'ustadz'.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function mataPelajaranDiampu(): HasMany
    {
        return $this->hasMany(MataPelajaran::class, 'ustadz_pengampu_id');
    }

    /**
     * Relasi: Ustadz (one) ke JadwalPelajaran (many).
     * Ini merepresentasikan jadwal-jadwal pelajaran yang diajar oleh ustadz ini.
     * Satu Ustadz dapat memiliki banyak JadwalPelajaran.
     * Foreign key 'ustadz_id' di tabel 'jadwal_pelajaran' merujuk ke 'id' di tabel 'ustadz'.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jadwalPelajaran(): HasMany
    {
        return $this->hasMany(JadwalPelajaran::class, 'ustadz_id');
    }

    /**
     * Relasi: Ustadz (one) ke Pelanggaran (many) - sebagai pencatat.
     * Satu Ustadz dapat mencatat banyak Pelanggaran.
     * Foreign key 'ustadz_pencatat_id' di tabel 'pelanggaran' merujuk ke 'id' di tabel 'ustadz'.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pelanggaranDicatat(): HasMany
    {
        return $this->hasMany(Pelanggaran::class, 'ustadz_pencatat_id');
    }

    /**
     * Relasi: Ustadz (one) ke Perizinan (many) - sebagai penyetuju.
     * Satu Ustadz dapat menyetujui banyak Perizinan.
     * Foreign key 'ustadz_penyetuju_id' di tabel 'perizinan' merujuk ke 'id' di tabel 'ustadz'.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function perizinanDisetujui(): HasMany
    {
        return $this->hasMany(Perizinan::class, 'ustadz_penyetuju_id');
    }

    /**
     * Relasi: Ustadz (one) ke Nilai (many) - sebagai pencatat.
     * Satu Ustadz dapat mencatat banyak Nilai.
     * Foreign key 'ustadz_pencatat_id' di tabel 'nilai' merujuk ke 'id' di tabel 'ustadz'.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function nilaiDicatat(): HasMany
    {
        return $this->hasMany(Nilai::class, 'ustadz_pencatat_id');
    }

    /**
     * Relasi: Ustadz (one) ke HafalanSantri (many) - sebagai pencatat/pengupdate.
     * Digunakan jika ada kolom di tabel 'hafalan_santri' yang menunjuk ke 'id' ustadz.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function hafalanSantriDicatat(): HasMany
    {
        return $this->hasMany(HafalanSantri::class, 'ustadz_pencatat_id');
    }

    /**
     * Relasi Many-to-Many Polimorfik ke JadwalPengurus.
     * Digunakan jika Ustadz dapat menjadi 'anggota' dari berbagai JadwalPengurus.
     * Tabel pivot: 'jadwal_pengurus_anggota', morph name: 'anggota'.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany
     */
    public function jadwalPengurus(): MorphToMany
    {
        // 'anggota' adalah nama relasi polimorfik, 'jadwal_pengurus_anggota' adalah nama tabel pivot
        return $this->morphToMany(JadwalPengurus::class, 'anggota', 'jadwal_pengurus_anggota');
    }

    /**
     * Relasi HasManyThrough untuk mendapatkan Kelas yang diajar oleh Ustadz ini
     * melalui tabel perantara JadwalPelajaran.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough
     */
    public function kelassYangDiajar(): HasManyThrough
    {
        return $this->hasManyThrough(
            Kelas::class,           // Model akhir yang ingin diakses (Kelas)
            JadwalPelajaran::class, // Model perantara (JadwalPelajaran)
            'ustadz_id',            // Foreign key di tabel JadwalPelajaran yang merujuk ke Ustadz
            'id',                   // Foreign key di tabel Kelas yang merujuk ke JadwalPelajaran (ini adalah PK Kelas)
            'id',                   // Local key di tabel Ustadz
            'kelas_id'              // Local key di tabel JadwalPelajaran yang merujuk ke Kelas
        )->distinct(); // Menggunakan distinct() untuk menghindari duplikasi kelas jika Ustadz mengajar di kelas yang sama beberapa kali
    }
}
