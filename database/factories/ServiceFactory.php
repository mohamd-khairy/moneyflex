<?php

namespace Database\Factories;

use App\Enums\ServiceStatus;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'name' => fake()->randomElement([
                'Personal Loan',
                'Savings Plan',
                'Payroll Processing',
                'Invoice Financing',
                'Wealth Advisory',
                'Insurance Bundle',
                'Currency Exchange',
                'Business Account',
            ]),
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 100, 10000),
            'status' => ServiceStatus::Pending,
            'starts_at' => fake()->dateTimeBetween('-1 year', '+1 month')->format('Y-m-d'),
            'ends_at' => null,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => ['status' => ServiceStatus::Active]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => ['status' => ServiceStatus::Completed]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => ['status' => ServiceStatus::Cancelled]);
    }
}
