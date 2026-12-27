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
        Schema::create('presensi_staf', function (Blueprint $table) {
            $table->id('id_presensi_staf');
            $table->unsignedBigInteger('id_staf');
            $table->date('tgl_presensi');
            $table->time('waktu_masuk');
            $table->time('waktu_keluar')->nullable();
            $table->string('foto_masuk', 255);
            $table->string('foto_keluar', 255)->nullable();
            $table->string('lokasi_masuk', 100);
            $table->string('lokasi_keluar', 100)->nullable();
            $table->enum('status_kehadiran', ['Hadir', 'Sakit', 'Izin', 'Alpha'])->default('Hadir');
            $table->timestamps();

            $table->foreign('id_staf')->references('id_staf')->on('staf')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensi_stafs');
    }
};
