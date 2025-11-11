<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;
use App\Models\User;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $courses = [
            'Computer Science',
            'Accounting',
            'Nursing',
            'Economics',
            'Mass Communication',
            'Business Administration',
            'Biochemistry',
            'Microbiology',
        ];

        $levels = ['100', '200', '300', '400'];

        for ($i = 1; $i <= 20; $i++) {
            $matricNo = 'BU/' . $faker->year . '/' . str_pad($i, 3, '0', STR_PAD_LEFT);

            User::create([
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'matric_no' => $matricNo,
                'course' => $faker->randomElement($courses),
                'level' => $faker->randomElement($levels),
                'on_campus' => $faker->boolean(),
                'password' => Hash::make('password'), // same password for demo login
            ]);
        }
    }
}
