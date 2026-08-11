<?php

namespace App\Models;

use App\Enums\ServiceStatus;
use App\Models\Concerns\Searchable;
use App\Models\Concerns\Sortable;
use App\Models\Contracts\Listable;
use App\Observers\ServiceObserver;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy(ServiceObserver::class)]
#[Fillable(['customer_id', 'name', 'description', 'price', 'status', 'starts_at', 'ends_at'])]
class Service extends Model implements Listable
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory, Searchable, Sortable;

    /**
     * Columns the free-text search runs against.
     *
     * @var array<int, string>
     */
    public const SEARCHABLE = ['name', 'description'];

    /**
     * Columns clients may sort by. Anything else is rejected by the request.
     *
     * @var array<int, string>
     */
    public const SORTABLE = ['id', 'name', 'price', 'status', 'starts_at', 'created_at'];

    public const DEFAULT_SORT = 'created_at';

    public const DEFAULT_PER_PAGE = 15;

    public const MAX_PER_PAGE = 100;

    /**
     * The model's default attribute values.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => ServiceStatus::Pending->value,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'status' => ServiceStatus::class,
            'starts_at' => 'date',
            'ends_at' => 'date',
        ];
    }

    /**
     * The customer this service was sold to.
     *
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Limit the query to a single status.
     *
     * @param  Builder<Service>  $query
     */
    #[Scope]
    protected function ofStatus(Builder $query, ?ServiceStatus $status): void
    {
        $query->when($status, fn (Builder $query) => $query->where('status', $status));
    }

    /**
     * Limit the query to a single customer.
     *
     * @param  Builder<Service>  $query
     */
    #[Scope]
    protected function forCustomer(Builder $query, Customer|int|null $customer): void
    {
        $query->when(
            $customer,
            fn (Builder $query) => $query->where(
                'customer_id',
                $customer instanceof Customer ? $customer->getKey() : $customer
            )
        );
    }
}
