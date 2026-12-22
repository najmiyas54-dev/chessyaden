<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Card;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        Post::truncate();
        Card::truncate();

        Post::insert([
            ['tag' => 'Raden Zeinar Adyaksa.', 'title' => 'JUST RADEN BEING RADEN.', 'description' => "Not the most expressive guy, but he's actually a pretty good person to have around. 🎸", 'meta' => 'Jay Park / Park jongseong', 'image' => null, 'order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['tag' => 'Raden & Chessy.', 'title' => 'Where Their Stories Meet.', 'description' => "Not always on the same page, but we're still writing the same story.", 'meta' => 'Jay & Minji', 'image' => null, 'order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['tag' => 'Jevanya Chessy Laurent.', 'title' => 'JUST CHESSY BEING CHESSY.', 'description' => 'Weird in her own way, loud with her thoughts, and silly without even trying. 🎤', 'meta' => 'Kim Minji', 'image' => null, 'order' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);

        Card::insert([
            ['icon' => '🎸', 'title' => 'Raden.', 'subtitle' => 'The guy with his own little world.', 'order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['icon' => '🎤', 'title' => 'Chessy.', 'subtitle' => 'A little weird, a little silly.', 'order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['icon' => '📸', 'title' => 'Memoris', 'subtitle' => 'Just our photos.', 'order' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
