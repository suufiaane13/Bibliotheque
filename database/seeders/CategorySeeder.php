<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Roman',
            'Science',
            'Informatique',
            'Histoire',
            'Biographie',
            'Fantasy',
            'Science-Fiction',
            'Thriller',
            'Philosophie',
            'Développement personnel',
        ];

        foreach ($categories as $categoryName) {
            Category::firstOrCreate([
                'name' => $categoryName,
            ]);
        }
    }
}
