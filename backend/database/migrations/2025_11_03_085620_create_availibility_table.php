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
        Schema::create('stall_availability', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stall_shift_id')->constrained('stall_shift', 'id')->onDelete('cascade');
            $table->enum('day', ["senin", "selasa", "rabu", "kamis", "jumat", "sabtu", "minggu"]);
            $table->timestamps();
        });

        Schema::create('employee_shift_availibility', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stall_availibility_id')->constrained('stall_availability', 'id');
            $table->foreignId('employee_id')->constrained('employees', 'id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('availability_store');
        Schema::dropIfExists('employee_shift_availibility');
    }
};
