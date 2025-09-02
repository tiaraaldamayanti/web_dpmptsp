<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('medsos', function (Blueprint $table) {
            $table->id();
            $table->string('tipe'); // Nama platform, contoh: Instagram
            $table->string('link'); // URL ke media sosial
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medsos');
    }
};
