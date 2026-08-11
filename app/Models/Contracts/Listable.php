<?php

namespace App\Models\Contracts;

/**
 * A model that can back a paginated, filterable listing endpoint.
 *
 * These constants are the allowlists IndexRequest validates against and the
 * Searchable / Sortable scopes read. Implementing models override the ones
 * they need; the values here are the conservative defaults.
 */
interface Listable
{
    /**
     * Columns the free-text search runs against.
     *
     * @var array<int, string>
     */
    public const SEARCHABLE = [];

    /**
     * Columns clients may sort by. Anything else is rejected by the request.
     *
     * @var array<int, string>
     */
    public const SORTABLE = ['id'];

    /**
     * Column used when the client does not ask for a particular sort.
     */
    public const DEFAULT_SORT = 'id';

    public const DEFAULT_PER_PAGE = 15;

    public const MAX_PER_PAGE = 100;
}
