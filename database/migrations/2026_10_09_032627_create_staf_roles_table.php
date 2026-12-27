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
        Schema::create('staf_role', function (Blueprint $table) {
            $table->unsignedBigInteger('id_staf');
            $table->unsignedBigInteger('id_role');
            $table->timestamp('tgl_diberikan')->useCurrent();

            $table->primary(['id_staf', 'id_role']);
            $table->foreign('id_staf')->references('id_staf')->on('staf')->onDelete('cascade');
            $table->foreign('id_role')->references('id_role')->on('role')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staf_roles');
    }
};
