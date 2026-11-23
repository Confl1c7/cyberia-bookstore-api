<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    public function definition(): array
    {
        $faker = fake('ru_RU');
        $price = $faker->randomFloat(2, 250, 3500);
        $hasDiscount = $faker->boolean(30);

        return [
            'author_id' => Author::factory(),
            'title' => rtrim($faker->realText(40), '.'),
            'description' => $faker->realText(400),
            'published_year' => $faker->numberBetween(1950, 2026),
            'price' => $price,
            'old_price' => $hasDiscount ? round($price * $faker->randomFloat(2, 1.15, 1.5), 2) : null,
        ];
    }
}
