<?php

namespace App\Http\Requests\Api\V1\Concerns;

use App\Enums\CustomerStatus;

/**
 * Documentation for the customer fields, shared by the store and update
 * requests so the two can never describe the same field differently.
 */
trait DescribesCustomerFields
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return [
            'name' => [
                'description' => 'The customer\'s full name.',
                'example' => 'Ahmed Hassan',
            ],
            'email' => [
                'description' => 'Unique across customers. Lower-cased before it is stored.',
                'example' => 'ahmed@example.com',
            ],
            'phone' => [
                'description' => 'Contact number.',
                'example' => '+201234567890',
            ],
            'address' => [
                'description' => 'Postal address.',
                'example' => '12 Nile St, Cairo',
            ],
            'date_of_birth' => [
                'description' => 'Date of birth. Must be before today.',
                'example' => '1990-05-17',
            ],
            'status' => [
                'description' => 'One of: '.implode(', ', CustomerStatus::values()).'. Defaults to active.',
                'example' => 'active',
            ],
            'notes' => [
                'description' => 'Free-text notes.',
                'example' => 'Walk-in customer.',
            ],
        ];
    }
}
