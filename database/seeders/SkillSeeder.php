<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            // Game Development
            ['category' => 'Game Development', 'icon' => '🎮', 'name' => 'Unity (C#)',           'percentage' => 90, 'is_dim' => false, 'sort_order' => 1],
            ['category' => 'Game Development', 'icon' => '🎮', 'name' => 'Godot 4 (GDScript)',   'percentage' => 85, 'is_dim' => true,  'sort_order' => 2],
            ['category' => 'Game Development', 'icon' => '🎮', 'name' => 'Game Design / UX',     'percentage' => 80, 'is_dim' => false, 'sort_order' => 3],
            ['category' => 'Game Development', 'icon' => '🎮', 'name' => 'AI & Physics Systems', 'percentage' => 75, 'is_dim' => true,  'sort_order' => 4],
            ['category' => 'Game Development', 'icon' => '🎮', 'name' => 'Mobile Optimization',  'percentage' => 78, 'is_dim' => false, 'sort_order' => 5],
            // Web Backend
            ['category' => 'Web Backend', 'icon' => '🌐', 'name' => 'PHP / Laravel',      'percentage' => 82, 'is_dim' => false, 'sort_order' => 1],
            ['category' => 'Web Backend', 'icon' => '🌐', 'name' => 'Eloquent ORM',       'percentage' => 80, 'is_dim' => true,  'sort_order' => 2],
            ['category' => 'Web Backend', 'icon' => '🌐', 'name' => 'MySQL / Migrations', 'percentage' => 78, 'is_dim' => false, 'sort_order' => 3],
            ['category' => 'Web Backend', 'icon' => '🌐', 'name' => 'Blade Templates',    'percentage' => 84, 'is_dim' => false, 'sort_order' => 4],
            // Tools & Frontend
            ['category' => 'Tools & Frontend', 'icon' => '🛠', 'name' => 'HTML / CSS / Bootstrap', 'percentage' => 88, 'is_dim' => false, 'sort_order' => 1],
            ['category' => 'Tools & Frontend', 'icon' => '🛠', 'name' => 'JavaScript',             'percentage' => 74, 'is_dim' => true,  'sort_order' => 2],
            ['category' => 'Tools & Frontend', 'icon' => '🛠', 'name' => 'Git / GitHub',           'percentage' => 86, 'is_dim' => false, 'sort_order' => 3],
            ['category' => 'Tools & Frontend', 'icon' => '🛠', 'name' => 'Shader Graph',           'percentage' => 70, 'is_dim' => true,  'sort_order' => 4],
            ['category' => 'Tools & Frontend', 'icon' => '🛠', 'name' => 'Figma / UI Design',      'percentage' => 72, 'is_dim' => false, 'sort_order' => 5],
        ];
        foreach ($skills as $s) {
            \DB::table('skills')->insert(array_merge($s, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}
