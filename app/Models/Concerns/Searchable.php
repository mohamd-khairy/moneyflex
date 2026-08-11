<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

/**
 * Adds a free-text "search" scope over the columns listed in the model's
 * SEARCHABLE constant.
 */
trait Searchable
{
    /**
     * The character used to escape LIKE wildcards. Chosen over a backslash
     * because MySQL and SQLite disagree on how backslashes in string
     * literals are parsed.
     */
    private const LIKE_ESCAPE = '!';

    /**
     * Match a term against any of the searchable columns.
     *
     * Wildcards in the term are escaped, so searching for "50%" looks for a
     * literal percent sign instead of matching every row.
     *
     * @param  Builder<static>  $query
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): void
    {
        if (($term = trim((string) $term)) === '') {
            return;
        }

        $pattern = '%'.str_replace(
            [self::LIKE_ESCAPE, '%', '_'],
            [self::LIKE_ESCAPE.self::LIKE_ESCAPE, self::LIKE_ESCAPE.'%', self::LIKE_ESCAPE.'_'],
            $term
        ).'%';

        $query->where(function (Builder $query) use ($pattern): void {
            foreach (static::SEARCHABLE as $column) {
                // Column names come from the model constant, never from input.
                $query->orWhereRaw(
                    $query->qualifyColumn($column)." like ? escape '".self::LIKE_ESCAPE."'",
                    [$pattern]
                );
            }
        });
    }
}
