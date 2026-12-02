<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'isbn' => fake()->unique()->isbn13(),
            'genre' => fake()->randomElement(['Fiction', 'Science Fiction', 'Programming', 'History', 'Biography', 'Philosophy']),
            'published_year' => (int) fake()->year(),
            'price' => fake()->randomFloat(2, 9.99, 59.99),
        ];
    }
}
