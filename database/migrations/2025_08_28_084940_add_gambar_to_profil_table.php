<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('profil', function (Blueprint $table) {
        $table->string('gambar')->nullable()->after('nama'); // sesuaikan posisi setelah kolom 'nama'
    });
}

public function down()
{
    Schema::table('profil', function (Blueprint $table) {
        $table->dropColumn('gambar');
    });
}

};
