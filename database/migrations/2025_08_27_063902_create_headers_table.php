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
        // Tabel headers
        Schema::create('headers', function (Blueprint $table) {
            $table->id(); // nomor id
            $table->string('judul'); // judul header
            $table->text('deskripsi')->nullable(); // deskripsi
            $table->string('file')->nullable(); // path file/gambar
            $table->timestamps();
        });

        // Tabel heroes
        Schema::create('heroes', function (Blueprint $table) {
            $table->id(); // nomor id
            $table->integer('nomor')->unsigned(); // urutan hero
            $table->string('judul'); // judul hero
            $table->string('file')->nullable(); // path file/gambar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('heroes');
        Schema::dropIfExists('headers');
    }
};
