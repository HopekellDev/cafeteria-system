<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MealTimeSeeder extends Seeder
{
    public function run(): void
    {
        $mealTimes = [
            [
                'level' => '100',
                'breakfast' => '7:00 AM - 7:20 AM',
                'lunch'     => '12:00 PM - 12:20 PM',
                'dinner'    => '6:00 PM - 6:20 PM',
            ],
            [
                'level' => '200',
                'breakfast' => '7:20 AM - 7:40 AM',
                'lunch'     => '12:20 PM - 12:40 PM',
                'dinner'    => '6:20 PM - 6:40 PM',
            ],
            [
                'level' => '300',
                'breakfast' => '7:40 AM - 8:00 AM',
                'lunch'     => '12:40 PM - 1:00 PM',
                'dinner'    => '6:40 PM - 7:00 PM',
            ],
            [
                'level' => '400',
                'breakfast' => '8:00 AM - 8:20 AM',
                'lunch'     => '1:00 PM - 1:20 PM',
                'dinner'    => '7:00 PM - 7:20 PM',
            ],
            [
                'level' => '500',
                'breakfast' => '8:20 AM - 8:40 AM',
                'lunch'     => '1:20 PM - 1:40 PM',
                'dinner'    => '7:20 PM - 7:40 PM',
            ],
            [
                'level' => '600',
                'breakfast' => '8:40 AM - 9:00 AM',
                'lunch'     => '1:40 PM - 2:00 PM',
                'dinner'    => '7:40 PM - 8:00 PM',
            ],
        ];

        DB::table('meal_times')->insert($mealTimes);
    }
}
