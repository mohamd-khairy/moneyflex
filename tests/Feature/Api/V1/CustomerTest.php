<?php

namespace Tests\Feature\Api\V1;

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsApiUser();
    }

    public function test_it_creates_a_customer(): void
    {
        $payload = [
            'name' => 'Jane Doe',
            'email' => 'Jane@Example.com',
            'phone' => '+201234567890',
            'address' => '12 Nile St, Cairo',
            'date_of_birth' => '1990-05-17',
            'status' => 'active',
            'notes' => 'Walk-in customer.',
        ];

        $this->postJson('/api/v1/customers', $payload)
            ->assertCreated()
            ->assertJsonPath('data.name', 'Jane Doe')
            ->assertJsonPath('data.email', 'jane@example.com')
            ->assertJsonPath('data.date_of_birth', '1990-05-17')
            ->assertJsonPath('data.status', 'active')
            ->assertJsonStructure(['data' => ['id', 'name', 'email', 'phone', 'address', 'date_of_birth', 'status', 'notes', 'created_at', 'updated_at']]);

        $this->assertDatabaseHas('customers', [
            'email' => 'jane@example.com',
            'phone' => '+201234567890',
        ]);
    }

    public function test_it_defaults_the_status_to_active(): void
    {
        $this->postJson('/api/v1/customers', [
            'name' => 'No Status',
            'email' => 'nostatus@example.com',
        ])->assertCreated()->assertJsonPath('data.status', 'active');
    }

    public function test_it_validates_the_create_payload(): void
    {
        Customer::factory()->create(['email' => 'taken@example.com']);

        $this->postJson('/api/v1/customers', [
            'email' => 'taken@example.com',
            'date_of_birth' => '2999-01-01',
            'status' => 'archived',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'date_of_birth', 'status']);
    }

    public function test_it_lists_customers_newest_first_with_pagination(): void
    {
        Customer::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/customers?per_page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure(['data', 'links', 'meta' => ['current_page', 'per_page', 'total']]);

        $this->assertSame(3, $response->json('meta.total'));
        $this->assertSame(
            Customer::orderByDesc('id')->take(2)->pluck('id')->all(),
            array_column($response->json('data'), 'id'),
        );
    }

    public function test_it_filters_customers_by_search_and_status(): void
    {
        Customer::factory()->create(['name' => 'Ahmed Hassan', 'email' => 'ahmed@example.com']);
        Customer::factory()->create(['name' => 'Sara Ali', 'email' => 'sara@example.com']);
        Customer::factory()->inactive()->create(['name' => 'Old Account', 'email' => 'old@example.com']);

        $this->getJson('/api/v1/customers?search=ahmed')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.email', 'ahmed@example.com');

        $this->getJson('/api/v1/customers?status=inactive')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.email', 'old@example.com');

        $this->getJson('/api/v1/customers?status=nope')
            ->assertStatus(422)
            ->assertJsonValidationErrors('status');
    }

    public function test_blank_filters_are_ignored_rather_than_rejected(): void
    {
        Customer::factory()->count(2)->create();

        $this->getJson('/api/v1/customers?search=&status=&sort=&direction=')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_status_filter_is_case_insensitive(): void
    {
        Customer::factory()->inactive()->create(['email' => 'old@example.com']);
        Customer::factory()->create();

        $this->getJson('/api/v1/customers?status=INACTIVE')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.email', 'old@example.com');
    }

    public function test_search_treats_like_wildcards_as_literal_characters(): void
    {
        Customer::factory()->create(['name' => 'Discount 50% Client', 'email' => 'fifty@example.com']);
        Customer::factory()->create(['name' => 'Regular Client', 'email' => 'regular@example.com']);

        // Without escaping, "%" and "_" would match every row.
        $this->getJson('/api/v1/customers?search=50%25')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.email', 'fifty@example.com');

        $this->getJson('/api/v1/customers?search=_')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_it_sorts_by_an_allowed_column(): void
    {
        Customer::factory()->create(['name' => 'Charlie']);
        Customer::factory()->create(['name' => 'Alice']);
        Customer::factory()->create(['name' => 'Bob']);

        $response = $this->getJson('/api/v1/customers?sort=name&direction=asc')->assertOk();

        $this->assertSame(
            ['Alice', 'Bob', 'Charlie'],
            array_column($response->json('data'), 'name'),
        );
    }

    public function test_it_rejects_sorting_by_an_unknown_column(): void
    {
        $this->getJson('/api/v1/customers?sort=password')
            ->assertStatus(422)
            ->assertJsonValidationErrors('sort');

        $this->getJson('/api/v1/customers?direction=sideways')
            ->assertStatus(422)
            ->assertJsonValidationErrors('direction');
    }

    public function test_it_caps_the_page_size(): void
    {
        $this->getJson('/api/v1/customers?per_page=1000')
            ->assertStatus(422)
            ->assertJsonValidationErrors('per_page');

        $this->getJson('/api/v1/customers?per_page=0')
            ->assertStatus(422)
            ->assertJsonValidationErrors('per_page');
    }

    public function test_pagination_links_keep_the_active_filters(): void
    {
        Customer::factory()->count(3)->create(['status' => 'active']);

        $next = $this->getJson('/api/v1/customers?status=active&per_page=2')
            ->assertOk()
            ->json('links.next');

        $this->assertStringContainsString('status=active', (string) $next);
        $this->assertStringContainsString('per_page=2', (string) $next);
    }

    public function test_it_shows_a_single_customer(): void
    {
        $customer = Customer::factory()->create();

        $this->getJson("/api/v1/customers/{$customer->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $customer->id)
            ->assertJsonPath('data.email', $customer->email);
    }

    public function test_it_returns_json_404_for_a_missing_customer(): void
    {
        $this->getJson('/api/v1/customers/999')
            ->assertNotFound()
            ->assertJson(['message' => 'Resource not found.']);
    }

    public function test_it_updates_a_customer(): void
    {
        $customer = Customer::factory()->create(['name' => 'Old Name']);

        $this->putJson("/api/v1/customers/{$customer->id}", [
            'name' => 'New Name',
            'status' => 'inactive',
        ])->assertOk()
            ->assertJsonPath('data.name', 'New Name')
            ->assertJsonPath('data.status', 'inactive')
            ->assertJsonPath('data.email', $customer->email);

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'New Name',
            'status' => 'inactive',
        ]);
    }

    public function test_it_allows_a_customer_to_keep_its_own_email_on_update(): void
    {
        $customer = Customer::factory()->create(['email' => 'keep@example.com']);

        $this->patchJson("/api/v1/customers/{$customer->id}", [
            'email' => 'keep@example.com',
            'phone' => '+201111111111',
        ])->assertOk()->assertJsonPath('data.phone', '+201111111111');
    }

    public function test_it_rejects_an_email_already_used_by_another_customer(): void
    {
        Customer::factory()->create(['email' => 'taken@example.com']);
        $customer = Customer::factory()->create();

        $this->patchJson("/api/v1/customers/{$customer->id}", [
            'email' => 'taken@example.com',
        ])->assertStatus(422)->assertJsonValidationErrors('email');
    }

    public function test_it_deletes_a_customer(): void
    {
        $customer = Customer::factory()->create();

        $this->deleteJson("/api/v1/customers/{$customer->id}")
            ->assertOk()
            ->assertJson(['message' => 'Customer deleted.']);

        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }
}
