<?php

// use Illuminate\Database\Migrations\Migration;
// use Illuminate\Database\Schema\Blueprint;
// use Illuminate\Support\Facades\Schema;

// return new class extends Migration
// {
//     /**
//      * Run the migrations.
//      */
//     public function up(): void
//     {
//         Schema::create('pendaftaran', function (Blueprint $table) {
//             $table->string('id_pendaftaran', 20)->primary();
//             $table->unsignedBigInteger('id_instrumen');
//             $table->string('nama_lengkap', 100);
//             $table->string('nama_panggilan', 50);
//             $table->text('alamat');
//             $table->string('no_hp_siswa', 15);
//             $table->string('tempat_lahir', 50);
//             $table->date('tgl_lahir');
//             $table->string('nama_sekolah', 100)->nullable();
//             $table->integer('umur');
//             $table->string('nama_orang_tua', 100);
//             $table->string('pekerjaan_orang_tua', 100)->nullable();
//             $table->enum('status_pendaftaran', ['Pending', 'Diterima', 'Ditolak'])->default('Pending');
//             $table->timestamps();

//             $table->foreign('id_instrumen')->references('id_instrumen')->on('instrumen')->onDelete('restrict');
//         });
//     }

//     /**
//      * Reverse the migrations.
//      */
//     public function down(): void
//     {
//         Schema::dropIfExists('pendaftaran');
//     }
// };

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->string('id_pendaftaran', 20)->primary();
            $table->unsignedBigInteger('id_instrumen_1');
            $table->unsignedBigInteger('id_instrumen_2')->nullable(); // Pilihan kedua (opsional)
            $table->string('nama_lengkap', 100);
            $table->string('nama_panggilan', 50);
            $table->text('alamat');
            $table->string('no_hp_siswa', 15);
            $table->string('tempat_lahir', 50);
            $table->date('tgl_lahir');
            $table->string('nama_sekolah', 100)->nullable();
            $table->integer('umur');
            $table->string('nama_orang_tua', 100);
            $table->string('pekerjaan_orang_tua', 100)->nullable();
            $table->enum('status_pendaftaran', ['Pending', 'Trial Terjadwal', 'Diterima', 'Ditolak'])->default('Pending');
            $table->timestamps();

            // Relasi ke tabel instrumen
            $table->foreign('id_instrumen_1')->references('id_instrumen')->on('instrumen')->onDelete('restrict');
            $table->foreign('id_instrumen_2')->references('id_instrumen')->on('instrumen')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};