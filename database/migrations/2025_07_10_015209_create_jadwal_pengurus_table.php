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
        Schema::create('jadwal_pengurus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kepengurusan_id')->constrained('kepengurusan')->onDelete('cascade'); // Siapa pengurus yang membuat jadwal
            $table->date('tanggal');
            $table->time('waktu');
            $table->string('jenis_jadwal'); // Contoh: 'Imam Sholat', 'Imam Mujahadah', 'Jadwal Kebersihan', 'Jadwal Dapur'
            $table->text('deskripsi')->nullable(); // Detail jadwal (misal: "Sholat Subuh", "Bersih-bersih Masjid")
            $table->string('lokasi')->nullable(); // Contoh: "Masjid", "Dapur Utama", "Asrama Putra"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_pengurus');
    }
};
