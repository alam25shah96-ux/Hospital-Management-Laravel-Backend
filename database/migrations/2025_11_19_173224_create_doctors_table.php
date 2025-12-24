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
    Schema::create('doctors', function (Blueprint $table) {
        $table->id();
        $table->string('image')->nullable();
        $table->string('name');
        $table->string('specialization');
        $table->decimal('visit_fee', 10, 2)->default(0);
        $table->unsignedInteger('floor')->nullable();
        $table->unsignedInteger('room_no')->nullable();
        $table->string('shift')->nullable();
        $table->string('visit_time')->nullable();
        $table->string('off_day')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
