<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'genre' => 'Programming',
                'published_year' => 2008,
                'price' => 39.99,
            ],
            [
                'title' => 'The Pragmatic Programmer',
                'author' => 'Andrew Hunt & David Thomas',
                'isbn' => '9780135957059',
                'genre' => 'Programming',
                'published_year' => 2019,
                'price' => 49.99,
            ],
            [
                'title' => 'Designing Data-Intensive Applications',
                'author' => 'Martin Kleppmann',
                'isbn' => '9781449373320',
                'genre' => 'Software Architecture',
                'published_year' => 2017,
                'price' => 45.50,
            ],
            [
                'title' => 'Dune',
                'author' => 'Frank Herbert',
                'isbn' => '9780441172719',
                'genre' => 'Science Fiction',
                'published_year' => 1965,
                'price' => 18.99,
            ],
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'isbn' => '9780735211292',
                'genre' => 'Self-Help',
                'published_year' => 2018,
                'price' => 24.00,
            ],
            [
                'title' => 'Refactoring',
                'author' => 'Martin Fowler',
                'isbn' => '9780134757599',
                'genre' => 'Programming',
                'published_year' => 2018,
                'price' => 54.99,
            ],
        ];

        foreach ($books as $book) {
            Book::query()->updateOrCreate(
                ['isbn' => $book['isbn']],
                $book,
            );
        }
    }
}
