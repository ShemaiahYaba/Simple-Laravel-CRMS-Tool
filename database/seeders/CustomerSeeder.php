<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Customer;
use App\Models\PainPoint;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::factory()
            ->count(30)
            ->has(Address::factory()->count(rand(1, 3)))
            ->has(PainPoint::factory()->count(rand(1, 5)))
            ->create();
    }
}
