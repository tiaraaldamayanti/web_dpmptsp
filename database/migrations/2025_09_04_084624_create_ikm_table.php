<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ikm', function (Blueprint $table) {
            $table->id();
            $table->year('tahun'); // tahun IKM
            $table->decimal('nilai', 5, 2); // nilai IKM, contoh 88.75
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ikm');
    }
};
