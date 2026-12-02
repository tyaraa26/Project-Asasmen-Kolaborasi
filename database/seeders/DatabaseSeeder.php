<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Game;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Daftar kategori game
        $categories = [
            'Horror' => 'Games with horror and supernatural themes.',
            'Adventure' => 'Games focused on exploration and adventure.',
            'Action' => 'Games with action and exciting gameplay.',
            'Puzzle' => 'Games focused on solving puzzles and challenges.',
            'RPG' => 'Role-playing games with characters and stories.',
            'Simulation' => 'Games that simulate real-life activities.',
            'Racing' => 'Games focused on racing and speed.',
            'Platformer' => 'Games focused on jumping and navigating platforms.',
            'Strategy' => 'Games focused on planning and tactics.',
            'Casual' => 'Simple and relaxing games.',
            'Sports' => 'Games based on sports activities.',
        ];

        // Membuat kategori jika belum tersedia
        foreach ($categories as $name => $description) {
            Category::firstOrCreate(
                ['name' => $name],
                ['description' => $description]
            );
        }

        // Mengambil kategori Horror
        $horror = Category::where('name', 'Horror')->first();

        // Memastikan DUSAT-OUT tersedia
        Game::firstOrCreate(
            ['title' => 'DUSAT-OUT'],
            [
                'category_id' => $horror->id,
                'developer' => 'Group 3',
                'description' => 'A horror puzzle and exploration game about Sinta, a student trapped in her school at night. She must explore the school, solve puzzles, and find a way to escape.',
                'image' => null,
                'game_link' => null,
                'platform' => 'PC',
            ]
        );
    }
}