<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Services created for each customer.
     */
    public const PER_CUSTOMER = 2;

    /**
     * Seed the services table, giving every customer one active and one
     * pending service.
     */
    public function run(): void
    {
        if (Customer::query()->doesntExist()) {
            $this->call(CustomerSeeder::class);
        }

        Customer::query()->each(function (Customer $customer): void {
            Service::factory()->active()->for($customer)->create();
            Service::factory()->for($customer)->create();
        });
    }
}
