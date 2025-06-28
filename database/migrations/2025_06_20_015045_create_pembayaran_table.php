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
// ... di dalam public function up()
Schema::create('pembayaran', function (Blueprint $table) {
    $table->id();
    $table->foreignId('santri_id')->constrained('santri')->onDelete('cascade');
    $table->string('jenis_pembayaran'); // SPP, Daftar Ulang, Infaq, dll.
    $table->decimal('jumlah_bayar', 10, 2); // 10 digit total, 2 di belakang koma
    $table->date('tanggal_bayar');
    $table->string('periode')->nullable(); // Misal: "2024-07" untuk SPP Juli 2024
    $table->enum('status_pembayaran', ['Lunas', 'Belum Lunas', 'Sebagian'])->default('Belum Lunas');
    $table->string('bukti_pembayaran')->nullable(); // Path file bukti
    // Pastikan baris ini sudah benar
    $table->foreignId('admin_pencatat_id')->nullable()->constrained('users')->onDelete('set null'); // Siapa yang mencatat
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
