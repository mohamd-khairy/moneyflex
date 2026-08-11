<?php

namespace Tests\Feature;

use App\Enums\ServiceStatus;
use App\Models\Customer;
use App\Models\Service;
use Database\Seeders\CustomerSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_gives_every_customer_two_services(): void
    {
        $this->seed(CustomerSeeder::class);
        $this->seed(ServiceSeeder::class);

        $this->assertSame(CustomerSeeder::COUNT * ServiceSeeder::PER_CUSTOMER, Service::count());
        $this->assertSame(CustomerSeeder::COUNT, Service::where('status', ServiceStatus::Active)->count());

        Customer::each(function (Customer $customer): void {
            $this->assertSame(ServiceSeeder::PER_CUSTOMER, $customer->services()->count());
        });
    }

    public function test_it_seeds_customers_first_when_the_table_is_empty(): void
    {
        $this->seed(ServiceSeeder::class);

        $this->assertSame(CustomerSeeder::COUNT, Customer::count());
        $this->assertSame(CustomerSeeder::COUNT * ServiceSeeder::PER_CUSTOMER, Service::count());
    }
}
