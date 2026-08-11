<?php

namespace Tests\Feature\Api\V1;

use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BasicAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_rejects_a_request_without_credentials(): void
    {
        $this->getJson('/api/v1/customers')
            ->assertUnauthorized()
            ->assertHeader('WWW-Authenticate', 'Basic')
            ->assertJson(['message' => 'Invalid credentials.']);
    }

    public function test_it_rejects_a_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->withBasicAuth($user->email, 'not-the-password')
            ->getJson('/api/v1/customers')
            ->assertUnauthorized();
    }

    public function test_it_rejects_an_unknown_email(): void
    {
        $this->withBasicAuth('nobody@example.com', self::PASSWORD)
            ->getJson('/api/v1/customers')
            ->assertUnauthorized();
    }

    public function test_it_accepts_valid_credentials(): void
    {
        $user = User::factory()->create();

        $this->withBasicAuth($user->email, self::PASSWORD)
            ->getJson('/api/v1/customers')
            ->assertOk();
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function endpointProvider(): array
    {
        return [
            'customers.index' => ['GET', '/api/v1/customers'],
            'customers.store' => ['POST', '/api/v1/customers'],
            'customers.show' => ['GET', '/api/v1/customers/1'],
            'customers.update' => ['PATCH', '/api/v1/customers/1'],
            'customers.destroy' => ['DELETE', '/api/v1/customers/1'],
            'customers.services.index' => ['GET', '/api/v1/customers/1/services'],
            'customers.services.store' => ['POST', '/api/v1/customers/1/services'],
            'services.index' => ['GET', '/api/v1/services'],
            'services.store' => ['POST', '/api/v1/services'],
            'services.show' => ['GET', '/api/v1/services/1'],
            'services.update' => ['PATCH', '/api/v1/services/1'],
            'services.destroy' => ['DELETE', '/api/v1/services/1'],
        ];
    }

    #[DataProvider('endpointProvider')]
    public function test_every_endpoint_is_protected(string $method, string $uri): void
    {
        // The records exist, so a 401 here can only come from the credentials check.
        Service::factory()->create();

        $this->json($method, $uri)
            ->assertUnauthorized()
            ->assertHeader('WWW-Authenticate', 'Basic');
    }

    public function test_credentials_are_checked_before_route_model_binding(): void
    {
        Customer::factory()->create();

        // Without the explicit middleware order this would 404 and tell an
        // anonymous caller that customer 999 does not exist.
        $this->getJson('/api/v1/customers/999')->assertUnauthorized();

        $this->actingAsApiUser()
            ->getJson('/api/v1/customers/999')
            ->assertNotFound();
    }

    public function test_authentication_does_not_start_a_session(): void
    {
        $user = User::factory()->create();

        $response = $this->withBasicAuth($user->email, self::PASSWORD)
            ->getJson('/api/v1/customers')
            ->assertOk();

        // Stateless: nothing is handed back for the client to reuse.
        $this->assertEmpty($response->headers->getCookies());
    }
}
