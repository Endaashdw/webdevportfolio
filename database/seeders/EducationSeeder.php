<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        $educations = [
            ['degree' => 'BS Computer Science', 'school' => 'University of St. La Salle',  'year_range' => '2020 – Present', 'note' => 'currently taking',    'sort_order' => 1],
            ['degree' => 'Unity Certified Associate', 'school' => 'Unity Technologies',             'year_range' => '2023',        'note' => 'Certification','sort_order' => 2],
            ['degree' => 'Tech Assistant',         'school' => 'University of Negros Occidental - Recoletos',                     'year_range' => '2022',        'note' => '',  'sort_order' => 3],
            ['degree' => 'Senior High — STEM',        'school' => 'Colegio San Nicolas de Tolentino - Recoletos', 'year_range' => '2021 – 2022', 'note' => 'With High Honors',  'sort_order' => 4],
        ];
        foreach ($educations as $e) {
            \DB::table('educations')->insert(array_merge($e, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}
