<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        \DB::table('contacts')->insert([
            'availability_note' => 'Open to game dev roles, collaborations, jam teams, and freelance projects. Reach me directly through any channel below.',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $channels = [
            ['label' => 'Email',    'icon_class' => 'fas fa-envelope',       'value' => 'lianres@gmail.com',              'sort_order' => 1],
            ['label' => 'Phone',    'icon_class' => 'fas fa-phone',           'value' => '+63 9491000580',              'sort_order' => 2],
            ['label' => 'Location', 'icon_class' => 'fas fa-map-marker-alt', 'value' => 'Talisay City, Philippines',     'sort_order' => 3],
            ['label' => 'GitHub',   'icon_class' => 'fab fa-github',          'value' => 'github.com/our0boros',      'sort_order' => 4],
            ['label' => 'itch.io',  'icon_class' => 'fab fa-itch-io',         'value' => 'endaashdw.itch.io',              'sort_order' => 5],
            ['label' => 'LinkedIn', 'icon_class' => 'fab fa-linkedin',        'value' => 'linkedin.com/in/leian.togores','sort_order' => 6],
        ];
        foreach ($channels as $c) {
            \DB::table('contact_channels')->insert(array_merge($c, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}
