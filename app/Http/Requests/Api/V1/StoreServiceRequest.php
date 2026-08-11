<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\ServiceStatus;
use App\Http\Requests\Api\V1\Concerns\DescribesServiceFields;
use App\Models\Customer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceRequest extends FormRequest
{
    use DescribesServiceFields;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $nested = $this->route('customer') !== null;

        $rules = [
            // On /customers/{customer}/services the owner comes from the URL, so
            // sending it in the body as well is rejected rather than ignored.
            'customer_id' => [
                Rule::requiredIf(! $nested),
                Rule::prohibitedIf($nested),
                'integer',
                Rule::exists(Customer::class, 'id'),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'status' => ['sometimes', Rule::enum(ServiceStatus::class)],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
        ];

        if ($this->filled('starts_at')) {
            $rules['ends_at'][] = 'after_or_equal:starts_at';
        }

        return $rules;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($status = $this->input('status'))) {
            $this->merge(['status' => mb_strtolower(trim($status))]);
        }
    }
}
