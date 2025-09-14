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
    Schema::table('artikel', function (Blueprint $table) {
        // ubah kolom tanggal ke datetime
        $table->dateTime('tanggal')->change();

        // tambah kolom admin tracking
        $table->unsignedBigInteger('created_by')->nullable();
        $table->unsignedBigInteger('updated_by')->nullable();
        $table->unsignedBigInteger('deleted_by')->nullable();

        $table->foreign('created_by')->references('id')->on('admins')->onDelete('set null');
        $table->foreign('updated_by')->references('id')->on('admins')->onDelete('set null');
        $table->foreign('deleted_by')->references('id')->on('admins')->onDelete('set null');

        // tambah kolom slug
        $table->string('slug')->unique()->after('created_by');
    });
}

public function down(): void
{
    Schema::table('artikel', function (Blueprint $table) {
        // rollback tanggal
        $table->date('tanggal')->change();

        // hapus foreign key
        $table->dropForeign(['created_by']);
        $table->dropForeign(['updated_by']);
        $table->dropForeign(['deleted_by']);

        // hapus kolom tracking
        $table->dropColumn(['created_by', 'updated_by', 'deleted_by']);

        // hapus kolom slug
        $table->dropColumn('slug');
    });
}

};
