<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Database\Eloquent\Relations\MorphToMany; 


class Ustadz extends Model
{
    use HasFactory;

    // Nama tabel di database jika tidak mengikuti konvensi plural Laravel
    protected $table = 'ustadz';

    // Kolom-kolom yang dapat diisi secara massal (mass assignable)
    // Pastikan kolom-kolom ini sesuai dengan struktur tabel 'ustadz' panjenengan.
    protected $fillable = [
        'user_id',          // Foreign key untuk relasi ke model User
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
        'kelas_id',         // Ditambahkan kembali jika kolom ini ada di tabel 'ustadz'
                            // dan digunakan untuk menunjuk kelas utama ustadz ini.
                            // Jika tidak ada atau tidak digunakan, bisa dihapus.
    ];

    // Atribut yang harus di-cast ke tipe data tertentu
    protected $casts = [
        'tanggal_lahir' => 'date', // Mengubah 'tanggal_lahir' menjadi objek Carbon Date
    ];

    /**
     * Relasi dengan model User.
     * Setiap entri Ustadz terhubung ke satu User.
     * Foreign key 'user_id' di tabel 'ustadz' merujuk ke 'id' di tabel 'users'.
     * Ini penting untuk otentikasi dan data pengguna dasar.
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

    // Di App\Models\Ustadz.php

    /**
     * Relasi dengan model Kelas jika Ustadz secara langsung ditugaskan ke satu Kelas.
     * Ini digunakan jika ada kolom 'kelas_id' di tabel 'ustadz' yang menunjuk ke 'id' di tabel 'kelas'.
     * Relasi ini berbeda dengan 'kelasWali' yang menunjuk dari tabel 'kelas' ke 'ustadz'.
     * Hapus metode ini jika kolom 'kelas_id' tidak ada di tabel 'ustadz' atau tidak digunakan.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function kelasAssigned(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Relasi: Ustadz (one) to MataPelajaran (many) - sebagai pengampu.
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
     * Relasi: Ustadz (one) to JadwalPelajaran (many).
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
     * Relasi: Ustadz (one) to Pelanggaran (many) - sebagai pencatat.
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
     * Relasi: Ustadz (one) to Perizinan (many) - sebagai penyetuju.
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
     * Relasi: Ustadz (one) to Nilai (many) - sebagai pencatat.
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
     * Relasi: Ustadz (one) to HafalanSantri (many) - sebagai pencatat/pengupdate.
     * Digunakan jika ada kolom di tabel 'hafalan_santri' yang menunjuk ke 'id' ustadz.
     * Contoh foreign key: 'ustadz_pencatat_id' atau 'ustadz_id'.
     * Sesuaikan 'foreign_key' dengan nama kolom yang sebenarnya di tabel 'hafalan_santri'.
     * Hapus metode ini jika HafalanSantri tidak memiliki foreign key yang menunjuk ke Ustadz
     * secara langsung (misalnya, hanya melalui User).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function hafalanSantriDicatat(): HasMany
    {
        // Ganti 'ustadz_pencatat_id' jika nama kolom di tabel 'hafalan_santri' berbeda
        return $this->hasMany(HafalanSantri::class, 'ustadz_pencatat_id');
    }

     public function jadwalPengurus(): MorphToMany
    {
        return $this->morphToMany(JadwalPengurus::class, 'anggota', 'jadwal_pengurus_anggota');
    }
}
