<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * The password UserFactory gives every user it makes.
     */
    protected const PASSWORD = 'password';

    /**
     * Send the following requests with HTTP Basic credentials.
     */
    protected function actingAsApiUser(?User $user = null): static
    {
        $user ??= User::factory()->create();

        return $this->withBasicAuth($user->email, self::PASSWORD);
    }
}
