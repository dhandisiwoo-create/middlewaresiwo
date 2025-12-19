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
        Schema::create('aktivitas', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // disederhanakan jadi 'nama' biar seragam dengan controller
            $table->text('deskripsi')->nullable(); // boleh kosong
            $table->date('tanggal');
            $table->enum('status', ['Belum Selesai', 'Selesai'])->default('Belum Selesai'); // pakai enum agar jelas
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aktivitas');
    }
};
