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
        Schema::create('activity_logs', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('admin_id');
    $table->string('action'); // create, update, delete
    $table->string('model'); // misalnya: Pengumuman
    $table->unsignedBigInteger('model_id'); // id pengumuman
    $table->text('description')->nullable(); // keterangan
    $table->timestamps();

    $table->foreign('admin_id')->references('id')->on('admins')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
