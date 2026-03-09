<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        $experiences = [
            ['role' => 'Game Development Lead', 'organization' => 'Google Developer Groups on Campus - USLS', 'year_start' => '2024', 'year_end' => 'Present', 'description' => 'Led development of games featured in official university publication, and successful booth mini-games in a short time span.', 'sort_order' => 1],
            ['role' => 'Department of Public Relations Officer',        'organization' => 'Computer Science Society',    'year_start' => '2025', 'year_end' => 'Present',    'description' => 'Assisted in college publication materials.', 'sort_order' => 2],
            ['role' => 'Freelance Developer',    'organization' => 'Self-Employed',      'year_start' => '2023', 'year_end' => 'Present',    'description' => 'Built games for local game jams.', 'sort_order' => 3],
        ];
        foreach ($experiences as $e) {
            \DB::table('experiences')->insert(array_merge($e, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}

