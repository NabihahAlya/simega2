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

        Schema::create('employee_shift_availibility', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stall_shift')->constrained('stall_shift', 'id');
            $table->foreignId('employee_id')->constrained('employees', 'id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stall_availability');
        Schema::dropIfExists('employee_shift_availibility');
    }
};
