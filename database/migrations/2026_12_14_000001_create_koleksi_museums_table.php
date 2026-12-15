<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('koleksi_museums', function (Blueprint $table) {
            $table->id();
            $table->string('id_koleksi', 30)->unique();
            $table->string('gambar')->nullable();
            $table->string('nama_koleksi', 150);
            $table->integer('tahun');
            $table->string('kategori', 80);
            $table->string('lokasi_penyimpanan', 150);
            $table->string('asal_koleksi', 150);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('koleksi_museums');
    }
};
