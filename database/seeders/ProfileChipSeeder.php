<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfileChipSeeder extends Seeder
{
    public function run(): void
    {
        $chips = [
            ['icon' => '', 'key' => 'primary_engine', 'value' => 'Unity Engine',       'sort_order' => 1],
            ['icon' => '', 'key' => 'alt_engine',     'value' => 'Godot',              'sort_order' => 2],
            ['icon' => '', 'key' => 'web_backend',    'value' => 'Laravel + MySQL',      'sort_order' => 3],
            ['icon' => '', 'key' => 'location',       'value' => 'Talisay City, PH',     'sort_order' => 4],
        ];
        foreach ($chips as $c) {
            \DB::table('profile_chips')->insert(array_merge($c, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}