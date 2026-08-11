<?php

namespace Tests\Feature\Api\V1;

use App\Models\Customer;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsApiUser();
    }

    /* Create a service for a customer */

    public function test_it_creates_a_service_for_a_customer_from_the_nested_route(): void
    {
        $customer = Customer::factory()->create();

        $this->postJson("/api/v1/customers/{$customer->id}/services", [
            'name' => 'Personal Loan',
            'description' => 'Monthly instalments.',
            'price' => 1500.5,
            'starts_at' => '2026-01-01',
            'ends_at' => '2026-12-31',
        ])->assertCreated()
            ->assertJsonPath('data.customer_id', $customer->id)
            ->assertJsonPath('data.name', 'Personal Loan')
            ->assertJsonPath('data.price', '1500.50')
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.starts_at', '2026-01-01')
            ->assertJsonPath('data.customer.email', $customer->email);

        $this->assertDatabaseHas('services', [
            'customer_id' => $customer->id,
            'name' => 'Personal Loan',
            'status' => 'pending',
        ]);
    }

    public function test_it_creates_a_service_from_the_flat_route_with_a_customer_id(): void
    {
        $customer = Customer::factory()->create();

        $this->postJson('/api/v1/services', [
            'customer_id' => $customer->id,
            'name' => 'Wealth Advisory',
            'price' => 250,
            'status' => 'active',
        ])->assertCreated()
            ->assertJsonPath('data.customer_id', $customer->id)
            ->assertJsonPath('data.status', 'active');
    }

    public function test_the_nested_route_rejects_a_customer_id_in_the_body(): void
    {
        $customer = Customer::factory()->create();
        $other = Customer::factory()->create();

        // Silently ignoring the mismatch would be worse than saying no.
        $this->postJson("/api/v1/customers/{$customer->id}/services", [
            'customer_id' => $other->id,
            'name' => 'Savings Plan',
            'price' => 100,
        ])->assertStatus(422)->assertJsonValidationErrors('customer_id');
    }

    public function test_it_validates_the_create_payload(): void
    {
        $this->postJson('/api/v1/services', [
            'price' => 'free',
            'status' => 'unknown',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['customer_id', 'name', 'price', 'status']);

        $this->postJson('/api/v1/services', [
            'customer_id' => 999,
            'name' => 'Ghost Service',
            'price' => -5,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['customer_id', 'price']);
    }

    public function test_it_rejects_an_end_date_before_the_start_date(): void
    {
        $customer = Customer::factory()->create();

        $this->postJson("/api/v1/customers/{$customer->id}/services", [
            'name' => 'Insurance Bundle',
            'price' => 100,
            'starts_at' => '2026-06-01',
            'ends_at' => '2026-05-01',
        ])->assertStatus(422)->assertJsonValidationErrors('ends_at');
    }

    /* View services of a customer */

    public function test_it_lists_only_the_services_of_one_customer(): void
    {
        $customer = Customer::factory()->create();
        Service::factory()->count(2)->for($customer)->create();
        Service::factory()->create(); // belongs to somebody else

        $response = $this->getJson("/api/v1/customers/{$customer->id}/services")
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure(['data', 'links', 'meta' => ['current_page', 'per_page', 'total']]);

        foreach ($response->json('data') as $service) {
            $this->assertSame($customer->id, $service['customer_id']);
        }
    }

    public function test_the_nested_list_supports_filters(): void
    {
        $customer = Customer::factory()->create();
        Service::factory()->active()->for($customer)->create(['name' => 'Payroll Processing']);
        Service::factory()->for($customer)->create(['name' => 'Currency Exchange']);

        $this->getJson("/api/v1/customers/{$customer->id}/services?status=active")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Payroll Processing');

        $this->getJson("/api/v1/customers/{$customer->id}/services?search=currency")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Currency Exchange');
    }

    public function test_listing_services_of_a_missing_customer_returns_json_404(): void
    {
        $this->getJson('/api/v1/customers/999/services')
            ->assertNotFound()
            ->assertJson(['message' => 'Resource not found.']);
    }

    /* View all services */

    public function test_it_lists_all_services_with_their_customer(): void
    {
        Service::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/services?per_page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure([
                'data' => [['id', 'customer_id', 'name', 'price', 'status', 'customer' => ['id', 'name', 'email']]],
                'meta' => ['total'],
            ]);

        $this->assertSame(3, $response->json('meta.total'));
    }

    public function test_it_filters_all_services_by_customer_status_and_search(): void
    {
        $customer = Customer::factory()->create();
        Service::factory()->active()->for($customer)->create(['name' => 'Invoice Financing']);
        Service::factory()->create(['name' => 'Business Account']);

        $this->getJson("/api/v1/services?customer_id={$customer->id}")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Invoice Financing');

        $this->getJson('/api/v1/services?status=active')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Invoice Financing');

        $this->getJson('/api/v1/services?search=business')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Business Account');

        $this->getJson('/api/v1/services?customer_id=999')
            ->assertStatus(422)
            ->assertJsonValidationErrors('customer_id');
    }

    public function test_it_sorts_all_services_by_price(): void
    {
        Service::factory()->create(['price' => 300]);
        Service::factory()->create(['price' => 100]);
        Service::factory()->create(['price' => 200]);

        $response = $this->getJson('/api/v1/services?sort=price&direction=asc')->assertOk();

        $this->assertSame(
            ['100.00', '200.00', '300.00'],
            array_column($response->json('data'), 'price'),
        );

        $this->getJson('/api/v1/services?sort=secret')
            ->assertStatus(422)
            ->assertJsonValidationErrors('sort');
    }

    public function test_it_shows_a_single_service(): void
    {
        $service = Service::factory()->create();

        $this->getJson("/api/v1/services/{$service->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $service->id)
            ->assertJsonPath('data.customer.id', $service->customer_id);
    }

    public function test_it_returns_json_404_for_a_missing_service(): void
    {
        $this->getJson('/api/v1/services/999')
            ->assertNotFound()
            ->assertJson(['message' => 'Resource not found.']);
    }

    /* Update a service */

    public function test_it_updates_a_service(): void
    {
        $service = Service::factory()->create(['name' => 'Old Name', 'price' => 100]);

        $this->patchJson("/api/v1/services/{$service->id}", [
            'name' => 'New Name',
            'price' => 999.99,
            'status' => 'completed',
        ])->assertOk()
            ->assertJsonPath('data.name', 'New Name')
            ->assertJsonPath('data.price', '999.99')
            ->assertJsonPath('data.status', 'completed')
            ->assertJsonPath('data.customer_id', $service->customer_id);

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'name' => 'New Name',
            'status' => 'completed',
        ]);
    }

    public function test_it_can_move_a_service_to_another_customer(): void
    {
        $service = Service::factory()->create();
        $newOwner = Customer::factory()->create();

        $this->patchJson("/api/v1/services/{$service->id}", [
            'customer_id' => $newOwner->id,
        ])->assertOk()
            ->assertJsonPath('data.customer_id', $newOwner->id)
            ->assertJsonPath('data.customer.email', $newOwner->email);
    }

    public function test_update_checks_a_new_end_date_against_the_stored_start_date(): void
    {
        $service = Service::factory()->create(['starts_at' => '2026-06-01', 'ends_at' => null]);

        // starts_at is not in the payload, so it has to be read from the record.
        $this->patchJson("/api/v1/services/{$service->id}", [
            'ends_at' => '2026-05-01',
        ])->assertStatus(422)->assertJsonValidationErrors('ends_at');

        $this->patchJson("/api/v1/services/{$service->id}", [
            'ends_at' => '2026-07-01',
        ])->assertOk()->assertJsonPath('data.ends_at', '2026-07-01');
    }

    public function test_update_rejects_an_unknown_status(): void
    {
        $service = Service::factory()->create();

        $this->patchJson("/api/v1/services/{$service->id}", ['status' => 'archived'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('status');
    }

    /* Delete a service */

    public function test_it_deletes_a_service(): void
    {
        $service = Service::factory()->create();

        $this->deleteJson("/api/v1/services/{$service->id}")
            ->assertOk()
            ->assertJson(['message' => 'Service deleted.']);

        $this->assertDatabaseMissing('services', ['id' => $service->id]);
        $this->assertDatabaseHas('customers', ['id' => $service->customer_id]);
    }

    public function test_deleting_a_customer_also_deletes_their_services(): void
    {
        $customer = Customer::factory()->create();
        Service::factory()->count(2)->for($customer)->create();

        $this->deleteJson("/api/v1/customers/{$customer->id}")->assertOk();

        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
        $this->assertDatabaseMissing('services', ['customer_id' => $customer->id]);
    }
}
