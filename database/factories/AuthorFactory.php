<?php

namespace Database\Factories;

use App\Models\Author;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Author>
 */
class AuthorFactory extends Factory
{
    public function definition(): array
    {
        $faker = fake('ru_RU');
        $isMale = $faker->boolean();
        $gender = $isMale ? 'male' : 'female';

        return [
            'last_name' => $faker->lastName($gender),
            'first_name' => $faker->firstName($gender),
            'middle_name' => $faker->boolean(75) ? $faker->middleName($gender) : null,
            'birth_date' => $faker->dateTimeBetween('-90 years', '-25 years')->format('Y-m-d'),
            'biography' => $faker->realText(300),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Author $author): void {
            $tempPath = tempnam(sys_get_temp_dir(), 'author_') . '.png';
            $png = base64_decode(
                'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='
            );

            if ($png !== false) {
                file_put_contents($tempPath, $png);

                $author->addMedia($tempPath)
                    ->usingFileName("author-{$author->id}.png")
                    ->toMediaCollection('avatar');
            }
        });
    }
}
