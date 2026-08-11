<?php

namespace App\Models;

use App\Enums\CustomerStatus;
use App\Models\Concerns\Searchable;
use App\Models\Concerns\Sortable;
use App\Models\Contracts\Listable;
use App\Observers\CustomerObserver;
use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy(CustomerObserver::class)]
#[Fillable(['name', 'email', 'phone', 'address', 'date_of_birth', 'status', 'notes'])]
class Customer extends Model implements Listable
{
    /** @use HasFactory<CustomerFactory> */
    use HasFactory, Searchable, Sortable;

    /**
     * Columns the free-text search runs against.
     *
     * @var array<int, string>
     */
    public const SEARCHABLE = ['name', 'email', 'phone'];

    /**
     * Columns clients may sort by. Anything else is rejected by the request.
     *
     * @var array<int, string>
     */
    public const SORTABLE = ['id', 'name', 'email', 'status', 'created_at'];

    public const DEFAULT_SORT = 'created_at';

    public const DEFAULT_PER_PAGE = 15;

    public const MAX_PER_PAGE = 100;

    /**
     * The model's default attribute values.
     *
     * Mirrors the column default so a freshly created model always carries a
     * status, even when the request omitted one.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => CustomerStatus::Active->value,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'status' => CustomerStatus::class,
        ];
    }

    /**
     * The services sold to this customer.
     *
     * @return HasMany<Service, $this>
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    /**
     * Limit the query to a single status.
     *
     * @param  Builder<Customer>  $query
     */
    #[Scope]
    protected function ofStatus(Builder $query, ?CustomerStatus $status): void
    {
        $query->when($status, fn (Builder $query) => $query->where('status', $status));
    }
}
