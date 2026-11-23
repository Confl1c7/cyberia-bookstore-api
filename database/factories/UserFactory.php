<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'email' => fake('ru_RU')->unique()->safeEmail(),
            'phone' => fake('ru_RU')->unique()->e164PhoneNumber(),
            'first_name' => fake('ru_RU')->firstName(),
            'last_name' => fake('ru_RU')->lastName(),
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ];
    }
}
