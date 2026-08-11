<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * The root route advertises the API entry point.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->getJson('/')
            ->assertOk()
            ->assertJsonStructure(['name', 'api']);
    }
}
