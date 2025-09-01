<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::table('profil', function (Blueprint $table) {
            if (!Schema::hasColumn('profil', 'gambar')) {
                $table->string('gambar')->nullable()->after('deskripsi');
            }
        });
    }

    /**
     * Rollback migrasi.
     */
    public function down(): void
    {
        Schema::table('profil', function (Blueprint $table) {
            if (Schema::hasColumn('profil', 'gambar')) {
                $table->dropColumn('gambar');
            }
        });
    }
};
