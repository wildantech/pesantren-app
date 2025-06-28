<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ... di dalam public function up()
Schema::create('konten_informasi', function (Blueprint $table) {
    $table->id();
    $table->string('judul');
    $table->string('slug')->unique();
    $table->longText('isi_konten'); // longText untuk konten yang panjang
    $table->string('gambar_thumbnail')->nullable();
    $table->enum('jenis_konten', ['Berita', 'Kegiatan', 'Ilmu Agama', 'Pengumuman']);
    $table->foreignId('kategori_konten_id')->nullable()->constrained('kategori_konten')->onDelete('set null'); // Opsional
    $table->foreignId('penulis_id')->constrained('users')->onDelete('cascade'); // Penulis dari tabel users (admin/ustadz)
    $table->timestamp('tanggal_publikasi')->useCurrent(); // Otomatis terisi saat dibuat
    $table->enum('status_publikasi', ['Draft', 'Published', 'Archived'])->default('Draft');
    $table->integer('jumlah_dilihat')->default(0);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('konten_informasi');
    }
};
