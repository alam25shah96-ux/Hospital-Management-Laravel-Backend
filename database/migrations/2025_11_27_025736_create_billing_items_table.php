<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   

public function up(): void
{
    Schema::create('billing_items', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('billing_id');
        $table->string('item_name');
        $table->enum('item_type', ['doctor_fee', 'lab_test', 'medicine', 'other']);
        $table->integer('quantity')->default(1);
        $table->decimal('price', 10, 2);
        $table->decimal('total', 10, 2);

        $table->timestamps();

        // FK
        $table->foreign('billing_id')->references('id')->on('billings')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('billing_items'); 
}
};
