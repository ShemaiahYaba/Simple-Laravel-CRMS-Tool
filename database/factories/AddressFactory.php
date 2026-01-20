<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class AddressFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'address' => fake()->address(),
            'label' => fake()->optional(0.6)->randomElement(['Headquarters', 'Branch Office', 'Warehouse', 'Billing']),
        ];
    }
}
