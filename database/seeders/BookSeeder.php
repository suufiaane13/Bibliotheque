<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        if (!$user) {
            return;
        }

        $categories = Category::all();
        if ($categories->isEmpty()) {
            return;
        }

        $books = [
            [
                'title' => 'Le Seigneur des Anneaux',
                'author' => 'J.R.R. Tolkien',
                'description' => 'Une épopée fantastique dans la Terre du Milieu.',
                'publication_date' => '1954-07-29',
                'status' => 'lu',
                'category_id' => $categories->where('name', 'Fantasy')->first()?->id,
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'description' => 'Un manuel de savoir-faire en programmation.',
                'publication_date' => '2008-08-11',
                'status' => 'en_cours',
                'category_id' => $categories->where('name', 'Informatique')->first()?->id,
            ],
            [
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'description' => 'Une brève histoire de l\'humanité.',
                'publication_date' => '2011-01-01',
                'status' => 'non_lu',
                'category_id' => $categories->where('name', 'Histoire')->first()?->id,
            ],
        ];

        foreach ($books as $bookData) {
            Book::firstOrCreate(
                [
                    'title' => $bookData['title'],
                    'user_id' => $user->id,
                ],
                array_merge($bookData, [
                    'user_id' => $user->id,
                ])
            );
        }
    }
}
