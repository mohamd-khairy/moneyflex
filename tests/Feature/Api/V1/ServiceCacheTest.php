<?php

namespace Tests\Feature\Api\V1;

use App\Models\Customer;
use App\Models\Service;
use App\Support\ServiceCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ServiceCacheTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsApiUser();
    }

    /**
     * Change a row without going through Eloquent, so no model event fires and
     * the cache is left untouched. Anything the API still reports as the old
     * value can only be coming from the cache.
     */
    private function renameBehindTheCache(Service $service, string $name): void
    {
        DB::table('services')->where('id', $service->id)->update(['name' => $name]);
    }

    public function test_the_service_list_is_served_from_cache(): void
    {
        $service = Service::factory()->create(['name' => 'Original']);

        $this->getJson('/api/v1/services')->assertJsonPath('data.0.name', 'Original');

        $this->renameBehindTheCache($service, 'Changed');

        $this->getJson('/api/v1/services')->assertJsonPath('data.0.name', 'Original');
    }

    public function test_a_cache_hit_does_not_query_the_services_table(): void
    {
        Service::factory()->create();

        $this->getJson('/api/v1/services')->assertOk();

        $queries = [];
        DB::listen(function ($query) use (&$queries): void {
            $queries[] = $query->sql;
        });

        $this->getJson('/api/v1/services')->assertOk();

        $this->assertEmpty(
            array_filter($queries, fn (string $sql) => str_contains($sql, 'services')),
            'The cached response still hit the services table.',
        );
    }

    public function test_a_single_service_is_served_from_cache(): void
    {
        $service = Service::factory()->create(['name' => 'Original']);

        $this->getJson("/api/v1/services/{$service->id}")->assertJsonPath('data.name', 'Original');

        $this->renameBehindTheCache($service, 'Changed');

        $this->getJson("/api/v1/services/{$service->id}")->assertJsonPath('data.name', 'Original');
    }

    public function test_a_missing_service_is_not_cached_as_a_404(): void
    {
        $this->getJson('/api/v1/services/1')->assertNotFound();

        $service = Service::factory()->create();

        $this->getJson("/api/v1/services/{$service->id}")->assertOk();
    }

    public function test_filters_and_pages_are_cached_separately(): void
    {
        Service::factory()->create(['name' => 'Alpha', 'status' => 'active']);
        Service::factory()->create(['name' => 'Beta', 'status' => 'pending']);

        $this->getJson('/api/v1/services?status=active')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Alpha');

        // A different filter must not be answered from the previous entry.
        $this->getJson('/api/v1/services?status=pending')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Beta');

        $this->getJson('/api/v1/services?per_page=1&page=1')->assertJsonCount(1, 'data');
        $this->getJson('/api/v1/services?per_page=1&page=2')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.current_page', 2);
    }

    public function test_unrelated_query_parameters_reuse_the_same_entry(): void
    {
        $service = Service::factory()->create(['name' => 'Original']);

        $this->getJson('/api/v1/services')->assertJsonPath('data.0.name', 'Original');

        $this->renameBehindTheCache($service, 'Changed');

        // "foo" changes nothing about the result, so it must not create a
        // second cache entry that would go and fetch the row again.
        $this->getJson('/api/v1/services?foo=bar')->assertJsonPath('data.0.name', 'Original');
    }

    public function test_creating_a_service_invalidates_the_cache(): void
    {
        $customer = Customer::factory()->create();
        Service::factory()->for($customer)->create();

        $this->getJson('/api/v1/services')->assertJsonCount(1, 'data');

        $this->postJson("/api/v1/customers/{$customer->id}/services", [
            'name' => 'Brand New',
            'price' => 10,
        ])->assertCreated();

        $this->getJson('/api/v1/services')->assertJsonCount(2, 'data');
    }

    public function test_updating_a_service_invalidates_the_cache(): void
    {
        $service = Service::factory()->create(['name' => 'Before']);

        $this->getJson('/api/v1/services')->assertJsonPath('data.0.name', 'Before');
        $this->getJson("/api/v1/services/{$service->id}")->assertJsonPath('data.name', 'Before');

        $this->patchJson("/api/v1/services/{$service->id}", ['name' => 'After'])->assertOk();

        $this->getJson('/api/v1/services')->assertJsonPath('data.0.name', 'After');
        $this->getJson("/api/v1/services/{$service->id}")->assertJsonPath('data.name', 'After');
    }

    public function test_deleting_a_service_invalidates_the_cache(): void
    {
        $service = Service::factory()->create();

        $this->getJson('/api/v1/services')->assertJsonCount(1, 'data');

        $this->deleteJson("/api/v1/services/{$service->id}")->assertOk();

        $this->getJson('/api/v1/services')->assertJsonCount(0, 'data');
        $this->getJson("/api/v1/services/{$service->id}")->assertNotFound();
    }

    public function test_updating_a_customer_invalidates_cached_services(): void
    {
        $customer = Customer::factory()->create(['name' => 'Old Name']);
        Service::factory()->for($customer)->create();

        $this->getJson('/api/v1/services')->assertJsonPath('data.0.customer.name', 'Old Name');

        // The customer is embedded in every cached service payload.
        $this->patchJson("/api/v1/customers/{$customer->id}", ['name' => 'New Name'])->assertOk();

        $this->getJson('/api/v1/services')->assertJsonPath('data.0.customer.name', 'New Name');
    }

    public function test_deleting_a_customer_invalidates_cached_services(): void
    {
        $customer = Customer::factory()->create();
        Service::factory()->count(2)->for($customer)->create();

        $this->getJson('/api/v1/services')->assertJsonCount(2, 'data');

        // The database cascade removes the services without firing any Eloquent
        // event for them, so the customer's own event has to do the flushing.
        $this->deleteJson("/api/v1/customers/{$customer->id}")->assertOk();

        $this->getJson('/api/v1/services')->assertJsonCount(0, 'data');
    }

    public function test_the_nested_customer_listing_is_cached_and_invalidated(): void
    {
        $customer = Customer::factory()->create();
        $service = Service::factory()->for($customer)->create(['name' => 'Original']);

        $this->getJson("/api/v1/customers/{$customer->id}/services")
            ->assertJsonPath('data.0.name', 'Original');

        $this->renameBehindTheCache($service, 'Changed');

        $this->getJson("/api/v1/customers/{$customer->id}/services")
            ->assertJsonPath('data.0.name', 'Original');

        $this->patchJson("/api/v1/services/{$service->id}", ['status' => 'active'])->assertOk();

        $this->getJson("/api/v1/customers/{$customer->id}/services")
            ->assertJsonPath('data.0.name', 'Changed');
    }

    public function test_each_customer_listing_has_its_own_entry(): void
    {
        $first = Customer::factory()->create();
        $second = Customer::factory()->create();
        Service::factory()->for($first)->create(['name' => 'First Service']);
        Service::factory()->for($second)->create(['name' => 'Second Service']);

        $this->getJson("/api/v1/customers/{$first->id}/services")
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'First Service');

        $this->getJson("/api/v1/customers/{$second->id}/services")
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Second Service');
    }

    public function test_flushing_bumps_the_namespace_version(): void
    {
        $cache = app(ServiceCache::class);

        $this->assertSame(1, $cache->version());

        $cache->flush();

        $this->assertSame(2, $cache->version());
    }
}
