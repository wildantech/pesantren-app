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
Schema::create('walis', function (Blueprint $table) {
    $table->id();
    $table->foreignId('santri_id')->constrained('santri')->onDelete('cascade'); // Pastikan santri_id tidak null
    $table->string('nama_wali');
    $table->string('hubungan_dengan_santri');
    $table->string('no_hp_wali');
    $table->text('alamat_wali')->nullable();
    $table->string('email_wali')->unique()->nullable(); // Email untuk login wali, jika ada
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('walis');
    }
};
