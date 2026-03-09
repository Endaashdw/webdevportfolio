<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatSeeder extends Seeder
{
    public function run(): void
    {
        $stats = [
            ['value' => '3+', 'label' => 'Years dev',      'sort_order' => 1],
            ['value' => '10+','label' => 'Games shipped',   'sort_order' => 2],
            ['value' => '2',  'label' => 'Engines',         'sort_order' => 3],
            ['value' => 'C#', 'label' => 'Primary lang',    'sort_order' => 4],
        ];
        foreach ($stats as $s) {
            \DB::table('stats')->insert(array_merge($s, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}
