<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            ['name' => 'News', 'slug' => 'news'],
            ['name' => 'Sport', 'slug' => 'sport'],
            ['name' => 'Movie', 'slug' => 'movie'],
        ]);
    }
}
