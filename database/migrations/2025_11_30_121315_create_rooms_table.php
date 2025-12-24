<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_number')->unique();    // 101, 102, A-01 etc
            $table->string('type');                     // general, icu, cabin
            $table->integer('bed_capacity');            // how many beds in the room
            $table->integer('available_beds');          // free beds
            $table->decimal('price_per_day', 10, 2);    // room rate
            $table->enum('status', ['available', 'occupied', 'maintenance'])
                ->default('available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
