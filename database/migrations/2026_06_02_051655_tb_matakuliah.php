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
        Schema::create('tb_matakuliah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_dosen')->references('id')->on('tb_dosen');
            $table->foreignId('id_prodi')->references('id')->on('tb_prodi');
            $table->string('kode_matakuliah');
            $table->string('nama_matakuliah');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_matakuliah');
    }
};
