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
        Schema::create('kepengurusan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santri')->onDelete('cascade');
            $table->enum('divisi', ['putra', 'putri']);
            $table->enum('jabatan', ['bendahara', 'sekretaris', 'keamanan', 'kebersihan', 'dapur', 'takmir']);
            $table->date('masa_jabatan_mulai')->nullable();
            $table->date('masa_jabatan_selesai')->nullable();
            $table->boolean('is_active')->default(true); // Untuk menandai pengurus aktif atau tidak

            // Menambahkan unique constraint agar satu santri hanya bisa memiliki satu jabatan aktif per divisi
            $table->unique(['divisi', 'jabatan', 'is_active'], 'unique_active_pengurus');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kepengurusan');
    }
};
