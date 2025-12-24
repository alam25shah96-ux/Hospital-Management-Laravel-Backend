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
    Schema::create('billings', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('appointment_id')->nullable();
        $table->unsignedBigInteger('patient_id')->nullable();
        $table->unsignedBigInteger('doctor_id')->nullable();

        $table->decimal('subtotal', 10, 2)->default(0);
        $table->decimal('discount', 10, 2)->default(0);
        $table->decimal('tax', 10, 2)->default(0);
        $table->decimal('total_amount', 10, 2)->default(0);

        $table->enum('payment_status', ['pending', 'paid', 'cancelled'])->default('pending');
        $table->enum('payment_method', ['cash', 'card', 'mobile_banking'])->default('cash');

        $table->timestamps();

        // Foreign Keys
        $table->foreign('appointment_id')->references('id')->on('appointments')->onDelete('set null');
        $table->foreign('patient_id')->references('id')->on('patients')->onDelete('set null');
        $table->foreign('doctor_id')->references('id')->on('doctors')->onDelete('set null');
    });
}

public function down(): void
{
    Schema::dropIfExists('billings');
}


};
