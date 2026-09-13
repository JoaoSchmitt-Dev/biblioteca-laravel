<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Author;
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
            'titulo_livro' => fake()->sentence(3),
            'categoria' => fake()->word(),
            'numero_paginas' => fake()->numberBetween(50, 1000),

            'author_id' => Author::factory(),
        ];
    }
}
