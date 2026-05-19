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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            $table->string('appointment_no');
            $table->bigInteger('department_id');
            $table->bigInteger('doctor_id');

            $table->string('patient_name');
            $table->string('phone');
            $table->integer('age');
            $table->text('address')->nullable();

            $table->date('appointment_date');
            $table->string('time_slot');

            $table->string('token_no')->nullable();

            $table->decimal('amount', 10, 2);

            $table->enum('payment_status', ['pending', 'paid', 'cancelled'])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
