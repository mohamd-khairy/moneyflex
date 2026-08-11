<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ApiUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiUserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_the_api_user(): void
    {
        $this->seed(ApiUserSeeder::class);

        $user = User::firstWhere('email', ApiUserSeeder::EMAIL);

        $this->assertNotNull($user);
        $this->assertTrue(Hash::check(ApiUserSeeder::PASSWORD, $user->password));
    }

    public function test_running_it_again_does_not_fail_or_duplicate(): void
    {
        // The container entrypoint runs this on every start, so it has to be
        // safe against the unique constraint on users.email.
        $this->seed(ApiUserSeeder::class);
        $this->seed(ApiUserSeeder::class);

        $this->assertSame(1, User::where('email', ApiUserSeeder::EMAIL)->count());
    }

    public function test_the_seeded_credentials_authenticate_against_the_api(): void
    {
        $this->seed(ApiUserSeeder::class);

        $this->withBasicAuth(ApiUserSeeder::EMAIL, ApiUserSeeder::PASSWORD)
            ->getJson('/api/v1/customers')
            ->assertOk();
    }
}
