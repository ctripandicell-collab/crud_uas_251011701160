<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hewan', function (Blueprint $table) {
            $table->id('id_hewan');               // ID Hewan
            $table->string('gambar')->nullable(); // Gambar
            $table->string('nama_hewan');         // Nama Hewan
            $table->string('jenis');              // Jenis
            $table->unsignedSmallInteger('usia'); // Usia (tahun)
            $table->string('pemilik');            // Pemilik
            $table->string('ras_spesies');        // Ras/Spesies
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hewan');
    }
};
