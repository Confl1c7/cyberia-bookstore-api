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
}
