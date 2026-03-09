<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title'       => 'Gambling Mentality',
                'icon'        => '/images/gamblingicon.png',
                'description' => 'A short game about the psychology of gambling, featuring dynamic odds, a custom shader-driven slot machine effect, and a probabilistic hint system to subtly guide player choices.',
                'engine_tag'  => 'Unity · C# · 2024',
                'thumb_class' => 'thumb-1',
                'tags'        => json_encode(['Unity 2022', 'C#', 'NavMesh']),
                'is_featured' => true,
                'sort_order'  => 1,
            ],
            [
                'title'       => 'The Moon is Watching',
                'icon'        => '',
                'description' => 'A short horror game where the moon turns evil. Features include a custom shader for eerie lighting effects, a dynamic music system that reacts to player actions.',
                'engine_tag'  => 'Unity · Laravel · MySQL · 2023',
                'thumb_class' => 'thumb-3',
                'tags'        => json_encode(['Unity']),
                'is_featured' => true,
                'sort_order'  => 2,
            ],
            [
                'title'       => 'Verdant Hollow',
                'icon'        => '',
                'description' => '2D platformer with hand-crafted pixel art levels, dynamic lighting via CanvasModulate, and a signal-driven dialogue system.',
                'engine_tag'  => 'Godot 4 · GDScript · 2024',
                'thumb_class' => 'thumb-2',
                'tags'        => json_encode(['Godot 4', 'GDScript', 'TileMap', 'Signals']),
                'is_featured' => false,
                'sort_order'  => 3,
            ],
            [
                'title'       => 'Hexcell Puzzle',
                'icon'        => '',
                'description' => 'Logic puzzle game with 50+ handcrafted levels, JSON-based save/load, and a custom in-engine level editor shipped as a standalone scene.',
                'engine_tag'  => 'Godot 4 · C# · 2023',
                'thumb_class' => 'thumb-4',
                'tags'        => json_encode(['Godot 4', 'C#', 'JSON Save', 'Level Editor']),
                'is_featured' => false,
                'sort_order'  => 4,
            ],
        ];
        foreach ($projects as $p) {
            \DB::table('projects')->insert(array_merge($p, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}