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
        Schema::table('meal_times', function (Blueprint $table) {
            // $table->dropUnique(['level']);
            $table->dropColumn([
                'breakfast',
                'lunch',
                'dinner',
                'level',
            ]);
            $table->enum('meal_type', ['breakfast', 'lunch', 'dinner'])->after('id');
            $table->string('time_range')->nullable()->after('meal_type');
            $table->bigInteger('number_of_students')->after('time_range');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('meal_times', function (Blueprint $table) {
            $table->string('level')->unique()->after('id');
            $table->string('breakfast')->nullable()->after('level');
            $table->string('lunch')->nullable()->after('breakfast');
            $table->string('dinner')->nullable()->after('lunch');
            $table->dropColumn(['meal_type', 'time_range','number_of_students']);
        });
    }
};
