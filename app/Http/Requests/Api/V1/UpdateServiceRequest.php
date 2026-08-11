<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\ServiceStatus;
use App\Http\Requests\Api\V1\Concerns\DescribesServiceFields;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRequest extends FormRequest
{
    use DescribesServiceFields;

    /**
     * Get the validation rules that apply to the request.
     *
     * Every field is optional so PATCH can send a partial payload, but any
     * field that is sent still has to be valid.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            // Allows moving a service to a different customer.
            'customer_id' => ['sometimes', 'required', 'integer', Rule::exists(Customer::class, 'id')],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0', 'max:9999999999'],
            'status' => ['sometimes', Rule::enum(ServiceStatus::class)],
            'starts_at' => ['sometimes', 'nullable', 'date'],
            'ends_at' => ['sometimes', 'nullable', 'date'],
        ];
    }

    /**
     * Configure the validator instance.
     *
     * The date range is checked against the stored values so a PATCH that
     * only sends one of the two dates is still validated against the other.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->hasAny(['starts_at', 'ends_at'])) {
                return;
            }

            $service = $this->route('service');

            $startsAt = $this->has('starts_at') ? $this->date('starts_at') : $service?->starts_at;
            $endsAt = $this->has('ends_at') ? $this->date('ends_at') : $service?->ends_at;

            if ($startsAt && $endsAt && $endsAt->lessThan($startsAt)) {
                $validator->errors()->add(
                    'ends_at',
                    'The ends at field must be a date after or equal to starts at.'
                );
            }
        });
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

    /**
     * The service being updated.
     */
    public function service(): Service
    {
        return $this->route('service');
    }
}
