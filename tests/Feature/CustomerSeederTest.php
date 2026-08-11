<?php

namespace Tests\Feature;

use App\Enums\CustomerStatus;
use App\Models\Customer;
use Database\Seeders\CustomerSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_seeds_ten_customers(): void
    {
        $this->seed(CustomerSeeder::class);

        $this->assertSame(10, Customer::count());
        $this->assertSame(2, Customer::where('status', CustomerStatus::Inactive)->count());
        $this->assertSame(10, Customer::distinct()->count('email'));
    }
}
