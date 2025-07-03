<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('izin_mapels', function (Blueprint $table) {
            $table->id();

            // Pastikan foreign key cocok dengan nama tabel dan tipe kolom aslinya
            $table->unsignedBigInteger('perizinan_id');
            $table->unsignedBigInteger('ustadz_id');
            $table->unsignedBigInteger('kelas_id');

            $table->string('mapel');
            $table->unsignedTinyInteger('jam_ke');
            $table->date('tanggal');
            $table->enum('status', ['izin'])->default('izin');

            $table->timestamps();

            // Foreign key definitions - pastikan nama tabelnya benar
            $table->foreign('perizinan_id')->references('id')->on('perizinan')->onDelete('cascade');
            $table->foreign('ustadz_id')->references('id')->on('ustadz')->onDelete('cascade');
            $table->foreign('kelas_id')->references('id')->on('kelas')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('izin_mapels');
    }
};