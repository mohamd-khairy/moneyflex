<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

/**
 * Adds a "sorted" scope restricted to the columns listed in the model's
 * SORTABLE constant, defaulting to DEFAULT_SORT.
 */
trait Sortable
{
    /**
     * Apply a sort, falling back to the model's default ordering.
     *
     * @param  Builder<static>  $query
     */
    #[Scope]
    protected function sorted(Builder $query, ?string $column = null, ?string $direction = null): void
    {
        $column = in_array($column, static::SORTABLE, true) ? $column : static::DEFAULT_SORT;
        $direction = mb_strtolower((string) $direction) === 'asc' ? 'asc' : 'desc';

        $query->orderBy($column, $direction);

        // Tie-break on the key so pages stay stable when the sorted column repeats.
        if ($column !== $this->getKeyName()) {
            $query->orderBy($this->getKeyName(), 'desc');
        }
    }
}
