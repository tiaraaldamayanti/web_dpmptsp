<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVisitorsTable extends Migration
{
    public function up()
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45);
            $table->date('visit_date');
            $table->string('user_agent')->nullable();
            $table->string('page', 255)->nullable();
            $table->timestamps();
            
            $table->unique(['ip', 'visit_date']); // Prevent duplicate per day
            $table->index('visit_date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('visitors');
    }
}