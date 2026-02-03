<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'title' => 'Introduction to Computer Science',
                'author' => 'John Smith',
                'year' => 2022
            ],
            [
                'title' => 'Web Development with Laravel',
                'author' => 'Jane Doe',
                'year' => 2023
            ],
            [
                'title' => 'REST API Design Patterns',
                'author' => 'Robert Johnson',
                'year' => 2021
            ],
            [
                'title' => 'Database Management Systems',
                'author' => 'Maria Garcia',
                'year' => 2020
            ],
            [
                'title' => 'Software Engineering Principles',
                'author' => 'David Wilson',
                'year' => 2023
            ]
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
        
        $this->command->info('✅ 5 sample books seeded successfully!');
    }
}
