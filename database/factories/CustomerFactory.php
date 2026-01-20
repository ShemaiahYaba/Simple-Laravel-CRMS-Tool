<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    public function definition(): array
    {
        $category = fake()->randomElement(['business', 'individual']);

        return [
            'name' => fake()->name(),
            'business_name' => $category === 'business' ? fake()->company() : null,
            'email' => fake()->optional(0.8)->safeEmail(),
            'phone' => fake()->optional(0.7)->phoneNumber(),
            'category' => $category,
            'type' => fake()->randomElement(['client', 'lead']),
        ];
    }

    public function business(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => 'business',
            'business_name' => fake()->company(),
        ]);
    }

    public function individual(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => 'individual',
            'business_name' => null,
        ]);
    }

    public function client(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'client',
        ]);
    }

    public function lead(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'lead',
        ]);
    }
}
