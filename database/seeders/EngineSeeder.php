<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
class EngineSeeder extends Seeder
{
    public function run(): void
    {
        $engines = [
            ['name' => 'Unity 2022', 'pip_color' => '#ffffff', 'sort_order' => 1],
            ['name' => 'Godot 4',    'pip_color' => '#478cbf', 'sort_order' => 2],
            ['name' => 'Laravel 10', 'pip_color' => '#ff4444', 'sort_order' => 3],
        ];
        foreach ($engines as $e) {
            \DB::table('engines')->insert(array_merge($e, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}
