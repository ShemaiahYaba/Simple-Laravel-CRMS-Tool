<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class PainPointFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'pain_point' => fake()->sentence(12),
            'interaction_date' => fake()->dateTimeBetween('-6 months', 'now'),
            'notes' => fake()->optional(0.7)->paragraph(),
        ];
    }
}
