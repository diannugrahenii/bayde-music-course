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
        Schema::create('siswa', function (Blueprint $table) {
            $table->string('id_siswa', 20)->primary();
            $table->string('id_pendaftaran', 20);
            $table->unsignedBigInteger('id_instrumen');
            $table->string('nama_lengkap', 100);
            $table->string('nama_panggilan', 30);
            $table->decimal('tarif_spp_bulanan', 10, 2);
            $table->enum('status_keaktifan', ['Aktif', 'Cuti', 'Nonaktif'])->default('Aktif');
            $table->timestamps();

            $table->foreign('id_pendaftaran')->references('id_pendaftaran')->on('pendaftaran')->onDelete('cascade');
            $table->foreign('id_instrumen')->references('id_instrumen')->on('instrumen')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
