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
        Schema::create('meal_times', function (Blueprint $table) {
            $table->id();
            $table->string('level')->unique(); // e.g. "100", "200", etc.
            $table->string('breakfast')->nullable(); // e.g. "07:00 - 07:40"
            $table->string('lunch')->nullable();     // e.g. "12:00 - 12:40"
            $table->string('dinner')->nullable();    // e.g. "18:00 - 18:40"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meal_times');
    }
};
