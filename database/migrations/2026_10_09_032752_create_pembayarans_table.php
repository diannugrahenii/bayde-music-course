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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->string('id_pembayaran', 30)->primary();
            $table->string('id_siswa', 20);
            $table->string('nomor_nota', 50);
            $table->date('tgl_bayar');
            $table->enum('jenis_pembayaran', ['Registrasi', 'Pembelian Instrumen', 'SPP Bulanan']);
            $table->integer('nominal');
            $table->enum('metode_pembayaran', ['Cash', 'QRIS', 'Transfer']);
            $table->enum('status_verifikasi', ['Pending', 'Terverifikasi', 'Ditolak'])->default('Pending');
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
