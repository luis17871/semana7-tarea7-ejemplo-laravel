<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Post::factory()->create([
            'title' => 'Primer post',
            'body'  => 'Contenido de ejemplo',
        ]);

        \App\Models\Post::factory(9)->create();
    }
}
