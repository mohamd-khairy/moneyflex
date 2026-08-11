<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Number of customers created by this seeder.
     */
    public const COUNT = 10;

    /**
     * How many of them are inactive, so the status filter has something to show.
     */
    public const INACTIVE = 2;

    /**
     * Seed the customers table.
     */
    public function run(): void
    {
        Customer::factory()->count(self::COUNT - self::INACTIVE)->create();

        Customer::factory()->count(self::INACTIVE)->inactive()->create();
    }
}
