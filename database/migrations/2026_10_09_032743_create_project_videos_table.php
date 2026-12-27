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
        Schema::create('project_video', function (Blueprint $table) {
            $table->id('id_project');
            $table->string('id_siswa', 20);
            $table->unsignedBigInteger('id_staf');
            $table->string('judul_lagu', 100);
            $table->date('tgl_pengajuan');
            $table->enum('status_project', ['Pending', 'Recording', 'Editing', 'Selesai'])->default('Pending');
            $table->string('link_video', 255)->nullable(); // Nullable agar bisa diisi belakangan
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa')->onDelete('cascade');
            $table->foreign('id_staf')->references('id_staf')->on('staf')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_videos');
    }
};
