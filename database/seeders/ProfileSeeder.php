<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        \DB::table('profiles')->insert([
            'name'             => 'Leian Togores',
            'title'            => 'Game Developer',
            'bio'              => 'I do not build games, I build <strong> experiences</strong> with background in <strong>Unity and Godot</strong> .',
            'avatar_emoji'     => '',
            'availability_tag' => 'Available for hire',
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);
    }
}