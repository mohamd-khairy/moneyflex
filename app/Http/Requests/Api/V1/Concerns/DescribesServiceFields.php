<?php

namespace App\Http\Requests\Api\V1\Concerns;

use App\Enums\ServiceStatus;

/**
 * Documentation for the service fields, shared by the store and update
 * requests so the two can never describe the same field differently.
 */
trait DescribesServiceFields
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return [
            'customer_id' => [
                'description' => 'The customer who owns the service. Required on POST /services; on POST /customers/{customer}/services the owner comes from the URL and sending this field is rejected.',
                'example' => 1,
            ],
            'name' => [
                'description' => 'What the service is called.',
                'example' => 'Personal Loan',
            ],
            'description' => [
                'description' => 'Longer description of the service.',
                'example' => 'Monthly instalments over twelve months.',
            ],
            'price' => [
                'description' => 'Price of the service. Stored as DECIMAL(12,2) and returned as a string so no precision is lost.',
                'example' => 1500.50,
            ],
            'status' => [
                'description' => 'One of: '.implode(', ', ServiceStatus::values()).'. Defaults to pending.',
                'example' => 'pending',
            ],
            'starts_at' => [
                'description' => 'The day the service starts.',
                'example' => '2026-01-01',
            ],
            'ends_at' => [
                'description' => 'The day the service ends. Must not be earlier than starts_at; on PATCH it is compared against the stored starts_at when the payload omits it.',
                'example' => '2026-12-31',
            ],
        ];
    }
}
