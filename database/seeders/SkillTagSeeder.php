<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SkillTagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['group_title' => 'Unity Toolkit',  'tag' => 'Physics 2D / 3D',      'sort_order' => 1],
            ['group_title' => 'Unity Toolkit',  'tag' => 'Animator & Timeline',   'sort_order' => 2],
            ['group_title' => 'Unity Toolkit',  'tag' => 'NavMesh AI',            'sort_order' => 3],
            ['group_title' => 'Unity Toolkit',  'tag' => 'Shader Graph',          'sort_order' => 4],
            ['group_title' => 'Unity Toolkit',  'tag' => 'UI Toolkit',            'sort_order' => 5],
            ['group_title' => 'Unity Toolkit',  'tag' => 'ScriptableObjects',     'sort_order' => 6],
            ['group_title' => 'Unity Toolkit',  'tag' => 'New Input System',      'sort_order' => 7],
            ['group_title' => 'Unity Toolkit',  'tag' => 'Cinemachine',           'sort_order' => 8],
            ['group_title' => 'Unity Toolkit',  'tag' => 'Addressables',          'sort_order' => 9],
            ['group_title' => 'Unity Toolkit',  'tag' => 'Unity Services',        'sort_order' => 10],
            ['group_title' => 'Godot 4 Toolkit','tag' => 'GDScript / C#',        'sort_order' => 1],
            ['group_title' => 'Godot 4 Toolkit','tag' => 'Signals & Groups',      'sort_order' => 2],
            ['group_title' => 'Godot 4 Toolkit','tag' => 'TileMap / TileSet',     'sort_order' => 3],
            ['group_title' => 'Godot 4 Toolkit','tag' => 'Visual Shaders',        'sort_order' => 4],
            ['group_title' => 'Godot 4 Toolkit','tag' => 'CharacterBody2D',       'sort_order' => 5],
            ['group_title' => 'Godot 4 Toolkit','tag' => 'AnimationPlayer',       'sort_order' => 6],
            ['group_title' => 'Godot 4 Toolkit','tag' => 'Scene System',          'sort_order' => 7],
            ['group_title' => 'Godot 4 Toolkit','tag' => 'Autoload Singletons',   'sort_order' => 8],
            ['group_title' => 'Godot 4 Toolkit','tag' => 'JSON Save / Load',      'sort_order' => 9],
            ['group_title' => 'Godot 4 Toolkit','tag' => 'CanvasModulate',        'sort_order' => 10],
        ];
        foreach ($tags as $t) {
            \DB::table('skill_tags')->insert(array_merge($t, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}
