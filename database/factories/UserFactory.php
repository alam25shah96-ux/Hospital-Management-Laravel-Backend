<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'photo' => null,
            'role_id' => $this->faker->numberBetween(1, 3),  
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('password'), // default password
            'phone' => $this->faker->phoneNumber(),
        ];
    }
}
