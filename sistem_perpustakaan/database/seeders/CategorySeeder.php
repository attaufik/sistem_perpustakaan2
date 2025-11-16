<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiksi'],
            ['name' => 'Non-Fiksi'],
            ['name' => 'Teknologi'],
            ['name' => 'Sains'],
            ['name' => 'Sejarah'],
            ['name' => 'Pendidikan'],
            ['name' => 'Kesehatan'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate($category);
        }
    }
}
