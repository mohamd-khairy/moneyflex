<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Creates the account used for HTTP Basic Authentication.
 *
 * There is no registration endpoint, so without this the API cannot be called
 * at all. Safe to run repeatedly: the container entrypoint runs it on every
 * start.
 */
class ApiUserSeeder extends Seeder
{
    public const EMAIL = 'test@example.com';

    public const PASSWORD = 'password';

    public function run(): void
    {
        User::firstOrCreate(
            ['email' => self::EMAIL],
            ['name' => 'Test User', 'password' => self::PASSWORD],
        );
    }
}
