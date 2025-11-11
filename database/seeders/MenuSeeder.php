<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('menus')->insert([
            [
                'name' => 'Jollof Rice',
                'image' => 'menus/jollof_rice.jpg',
                'description' => 'Classic Nigerian jollof rice served with fried plantain and chicken.',
            ],
            [
                'name' => 'Fried Rice',
                'image' => 'menus/fried_rice.jpg',
                'description' => 'Colorful fried rice with mixed vegetables and grilled chicken.',
            ],
            [
                'name' => 'White Rice & Stew',
                'image' => 'menus/rice_stew.jpg',
                'description' => 'Steamed white rice served with tomato stew and beef.',
            ],
            [
                'name' => 'Beans & Plantain',
                'image' => 'menus/beans_plantain.jpg',
                'description' => 'Soft porridge beans served with fried ripe plantains.',
            ],
            [
                'name' => 'Yam & Egg Sauce',
                'image' => 'menus/yam_egg_sauce.jpg',
                'description' => 'Boiled yam served with spicy egg sauce.',
            ],
            [
                'name' => 'Eba & Egusi Soup',
                'image' => 'menus/eba_egusi.jpg',
                'description' => 'Garri (Eba) with melon seed (Egusi) soup and assorted meat.',
            ],
            [
                'name' => 'Amala & Ewedu',
                'image' => 'menus/amala_ewedu.jpg',
                'description' => 'Yoruba-style Amala with Ewedu and gbegiri soup.',
            ],
            [
                'name' => 'Bread & Egg',
                'image' => 'menus/bread_egg.jpg',
                'description' => 'Toasted bread served with fried egg and tea.',
            ],
            [
                'name' => 'Spaghetti Jollof',
                'image' => 'menus/spaghetti_jollof.jpg',
                'description' => 'Jollof-style spaghetti cooked with pepper sauce and fish.',
            ],
            [
                'name' => 'Pap & Akara',
                'image' => 'menus/pap_akara.jpg',
                'description' => 'Hot pap served with crispy bean cakes (akara).',
            ],
            [
                'name' => 'Moi Moi & Rice',
                'image' => 'menus/moimoi_rice.jpg',
                'description' => 'Steamed bean pudding (Moi Moi) with rice and stew.',
            ],
            [
                'name' => 'Indomie & Egg',
                'image' => 'menus/indomie_egg.jpg',
                'description' => 'Instant noodles with boiled or fried egg.',
            ],
        ]);
    }
}
