<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Wisata Alam'],
            ['name' => 'Wisata Budaya'],
            ['name' => 'Wisata Edukasi'],
            ['name' => 'Wisata Hiburan'],
            ['name' => 'Wisata Religi'],
            ['name' => 'Wisata Kuliner'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate([
                'name' => $category['name'],
            ]);
        }
    }
}