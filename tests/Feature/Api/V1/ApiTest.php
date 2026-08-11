<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsApiUser();
    }

    public function test_unknown_api_routes_return_json(): void
    {
        $this->getJson('/api/v1/does-not-exist')
            ->assertNotFound()
            ->assertJson(['message' => 'Resource not found.']);
    }

    public function test_errors_are_json_even_without_an_accept_header(): void
    {
        // No Accept header: ForceJsonResponse should still produce JSON, not HTML.
        $this->post('/api/v1/customers', ['name' => 'Missing Email'])
            ->assertStatus(422)
            ->assertHeader('content-type', 'application/json')
            ->assertJsonValidationErrors('email');
    }
}
