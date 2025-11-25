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
        Schema::create('stalls', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->longText('address');
            $table->enum('status', ['Open', 'Closed'])->default('Open');
            $table->timestamps();
        });

        DB::statement('ALTER TABLE `stalls` ADD `location` POINT NOT NULL AFTER `address`');

        DB::statement('CREATE SPATIAL INDEX `location_spatial_index` ON `stalls`(`location`)');

        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->time('start_time');
            $table->time('finish_time');
            $table->timestamps();
        });

        Schema::create('stall_shift', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stall_id')->constrained('stalls', 'id')->onDelete('cascade');
            $table->foreignId('shift_id')->constrained('shifts', 'id')->onDelete('cascade');
            $table->tinyInteger('number_of_workers');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stalls');
        Schema::dropIfExists('shifts');
        Schema::dropIfExists('stall_shift');
    }
};
