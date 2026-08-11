<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\CustomerStatus;
use App\Models\Customer;
use Illuminate\Validation\Rule;

class IndexCustomerRequest extends IndexRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'status' => ['sometimes', 'nullable', Rule::enum(CustomerStatus::class)],
        ]);
    }

    /**
     * {@inheritDoc}
     */
    public function queryParameters(): array
    {
        return array_merge(parent::queryParameters(), [
            'search' => [
                'description' => 'Match against name, email or phone. LIKE wildcards are escaped, so "50%" looks for a literal percent sign.',
                'example' => 'ahmed',
            ],
            'status' => [
                'description' => 'Filter by status. One of: '.implode(', ', CustomerStatus::values()).'.',
                'example' => 'active',
            ],
        ]);
    }

    /**
     * The status to filter by, if any.
     */
    public function status(): ?CustomerStatus
    {
        return $this->enum('status', CustomerStatus::class);
    }

    /**
     * {@inheritDoc}
     */
    protected function model(): string
    {
        return Customer::class;
    }
}
