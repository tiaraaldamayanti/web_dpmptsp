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
    Schema::create('visitors', function (Blueprint $table) {
        $table->id();
        $table->string('unique_key', 32)->nullable(); // Boleh null, tidak unique
        $table->string('ip', 45)->index(); // Support IPv6
        $table->date('visit_date')->index();
        $table->text('user_agent')->nullable();
        $table->string('page', 255)->nullable()->index();
        $table->integer('visit_count')->default(1); // Track multiple visits same day
        $table->timestamps();
        
        // Composite indexes untuk performance
        $table->index(['visit_date', 'ip']);
        // $table->index(['visit_date', 'unique_key']); // Hapus
    });
}


    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('visitors');
    }
};