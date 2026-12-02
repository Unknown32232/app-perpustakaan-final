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
            Schema::create('fines', function (Blueprint $table) {
        $table->id();
        // satu peminjaman maksimal satu denda; ikut terhapus kalau peminjamannya dihapus
        $table->foreignId('loan_id')->unique()->constrained('loans')->cascadeOnDelete();
        $table->unsignedInteger('jumlah_hari');
        $table->unsignedInteger('tarif_per_hari');
        $table->unsignedInteger('total');
        $table->enum('status', ['belum_dibayar', 'lunas'])->default('belum_dibayar');
        $table->date('tanggal_bayar')->nullable();
        // petugas yang menerima pembayaran
        $table->foreignId('dibayar_oleh')->nullable()->constrained('users');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fines');
    }
};
