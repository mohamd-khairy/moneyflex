<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\ServiceStatus;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Validation\Rule;

class IndexServiceRequest extends IndexRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'status' => ['sometimes', 'nullable', Rule::enum(ServiceStatus::class)],
            'customer_id' => ['sometimes', 'nullable', 'integer', Rule::exists(Customer::class, 'id')],
        ]);
    }

    /**
     * {@inheritDoc}
     */
    public function queryParameters(): array
    {
        return array_merge(parent::queryParameters(), [
            'search' => [
                'description' => 'Match against name or description. LIKE wildcards are escaped, so "50%" looks for a literal percent sign.',
                'example' => 'loan',
            ],
            'status' => [
                'description' => 'Filter by status. One of: '.implode(', ', ServiceStatus::values()).'.',
                'example' => 'active',
            ],
            'customer_id' => [
                'description' => 'Only services belonging to this customer. Ignored on the nested /customers/{customer}/services route, which is already scoped.',
                'example' => 1,
            ],
        ]);
    }

    /**
     * The status to filter by, if any.
     */
    public function status(): ?ServiceStatus
    {
        return $this->enum('status', ServiceStatus::class);
    }

    /**
     * The customer to filter by, if any. Ignored on the nested
     * /customers/{customer}/services route, which is already scoped.
     */
    public function customerId(): ?int
    {
        $customerId = $this->validated('customer_id');

        return $customerId === null ? null : (int) $customerId;
    }

    /**
     * {@inheritDoc}
     */
    protected function cacheKeyFilters(): array
    {
        return [
            'status' => $this->status()?->value,
            'customer_id' => $this->customerId(),
        ];
    }

    /**
     * {@inheritDoc}
     */
    protected function model(): string
    {
        return Service::class;
    }
}
