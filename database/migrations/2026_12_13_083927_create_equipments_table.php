<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipments', function (Blueprint $table) {
            $table->id();
            $table->string('id_alat')->unique();
            $table->string('gambar')->nullable();
            $table->string('nama_alat');
            $table->string('jenis');
            $table->enum('kondisi', ['Baik', 'Perbaikan', 'Rusak'])->default('Baik');
            $table->string('lokasi');
            $table->date('terakhir_pengecekan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipments');
    }
};