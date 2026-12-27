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
        Schema::create('presensi_siswa_jurnal', function (Blueprint $table) {
            $table->id('id_presensi_siswa');
            $table->string('id_siswa', 20);
            $table->unsignedBigInteger('id_jadwal');
            $table->unsignedBigInteger('id_staf');
            $table->date('tgl_pertemuan');
            $table->timestamp('waktu_input')->useCurrent();
            $table->enum('status_kehadiran_siswa', ['Hadir', 'Izin', 'Alpha']);
            $table->string('materi_lagu', 150)->nullable();
            $table->text('catatan_progres_belajar')->nullable();
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa')->onDelete('cascade');
            $table->foreign('id_jadwal')->references('id_jadwal')->on('jadwal')->onDelete('cascade');
            $table->foreign('id_staf')->references('id_staf')->on('staf')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensi_siswa_jurnals');
    }
};
