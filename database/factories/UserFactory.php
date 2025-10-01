<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'), // стандартный пароль
            'remember_token' => Str::random(10),
            'timezone' => $this->faker->timezone,
        ];
    }

    public function unverified()
    {
        return $this->state(fn () => [
            'email_verified_at' => null,
        ]);
    }
}
