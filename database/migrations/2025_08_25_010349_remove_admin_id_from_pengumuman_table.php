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
    Schema::table('pengumuman', function (Blueprint $table) {
        // Hapus foreign key constraint dulu
        $table->dropForeign(['admin_id']);

        // Baru hapus kolomnya
        $table->dropColumn('admin_id');
    });
}

public function down()
{
    Schema::table('pengumuman', function (Blueprint $table) {
        $table->unsignedBigInteger('admin_id')->nullable();

        // Balikin foreign key ke tabel admins (atau admin, sesuai nama tabelmu)
        $table->foreign('admin_id')->references('id')->on('admins')->onDelete('cascade');
    });
}

};
