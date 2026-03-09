<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ProfileSeeder::class,
            EngineSeeder::class,
            StatSeeder::class,
            ProfileChipSeeder::class,
            SkillSeeder::class,
            SkillTagSeeder::class,
            ProjectSeeder::class,       // includes is_featured flag
            ExperienceSeeder::class,
            EducationSeeder::class,
            ContactSeeder::class,
        ]);
    }
}
